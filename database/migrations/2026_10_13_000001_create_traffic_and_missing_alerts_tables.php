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
        // 1. Traffic Alerts Table
        Schema::create('traffic_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('category', ['heavy_traffic', 'accident', 'road_blocked', 'waterlogging', 'vip_movement'])->index();
            $table->string('road_name');
            $table->string('city')->default('Dhaka');
            $table->text('note')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->unsignedInteger('upvotes')->default(1);
            $table->enum('status', ['active', 'cleared', 'expired'])->default('active')->index();
            $table->timestamp('expires_at')->index();
            $table->timestamps();

            $table->index(['lat', 'lng']);
        });

        // 2. Missing Alerts Table
        Schema::create('missing_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('category', ['vehicle', 'person', 'pet', 'valuable'])->index();
            $table->string('title');
            $table->string('identifier')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('last_seen_location');
            $table->decimal('lat', 10, 7);
            $table->decimal('lng', 10, 7);
            $table->string('contact_phone');
            $table->string('reward')->nullable();
            $table->enum('status', ['active', 'resolved', 'cancelled'])->default('active')->index();
            $table->timestamps();

            $table->index(['lat', 'lng']);
        });

        // 3. Missing Alert Sightings Table
        Schema::create('missing_alert_sightings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('missing_alert_id')->constrained('missing_alerts')->cascadeOnDelete();
            $table->string('reporter_phone')->nullable();
            $table->string('location_name');
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->text('note');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('missing_alert_sightings');
        Schema::dropIfExists('missing_alerts');
        Schema::dropIfExists('traffic_alerts');
    }
};

