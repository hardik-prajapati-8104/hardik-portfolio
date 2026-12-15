<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schema_entries', function (Blueprint $t) {
            $t->id();
            $t->string('schema_name', 150);
            $t->string('schema_type', 40)->index();
            $t->string('placement', 10)->default('page');          // page | site
            $t->string('page_path', 191)->nullable()->index();     // null when placement = site
            $t->text('schema_description')->nullable();
            $t->string('schema_url', 500)->nullable();
            $t->string('schema_id', 500)->nullable();
            $t->string('author_name', 150)->nullable();
            $t->string('publisher_name', 150)->nullable();
            $t->string('image_url', 500)->nullable();
            $t->date('date_published')->nullable();
            $t->date('date_modified')->nullable();
            $t->json('same_as')->nullable();
            $t->json('faq_items')->nullable();
            $t->json('howto_steps')->nullable();
            $t->json('breadcrumb_items')->nullable();
            $t->json('additional_properties')->nullable();
            $t->longText('custom_jsonld')->nullable();
            $t->boolean('custom_only')->default(false);
            $t->string('validation_status', 12)->default('pending'); // valid | warnings | invalid
            $t->json('validation_messages')->nullable();
            $t->timestamp('validated_at')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schema_entries');
    }
};
