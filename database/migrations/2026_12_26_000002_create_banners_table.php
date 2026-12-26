<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('image');
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('type', 20)->default('home');                 // page the banner belongs to
            $table->boolean('is_active')->default(true);
            $table->boolean('is_news')->default(false);                  // banner opens a news item
            $table->foreignId('news_id')->nullable()->constrained('news')->nullOnDelete();
            $table->string('event_action', 20)->default('click_button'); // click_button | click_image | register
            $table->string('link_url', 500)->nullable();                 // used when the banner is not tied to news
            $table->boolean('is_animate')->default(false);
            $table->string('animate_name', 60)->nullable();              // AOS animation name, e.g. fade-up
            $table->timestamps();

            $table->index(['type', 'is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
