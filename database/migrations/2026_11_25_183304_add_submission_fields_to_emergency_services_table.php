<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('emergency_services', function (Blueprint $table) {
            if (!Schema::hasColumn('emergency_services', 'submitted_by')) {
                $table->unsignedBigInteger('submitted_by')->nullable()->after('is_active')->index();
            }
            if (!Schema::hasColumn('emergency_services', 'verification_status')) {
                $table->string('verification_status', 20)->default('approved')->after('submitted_by')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('emergency_services', function (Blueprint $table) {
            if (Schema::hasColumn('emergency_services', 'verification_status')) {
                $table->dropColumn('verification_status');
            }
            if (Schema::hasColumn('emergency_services', 'submitted_by')) {
                $table->dropColumn('submitted_by');
            }
        });
    }
};
