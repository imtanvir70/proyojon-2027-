<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'fcm_token')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('fcm_token')->nullable()->after('password');
            });
        }

        if (Schema::hasTable('blood_requests') && !Schema::hasColumn('blood_requests', 'urgency')) {
            Schema::table('blood_requests', function (Blueprint $table) {
                $table->string('urgency')->nullable()->default('জরুরি')->after('bags_needed');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'fcm_token')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('fcm_token');
            });
        }

        if (Schema::hasTable('blood_requests') && Schema::hasColumn('blood_requests', 'urgency')) {
            Schema::table('blood_requests', function (Blueprint $table) {
                $table->dropColumn('urgency');
            });
        }
    }
};
