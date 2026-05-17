<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── USERS: theme_settings JSON untuk kustomisasi tema toko
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'theme_settings')) {
                $table->json('theme_settings')->nullable()->after('store_theme');
            }
        });

        // ── WITHDRAWALS: bukti transfer dari admin
        Schema::table('withdrawals', function (Blueprint $table) {
            if (!Schema::hasColumn('withdrawals', 'proof_image')) {
                $table->string('proof_image')->nullable()->after('admin_notes');
            }
            if (!Schema::hasColumn('withdrawals', 'transfer_ref')) {
                $table->string('transfer_ref', 100)->nullable()->after('proof_image');
            }
        });

        // ── PRODUCTS: dukung dua mode thumbnail (upload + URL online)
        // Kolom `thumbnail` tetap untuk path upload.
        // Kolom `thumbnail_url` untuk URL online (Unsplash dll).
        // Aksesor di model akan prioritaskan upload, fallback URL, fallback default.
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'thumbnail_url_external')) {
                $table->string('thumbnail_url_external', 500)->nullable()->after('thumbnail');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'theme_settings')) {
                $table->dropColumn('theme_settings');
            }
        });
        Schema::table('withdrawals', function (Blueprint $table) {
            if (Schema::hasColumn('withdrawals', 'proof_image'))  $table->dropColumn('proof_image');
            if (Schema::hasColumn('withdrawals', 'transfer_ref')) $table->dropColumn('transfer_ref');
        });
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'thumbnail_url_external')) {
                $table->dropColumn('thumbnail_url_external');
            }
        });
    }
};
