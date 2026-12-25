<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/**
 * Pre-deployment preflight. Fails (non-zero exit) when anything unsafe for a
 * live X-Laundry install is detected, so it can gate a CI/deploy pipeline.
 */
class ProductionCheck extends Command
{
    protected $signature = 'xlaundry:production-check';

    protected $description = 'Verify this install is safe to run in production';

    private array $failures = [];
    private array $warnings = [];

    public function handle(): int
    {
        $this->info('X-Laundry production preflight');
        $this->newLine();

        $this->checkEnvironment();
        $this->checkPayments();
        $this->checkMail();
        $this->checkDemoData();
        $this->checkStorage();

        $this->newLine();

        foreach ($this->warnings as $w) {
            $this->line("  <fg=yellow>WARN</>  {$w}");
        }
        foreach ($this->failures as $f) {
            $this->line("  <fg=red>FAIL</>  {$f}");
        }

        if (empty($this->failures)) {
            $this->newLine();
            $this->info(empty($this->warnings)
                ? '✔ All checks passed — safe to deploy.'
                : '✔ No blockers. Review the warnings above before go-live.');

            return self::SUCCESS;
        }

        $this->newLine();
        $this->error(count($this->failures).' blocker(s) must be fixed before deploying.');

        return self::FAILURE;
    }

    private function checkEnvironment(): void
    {
        $this->task('Environment', function () {
            if (config('app.env') !== 'production') {
                $this->warnings[] = 'APP_ENV is ['.config('app.env').'], expected [production].';
            }
            if (config('app.debug')) {
                $this->failures[] = 'APP_DEBUG is true — this leaks stack traces, config and queries to visitors.';
            }
            if (blank(config('app.key'))) {
                $this->failures[] = 'APP_KEY is not set — run: php artisan key:generate';
            }
            $url = (string) config('app.url');
            if (blank($url) || str_contains($url, 'localhost') || str_contains($url, '127.0.0.1')) {
                $this->failures[] = "APP_URL is [{$url}] — set it to your real domain (links/emails/webhooks depend on it).";
            } elseif (! str_starts_with($url, 'https://')) {
                $this->warnings[] = "APP_URL [{$url}] is not HTTPS — payment and auth traffic should be encrypted.";
            }
        });
    }

    private function checkPayments(): void
    {
        $this->task('Payment gateways', function () {
            if (! Schema::hasTable('settings')) {
                $this->failures[] = 'Settings table missing — run migrations.';

                return;
            }

            $paystack = filled(setting('paystack_secret_key') ?: config('xlaundry.payments.paystack.secret_key'));
            $flutterwave = filled(setting('flutterwave_secret_key') ?: config('xlaundry.payments.flutterwave.secret_key'));

            if (! $paystack && ! $flutterwave) {
                $this->failures[] = 'No payment gateway configured. Without live keys the gateways run in '
                    .'dev-mock mode, which AUTO-APPROVES payments. Set Paystack/Flutterwave keys in Admin → Settings.';
            }
            if ($flutterwave && blank(setting('flutterwave_webhook_hash'))) {
                $this->warnings[] = 'Flutterwave secret hash not set — webhook confirmations will be rejected.';
            }
        });
    }

    private function checkMail(): void
    {
        $this->task('Mail', function () {
            $mailer = config('mail.default');
            if (in_array($mailer, ['log', 'array'], true)) {
                $this->failures[] = "MAIL_MAILER is [{$mailer}] — order notifications and password resets will never be delivered.";
            }
        });
    }

    private function checkDemoData(): void
    {
        $this->task('Demo data & credentials', function () {
            if (! Schema::hasTable('users')) {
                return;
            }

            $weak = User::whereIn('role', ['super_admin', 'admin'])->get()
                ->filter(fn ($u) => Hash::check('password', $u->password));

            if ($weak->isNotEmpty()) {
                $this->failures[] = 'Admin account(s) still using the demo password "password": '
                    .$weak->pluck('email')->join(', ').' — change immediately.';
            }

            if (Schema::hasTable('orders') && \App\Models\Order::where('source', 'web')
                ->whereHas('customer', fn ($q) => $q->where('email', 'customer@xlaundry.com'))->exists()) {
                $this->warnings[] = 'Demo seed data detected (customer@xlaundry.com orders). '
                    .'Use ProductionSeeder for a clean install.';
            }
        });
    }

    private function checkStorage(): void
    {
        $this->task('Storage', function () {
            // file_exists() also covers symlinks Windows/PHP can't stat as dirs.
            $link = public_path('storage');
            if (! is_link($link) && ! is_dir($link) && ! file_exists($link)) {
                $this->failures[] = 'public/storage link missing — run: php artisan storage:link (uploads will 404).';
            }

            if (! is_writable(storage_path())) {
                $this->failures[] = 'storage/ is not writable — logs, cache and uploads will fail.';
            }
        });
    }

    /** Run a labelled check step. */
    private function task(string $label, callable $fn): void
    {
        $before = count($this->failures) + count($this->warnings);
        $fn();
        $after = count($this->failures) + count($this->warnings);
        $this->line(sprintf('  %-24s %s', $label, $after === $before ? '<fg=green>ok</>' : '<fg=yellow>see below</>'));
    }
}
