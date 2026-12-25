<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Referral link between users.
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('referred_by')->nullable()->after('referral_code')->constrained('users')->nullOnDelete();
        });

        // Recurring subscription interval for plans.
        Schema::table('pricing_plans', function (Blueprint $table) {
            $table->unsignedInteger('interval_days')->default(30)->after('period');
            $table->boolean('is_subscription')->default(false)->after('interval_days');
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pricing_plan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('plan_name');
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('interval_days')->default(30);
            $table->string('status')->default('active'); // active, paused, cancelled, expired
            $table->date('started_at')->nullable();
            $table->date('next_renewal_at')->nullable();
            $table->boolean('auto_renew')->default(true);
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('author_name')->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->string('title')->nullable();
            $table->text('body')->nullable();
            $table->json('photos')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->timestamps();
        });

        // Loyalty points ledger.
        Schema::create('loyalty_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('points'); // positive = earned, negative = redeemed
            $table->string('reason'); // order, referral, redemption, bonus
            $table->nullableMorphs('source');
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loyalty_transactions');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('subscriptions');
        Schema::table('pricing_plans', function (Blueprint $table) {
            $table->dropColumn(['interval_days', 'is_subscription']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('referred_by');
        });
    }
};
