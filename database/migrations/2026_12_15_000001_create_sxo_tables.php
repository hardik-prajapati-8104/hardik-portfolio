<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sxo_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_name', 120);
            $table->string('page_path', 191)->unique();

            $table->unsignedTinyInteger('page_experience_score')->nullable();   // 0-100 (Lighthouse / PageSpeed Insights)
            $table->decimal('target_page_speed', 4, 1)->nullable();             // seconds
            $table->string('cwv_target', 20)->nullable();
            $table->string('mobile_status', 20)->nullable();
            $table->string('desktop_status', 20)->nullable();
            $table->string('page_readability', 20)->nullable();
            $table->unsignedTinyInteger('content_readability_score')->nullable(); // 0-100 (Flesch reading ease)
            $table->string('heading_structure', 20)->nullable();
            $table->json('internal_links')->nullable();      // [{anchor, target, note}]
            $table->json('related_links')->nullable();       // [{title, url}]
            $table->string('cta_text', 120)->nullable();
            $table->string('cta_destination', 500)->nullable();
            $table->string('primary_goal', 30)->nullable();
            $table->string('secondary_goal', 30)->nullable();
            $table->text('user_journey')->nullable();
            $table->json('image_alt_text')->nullable();      // [{image, alt}]
            $table->text('accessibility_notes')->nullable();
            $table->boolean('breadcrumb_navigation')->default(false);
            $table->boolean('table_of_contents')->default(false);
            $table->boolean('lazy_loading')->default(false);
            $table->boolean('mobile_friendly_content')->default(false);

            $table->boolean('monitor_vitals')->default(true);  // collect real-user LCP / INP / CLS for this page
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['is_active', 'monitor_vitals']);
        });

        // real-user Core Web Vitals measured in visitors' browsers (no cookies, no IP, no user id)
        Schema::create('web_vitals', function (Blueprint $table) {
            $table->id();
            $table->string('page_path', 191);
            $table->string('metric', 3);      // lcp | inp | cls
            $table->string('device', 7);      // mobile | desktop
            $table->double('value');          // ms for lcp/inp, unitless for cls
            $table->timestamp('created_at')->useCurrent();
            $table->index(['page_path', 'metric', 'created_at']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('web_vitals');
        Schema::dropIfExists('sxo_pages');
    }
};
