<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('likes', function (Blueprint $table) {
            if (!Schema::hasColumn('likes', 'note_id')) {
                $table->unsignedBigInteger('note_id')->after('id');
                // اگر می‌خواهید FK بگذارید و جدول notes دارید:
                // $table->foreign('note_id')->references('id')->on('notes')->cascadeOnDelete();
            }
            if (!Schema::hasColumn('likes', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('note_id');
                // اگر کاربران‌تان در جدول clients هستند و نه users:
                // $table->foreign('user_id')->references('id')->on('clients')->nullOnDelete();
            }

            // جلوگیری از لایک تکراری
            if (!Schema::hasColumn('likes', 'note_id') || !Schema::hasColumn('likes', 'user_id')) {
                // اگر ایندکس قبلاً نبود، اضافه‌اش کنید
                $table->unique(['note_id','user_id'], 'likes_note_user_unique');
            }
        });
    }

    public function down(): void
    {
        Schema::table('likes', function (Blueprint $table) {
            if (Schema::hasColumn('likes', 'note_id') && Schema::hasColumn('likes', 'user_id')) {
                $table->dropUnique('likes_note_user_unique');
            }
            if (Schema::hasColumn('likes', 'user_id')) $table->dropColumn('user_id');
            if (Schema::hasColumn('likes', 'note_id')) $table->dropColumn('note_id');
        });
    }
};
