<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            // اگر ستون‌ها وجود ندارند، اضافه کن
            if (!Schema::hasColumn('comments', 'note_id')) {
                $table->unsignedBigInteger('note_id')->after('id');
                // اگر جدول notes دارید، این دو خط را هم اضافه کنید تا کلیدخارجی بگیرد:
                // $table->foreign('note_id')->references('id')->on('notes')->cascadeOnDelete();
            }

            if (!Schema::hasColumn('comments', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('note_id');
                // اگر کاربران در جدول clients هستند:
                // $table->foreign('user_id')->references('id')->on('clients')->nullOnDelete();
            }

            if (!Schema::hasColumn('comments', 'text')) {
                $table->text('text')->after('user_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            if (Schema::hasColumn('comments', 'note_id'))  $table->dropColumn('note_id');
            if (Schema::hasColumn('comments', 'user_id'))  $table->dropColumn('user_id');
            if (Schema::hasColumn('comments', 'text'))     $table->dropColumn('text');
        });
    }
};
