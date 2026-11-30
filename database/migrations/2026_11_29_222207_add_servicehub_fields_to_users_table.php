<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('phone')->nullable()->after('email');
            $table->string('governorate')->nullable()->after('phone');
            $table->string('city')->nullable()->after('governorate');
            $table->decimal('latitude', 10, 7)->nullable()->after('city');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->string('avatar_path')->nullable()->after('longitude');
            $table->enum('role', ['client', 'supplier', 'admin'])->default('client')->after('avatar_path')->index();
            $table->enum('account_status', ['active', 'suspended', 'banned'])->default('active')->after('role')->index();
            $table->timestamp('gdpr_consent_at')->nullable()->after('account_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'first_name',
                'last_name',
                'phone',
                'governorate',
                'city',
                'latitude',
                'longitude',
                'avatar_path',
                'role',
                'account_status',
                'gdpr_consent_at',
            ]);
        });
    }
};
