<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Store links — fitur utama Lynk.id/Linktree style
        Schema::create('store_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');                       // judul link
            $table->string('url');                         // URL tujuan
            $table->string('icon')->nullable();            // emoji atau nama icon
            $table->string('type')->default('link');       // link | whatsapp | instagram | youtube | shopee | tokopedia | custom
            $table->string('thumbnail')->nullable();       // gambar opsional
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->integer('click_count')->default(0);
            $table->timestamps();
        });

        // Link click analytics
        Schema::create('link_clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_link_id')->constrained()->onDelete('cascade');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('referer')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('link_clicks');
        Schema::dropIfExists('store_links');
    }
};
