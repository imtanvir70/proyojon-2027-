<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Blood Donors Table
        Schema::create('blood_donors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('blood_group'); // A+, A-, B+, B-, AB+, AB-, O+, O-
            $table->string('phone')->unique();
            $table->string('address'); // District Name
            $table->string('lat')->nullable();
            $table->string('lng')->nullable();
            $table->string('diseases')->nullable(); // For optional medical conditions
            $table->date('last_donation_date')->nullable();
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });

        // 2. Blood Requests Table
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('blood_group');
            $table->integer('bags_needed')->default(1);
            $table->string('hospital_name');
            $table->string('lat')->nullable();
            $table->string('lng')->nullable();
            $table->string('phone');
            $table->text('note')->nullable(); // Optional message
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
        Schema::dropIfExists('blood_donors');
    }
};