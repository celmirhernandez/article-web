<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->longText('content')->nullable()->after('description');
            $table->string('excerpt')->nullable()->after('content');
            $table->string('seo_title')->nullable()->after('excerpt');
            $table->string('seo_description')->nullable()->after('seo_title');
            $table->string('category')->nullable()->after('seo_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('content');
            $table->dropColumn('excerpt');
            $table->dropColumn('seo_title');
            $table->dropColumn('seo_description');
            $table->dropColumn('category');
        });
    }
};
