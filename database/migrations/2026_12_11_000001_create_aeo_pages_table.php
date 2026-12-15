<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aeo_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_name', 120);
            $table->string('page_path', 191)->unique();

            $table->string('primary_question', 255)->nullable();
            $table->json('secondary_questions')->nullable();
            $table->text('direct_answer')->nullable();
            $table->text('short_answer')->nullable();
            $table->longText('detailed_answer')->nullable();
            $table->json('faqs')->nullable();                 // [{question, answer(html)}]
            $table->string('question_intent', 20)->nullable();
            $table->string('answer_format', 20)->nullable();
            $table->string('featured_snippet_target', 20)->nullable();
            $table->string('voice_search_query', 255)->nullable();
            $table->json('conversational_keywords')->nullable();
            $table->json('people_also_ask')->nullable();      // [{question, answer}]
            $table->json('how_to')->nullable();               // [{title, text}]
            $table->text('answer_summary')->nullable();
            $table->string('answer_source', 500)->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aeo_pages');
    }
};
