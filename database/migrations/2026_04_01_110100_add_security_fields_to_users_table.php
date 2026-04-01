<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('role');
            $table->timestamp('blocked_at')->nullable()->after('is_active');
            $table->string('block_reason')->nullable()->after('blocked_at');
            $table->timestamp('last_login_at')->nullable()->after('block_reason');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
            $table->string('two_factor_code')->nullable()->after('last_login_ip');
            $table->timestamp('two_factor_expires_at')->nullable()->after('two_factor_code');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'is_active',
                'blocked_at',
                'block_reason',
                'last_login_at',
                'last_login_ip',
                'two_factor_code',
                'two_factor_expires_at',
            ]);
        });
    }
};
