<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seo_redirects', function (Blueprint $t) {
            $t->id();
            $t->string('redirect_name', 150);
            $t->string('source_url', 300);
            $t->string('destination_url', 500);
            $t->unsignedSmallInteger('redirect_type')->default(301);       // 301 | 302 | 307 | 308
            $t->string('redirect_status', 10)->default('active');           // active | draft | archived
            $t->boolean('is_enabled')->default(true);
            $t->string('match_type', 10)->default('exact');                 // exact | wildcard | regex
            $t->boolean('preserve_query')->default(true);
            $t->boolean('case_sensitive')->default(false);
            $t->text('notes')->nullable();
            $t->date('expires_at')->nullable();
            $t->unsignedBigInteger('hits')->default(0);
            $t->timestamp('last_accessed_at')->nullable();
            $t->timestamps();

            $t->index(['redirect_status', 'is_enabled']);
            $t->index('source_url');
        });

        Schema::create('seo_redirect_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('redirect_id')->nullable()->constrained('seo_redirects')->nullOnDelete();
            $t->string('requested_path', 255);
            $t->string('destination', 500)->nullable();
            $t->unsignedSmallInteger('status_code');                         // 301/302/307/308, or 404 for broken links
            $t->string('referrer_host', 190)->nullable();                    // host only – no IP, cookies or user agent are stored
            $t->timestamp('created_at')->useCurrent()->index();
            $t->index(['status_code', 'requested_path']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_redirect_logs');
        Schema::dropIfExists('seo_redirects');
    }
};
