<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('category_mobile', function (Blueprint $table) {
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mobile_id')->constrained()->cascadeOnDelete();
            $table->primary(['category_id', 'mobile_id']);
        });

        Schema::create('specifications', function (Blueprint $table) {
            $table->id();
            $table->string('group');
            $table->string('key');
            $table->string('slug')->unique();
            $table->string('type')->default('Text');
            $table->string('unit')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['group', 'key']);
        });

        Schema::create('mobile_specification', function (Blueprint $table) {
            $table->foreignId('mobile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('specification_id')->constrained()->cascadeOnDelete();
            $table->text('value');
            $table->timestamps();
            $table->primary(['mobile_id', 'specification_id']);
        });

        Schema::create('mobile_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mobile_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('alt_text')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
            $table->index(['mobile_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobile_images');
        Schema::dropIfExists('mobile_specification');
        Schema::dropIfExists('specifications');
        Schema::dropIfExists('category_mobile');
        Schema::dropIfExists('categories');
    }
};
