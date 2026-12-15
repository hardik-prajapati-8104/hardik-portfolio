<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('geo_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_name', 120);
            $table->string('page_path', 191)->unique();

            $table->string('primary_topic', 255)->nullable();
            $table->string('entity_name', 255)->nullable();
            $table->string('entity_type', 30)->nullable();
            $table->string('brand_identity', 255)->nullable();
            $table->string('topic_authority', 30)->nullable();
            $table->text('content_summary')->nullable();
            $table->text('ai_overview_summary')->nullable();
            $table->json('key_facts')->nullable();              // [string]
            $table->json('unique_insights')->nullable();        // [string]
            $table->json('supporting_evidence')->nullable();    // [{text, url}]
            $table->json('statistics')->nullable();             // [{label, value, source}]
            $table->json('trusted_sources')->nullable();        // [{name, url}]
            $table->json('reference_urls')->nullable();         // [url]
            $table->json('related_entities')->nullable();       // [string]
            $table->json('contextual_keywords')->nullable();    // [string]
            $table->json('semantic_topics')->nullable();        // [string]
            $table->text('expert_author')->nullable();
            $table->json('citation_statements')->nullable();    // [string]
            $table->date('content_freshness_date')->nullable();
            $table->date('last_verified_date')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('geo_pages');
    }
};
