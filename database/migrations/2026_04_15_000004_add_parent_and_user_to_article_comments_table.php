<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('article_comments', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->constrained('article_comments')->cascadeOnDelete()->after('article_id');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->after('parent_id');
        });
    }

    public function down(): void
    {
        Schema::table('article_comments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropConstrainedForeignId('parent_id');
        });
    }
};
