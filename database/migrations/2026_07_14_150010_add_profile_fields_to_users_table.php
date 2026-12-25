<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Extend the default users table into an X-Laundry account: role for
 * access control, contact/profile fields, wallet balance and loyalty
 * points, plus a soft on/off switch and referral code.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('customer')->after('email'); // super_admin, admin, branch_manager, rider, customer...
            $table->string('phone')->nullable()->after('role');
            $table->string('avatar')->nullable()->after('phone');
            $table->text('address')->nullable()->after('avatar');
            $table->string('city')->nullable()->after('address');
            $table->string('state')->nullable()->after('city');
            $table->decimal('wallet_balance', 12, 2)->default(0)->after('state');
            $table->unsignedInteger('loyalty_points')->default(0)->after('wallet_balance');
            $table->string('referral_code')->nullable()->unique()->after('loyalty_points');
            $table->boolean('is_active')->default(true)->after('referral_code');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'phone', 'avatar', 'address', 'city', 'state',
                'wallet_balance', 'loyalty_points', 'referral_code',
                'is_active', 'last_login_at',
            ]);
        });
    }
};
