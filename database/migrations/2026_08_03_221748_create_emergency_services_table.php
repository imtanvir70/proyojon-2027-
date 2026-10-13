<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emergency_services', function (Blueprint $table) {
            $table->id();
            $table->string('type', 50); // police, fire_service, ambulance, blood_donor etc.
            $table->string('name_bn')->nullable();
            $table->string('name_en')->index(); // ইনডেক্স করা হলো দ্রুত সার্চের জন্য
            $table->string('blood_group', 10)->nullable()->index(); // ব্লাড গ্রুপিং ফিল্টার ফাস্ট হবে
            $table->string('phone', 50)->index(); // ফোন নম্বর দিয়ে সার্চ দ্রুত হবে
            $table->text('address')->nullable();
            $table->string('lat', 50)->nullable();
            $table->string('lng', 50)->nullable();
            $table->date('last_donation_date')->nullable();
            $table->boolean('is_active')->default(1)->index(); // একটিভ স্ট্যাটাস ফিল্টারিংয়ের জন্য
            $table->timestamps();

            // কম্পোজিট ইনডেক্স (ধরা যাক একই টাইপের অনেক ডেটা দ্রুত ফেচ করতে হবে)
            $table->index(['type', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emergency_services');
    }
};