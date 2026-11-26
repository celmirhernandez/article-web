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
            $table->dropColumn([
                'name',
                'directory',
                'path',
                'filename',
                'source',
            ]);

            $table->string('title')->nullable();
            $table->string('excerpts')->nullable();
            $table->string('views')->nullable();
            $table->string('image_path')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn([
                'title',
                'excerpts',
                'image_path',
                'views',
            ]);
        });
    }
};
