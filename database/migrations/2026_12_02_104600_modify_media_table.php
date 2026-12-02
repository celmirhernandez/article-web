<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->string('mediable_type')->nullable()->after('id');
            $table->string('uploader_type')->nullable()->after('mediable_id');
            $table->string('uploader_id')->nullable()->after('uploader_type');

            $table->dropConstrainedForeignId('user_id');

            $table->index(['mediable_type', 'mediable_id']);
            $table->index(['uploader_type', 'uploader_id']);
        });
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropIndex(['mediable_type', 'mediable_id']);
            $table->dropIndex(['uploader_type', 'uploader_id']);

            $table->dropColumn(['mediable_type', 'uploader_type', 'uploader_id']);
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });
    }
};
