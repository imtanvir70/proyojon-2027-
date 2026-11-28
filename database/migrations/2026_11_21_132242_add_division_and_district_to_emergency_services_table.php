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
        Schema::table('emergency_services', function (Blueprint $table) {
            $table->string('division', 50)->nullable()->index()->after('address');
            $table->string('district', 50)->nullable()->index()->after('division');
            $table->index(['type', 'division', 'is_active']);
            $table->index(['type', 'district', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emergency_services', function (Blueprint $table) {
            $table->dropIndex(['type', 'division', 'is_active']);
            $table->dropIndex(['type', 'district', 'is_active']);
            $table->dropColumn(['division', 'district']);
        });
    }
};
