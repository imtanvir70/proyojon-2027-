<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('name_bn', 100);
            $table->string('name_en', 100);
            $table->string('subtitle_bn', 150)->nullable();
            $table->string('subtitle_en', 150)->nullable();
            $table->string('icon', 100)->default('fa-solid fa-star');
            $table->string('color', 50)->default('primary'); // warning, primary, danger, info, success, etc.
            $table->string('bg_color', 50)->nullable()->default('bg-blue-soft');
            $table->string('link_url', 255)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(1)->index();
            $table->boolean('show_in_nearby')->default(1);
            $table->timestamps();
        });

        Schema::create('hotlines', function (Blueprint $table) {
            $table->id();
            $table->string('number', 30);
            $table->string('number_bn', 30)->nullable();
            $table->string('name_bn', 100);
            $table->string('name_en', 100);
            $table->string('desc_bn', 200)->nullable();
            $table->string('desc_en', 200)->nullable();
            $table->string('icon', 100)->default('fa-solid fa-phone');
            $table->string('color_class', 50)->default('primary');
            $table->string('tint_class', 50)->nullable()->default('tint-blue');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(1)->index();
            $table->timestamps();
        });

        // Seed initial Service Categories
        DB::table('service_categories')->insert([
            [
                'slug' => 'police',
                'name_bn' => 'পুলিশ',
                'name_en' => 'Police',
                'subtitle_bn' => 'থানা ও ফাঁড়ি',
                'subtitle_en' => 'Police & Outposts',
                'icon' => 'fa-solid fa-building-shield',
                'color' => 'warning',
                'bg_color' => 'bg-yellow-soft',
                'link_url' => '/services/police',
                'sort_order' => 1,
                'is_active' => 1,
                'show_in_nearby' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'ambulance',
                'name_bn' => 'অ্যাম্বুলেন্স',
                'name_en' => 'Ambulance',
                'subtitle_bn' => 'রোগী পরিবহন',
                'subtitle_en' => 'Emergency Transport',
                'icon' => 'fa-solid fa-truck-medical',
                'color' => 'primary',
                'bg_color' => 'bg-blue-soft',
                'link_url' => '/services/ambulance',
                'sort_order' => 2,
                'is_active' => 1,
                'show_in_nearby' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'fire_service',
                'name_bn' => 'ফায়ার সার্ভিস',
                'name_en' => 'Fire Service',
                'subtitle_bn' => 'দমকল ও উদ্ধার',
                'subtitle_en' => 'Fire & Rescue',
                'icon' => 'fa-solid fa-fire-extinguisher',
                'color' => 'danger',
                'bg_color' => 'bg-pink-soft',
                'link_url' => '/services/fire_service',
                'sort_order' => 3,
                'is_active' => 1,
                'show_in_nearby' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'hospital',
                'name_bn' => 'হাসপাতাল',
                'name_en' => 'Hospitals',
                'subtitle_bn' => 'জরুরি ও আইসিইউ',
                'subtitle_en' => '24/7 ICU & Care',
                'icon' => 'fa-solid fa-hospital',
                'color' => 'info',
                'bg_color' => 'bg-cyan-soft',
                'link_url' => '/services/hospital',
                'sort_order' => 4,
                'is_active' => 1,
                'show_in_nearby' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'pharmacy',
                'name_bn' => 'ফার্মেসি',
                'name_en' => 'Pharmacy',
                'subtitle_bn' => 'সার্বক্ষণিক ঔষধ',
                'subtitle_en' => 'Round the Clock',
                'icon' => 'fa-solid fa-prescription-bottle-medical',
                'color' => 'success',
                'bg_color' => 'bg-green-soft',
                'link_url' => '/services/pharmacy',
                'sort_order' => 5,
                'is_active' => 1,
                'show_in_nearby' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'blood',
                'name_bn' => 'ব্লাড ব্যাংক',
                'name_en' => 'Blood Bank',
                'subtitle_bn' => 'রক্তদাতা নেটওয়ার্ক',
                'subtitle_en' => 'Donor Network',
                'icon' => 'fa-solid fa-droplet',
                'color' => 'danger',
                'bg_color' => 'bg-red-soft',
                'link_url' => '/blood',
                'sort_order' => 6,
                'is_active' => 1,
                'show_in_nearby' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Seed initial Emergency Hotlines
        DB::table('hotlines')->insert([
            [
                'number' => '999',
                'number_bn' => '৯৯৯',
                'name_bn' => 'জাতীয় জরুরি সেবা',
                'name_en' => 'National Emergency',
                'desc_bn' => 'পুলিশ, অ্যাম্বুলেন্স, ফায়ার',
                'desc_en' => 'Police, Fire, Ambulance',
                'icon' => 'fa-solid fa-phone-volume',
                'color_class' => 'danger',
                'tint_class' => 'tint-red',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'number' => '333',
                'number_bn' => '৩৩৩',
                'name_bn' => 'সরকারি সেবা ও তথ্য',
                'name_en' => 'Citizen & Govt Info',
                'desc_bn' => 'নাগরিক সেবা ও ত্রাণ',
                'desc_en' => 'Relief & Citizen Services',
                'icon' => 'fa-solid fa-circle-info',
                'color_class' => 'primary',
                'tint_class' => 'tint-blue',
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'number' => '109',
                'number_bn' => '১০৯',
                'name_bn' => 'নারী ও শিশু সুরক্ষা',
                'name_en' => 'Women & Child Helpline',
                'desc_bn' => 'আইনি সহায়তা ও তাৎক্ষণিক উদ্ধার',
                'desc_en' => 'Legal Aid & Rescue',
                'icon' => 'fa-solid fa-people-roof',
                'color_class' => 'warning',
                'tint_class' => 'tint-amber',
                'sort_order' => 3,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'number' => '16263',
                'number_bn' => '১৬২৬৩',
                'name_bn' => 'স্বাস্থ্য বাতায়ন',
                'name_en' => 'National Health Desk',
                'desc_bn' => '২৪/৭ ডাক্তারের পরামর্শ',
                'desc_en' => '24/7 Doctor Consult',
                'icon' => 'fa-solid fa-stethoscope',
                'color_class' => 'success',
                'tint_class' => 'tint-green',
                'sort_order' => 4,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotlines');
        Schema::dropIfExists('service_categories');
    }
};
