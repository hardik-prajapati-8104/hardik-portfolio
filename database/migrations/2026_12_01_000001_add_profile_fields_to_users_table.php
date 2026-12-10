<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('designation', 120)->nullable()->after('phone');
            $table->string('company_name', 150)->nullable()->after('designation');
            $table->text('address')->nullable()->after('company_name');
            $table->text('bio')->nullable()->after('address');
            $table->string('avatar')->nullable()->after('bio');
            $table->json('settings')->nullable()->after('avatar');
            $table->boolean('is_active')->default(true)->index()->after('settings');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'designation', 'company_name', 'address', 'bio', 'avatar',
                'settings', 'is_active', 'last_login_at', 'last_login_ip',
            ]);
        });
    }
};
