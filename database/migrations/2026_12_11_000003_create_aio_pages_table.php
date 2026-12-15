<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aio_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_name', 120);
            $table->string('page_path', 191)->unique();

            $table->string('ai_content_title', 255)->nullable();
            $table->text('ai_content_summary')->nullable();
            $table->text('ai_overview_description')->nullable();
            $table->string('primary_ai_topic', 255)->nullable();
            $table->json('ai_context_keywords')->nullable();      // [string]
            $table->text('entity_description')->nullable();
            $table->json('entity_relationships')->nullable();     // [{entity, relation, related}]
            $table->json('knowledge_graph_entities')->nullable(); // [{name, type, url}]
            $table->string('content_classification', 30)->nullable();
            $table->string('content_category', 30)->nullable();
            $table->text('ai_friendly_intro')->nullable();
            $table->json('key_takeaways')->nullable();            // [string]
            $table->json('important_facts')->nullable();          // [string]
            $table->text('ai_content_instructions')->nullable();
            $table->json('source_attribution')->nullable();       // [{name, url, note}]
            $table->string('content_update_frequency', 20)->nullable();
            $table->text('machine_readable_summary')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aio_pages');
    }
};
