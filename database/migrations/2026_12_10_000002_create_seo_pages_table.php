<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seo_pages', function (Blueprint $table) {
            $table->id();

            // which page the settings belong to ("*" = site-wide defaults)
            $table->string('page_name', 120);
            $table->string('page_path', 191)->unique();

            // SEO management
            $table->string('seo_title', 255)->nullable();
            $table->text('meta_description')->nullable();
            $table->json('meta_keywords')->nullable();
            $table->string('focus_keyword', 120)->nullable();
            $table->json('secondary_keywords')->nullable();
            $table->string('search_intent', 20)->nullable();
            $table->string('canonical_url', 500)->nullable();
            $table->json('meta_robots')->nullable();
            $table->string('meta_author', 120)->nullable();
            $table->string('meta_publisher', 120)->nullable();
            $table->string('meta_language', 10)->nullable();
            $table->string('meta_copyright', 160)->nullable();
            $table->string('breadcrumb_title', 120)->nullable();
            $table->string('seo_slug', 120)->nullable()->unique();
            $table->json('custom_meta_tags')->nullable();
            $table->longText('head_scripts')->nullable();

            // additional SEO settings
            $table->integer('max_snippet')->nullable();
            $table->string('max_image_preview', 10)->nullable();
            $table->integer('max_video_preview')->nullable();
            $table->string('canonical_override', 500)->nullable();
            $table->string('pagination_canonical', 10)->default('self');
            $table->json('hreflang')->nullable();
            $table->boolean('sitemap_include')->default(true);
            $table->decimal('sitemap_priority', 2, 1)->default(0.5);
            $table->string('sitemap_changefreq', 10)->default('monthly');

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sitemap_include']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_pages');
    }
};
