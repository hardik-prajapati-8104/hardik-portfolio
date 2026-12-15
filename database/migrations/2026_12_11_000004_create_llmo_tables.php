<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // one site-wide settings row
        Schema::create('llmo_settings', function (Blueprint $table) {
            $table->id();

            $table->text('llm_content_summary')->nullable();
            $table->string('brand_identity', 255)->nullable();
            $table->text('brand_description')->nullable();
            $table->text('about_author')->nullable();
            $table->json('professional_expertise')->nullable();
            $table->json('technical_skills')->nullable();
            $table->json('industry_expertise')->nullable();
            $table->json('core_topics')->nullable();
            $table->json('related_topics')->nullable();
            $table->text('entity_definition')->nullable();
            $table->json('entity_relationships')->nullable();   // [{entity, relation, related}]
            $table->json('faqs')->nullable();                   // [{question, answer}]
            $table->text('author_credentials')->nullable();
            $table->string('official_website', 500)->nullable();
            $table->json('professional_profiles')->nullable(); // [{platform, url}]
            $table->json('reference_sources')->nullable();     // [{name, url, note}]
            $table->string('content_attribution', 255)->nullable();
            $table->date('last_content_verification')->nullable();
            $table->longText('llms_txt_content')->nullable();
            $table->longText('ai_crawler_instructions')->nullable();

            // technical controls
            $table->boolean('llms_enabled')->default(true);
            $table->boolean('robots_enabled')->default(true);
            $table->text('robots_disallow')->nullable();
            $table->boolean('robots_include_sitemap')->default(true);
            $table->json('bot_policy')->nullable();            // {token: allow|block}
            $table->boolean('sitemap_enabled')->default(true);
            $table->boolean('force_canonical_host')->default(false);
            $table->boolean('structured_data_enabled')->default(true);
            $table->string('identity_type', 20)->default('person');
            $table->string('structured_data_scope', 10)->default('home');
            $table->boolean('monitor_crawlers')->default(true);

            $table->timestamps();
        });

        // self-declared crawler visits (user agent only – no IP address is stored)
        Schema::create('crawler_hits', function (Blueprint $table) {
            $table->id();
            $table->string('bot', 40);
            $table->string('path', 255);
            $table->unsignedSmallInteger('status')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['bot', 'created_at']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crawler_hits');
        Schema::dropIfExists('llmo_settings');
    }
};
