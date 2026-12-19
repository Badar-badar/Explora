<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained()->restrictOnDelete();
            $table->string('model');
            $table->string('slug')->unique();
            $table->string('processor')->nullable()->index();
            $table->string('gpu')->nullable();
            $table->string('operating_system')->nullable();
            $table->unsignedInteger('price')->default(0)->index();
            $table->unsignedInteger('old_price')->nullable();
            $table->char('currency', 3)->default('PKR');
            $table->string('status')->default('Latest')->index();
            $table->decimal('rating', 2, 1)->default(0);
            $table->unsignedTinyInteger('popularity')->default(0);
            $table->unsignedSmallInteger('ram_gb')->nullable()->index();
            $table->unsignedSmallInteger('storage_gb')->nullable()->index();
            $table->unsignedSmallInteger('battery_mah')->nullable();
            $table->unsignedSmallInteger('refresh_rate_hz')->nullable()->index();
            $table->unsignedSmallInteger('charging_w')->nullable();
            $table->string('rear_camera')->nullable();
            $table->string('front_camera')->nullable();
            $table->decimal('display_size', 3, 1)->nullable();
            $table->string('display_type')->nullable();
            $table->string('resolution')->nullable();
            $table->string('network', 20)->nullable()->index();
            $table->string('build')->nullable();
            $table->unsignedSmallInteger('weight_g')->nullable();
            $table->json('colors')->nullable();
            $table->json('pros')->nullable();
            $table->json('cons')->nullable();
            $table->date('release_date')->nullable();
            $table->string('sim_type')->nullable();
            $table->string('warranty')->nullable();
            $table->text('description')->nullable();
            $table->text('ai_summary')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->timestamps();
            $table->index(['is_published', 'status', 'price']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobiles');
    }
};
