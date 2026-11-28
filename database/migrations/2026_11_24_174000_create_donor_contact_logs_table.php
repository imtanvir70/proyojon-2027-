<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donor_contact_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('donor_id')->index();
            $table->unsignedBigInteger('donor_user_id')->nullable()->index();
            $table->unsignedBigInteger('viewer_user_id')->index();
            $table->string('action_type', 20)->default('call');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->foreign('viewer_user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donor_contact_logs');
    }
};
