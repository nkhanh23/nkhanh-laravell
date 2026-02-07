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

        if (! Schema::hasTable('comments')) {
            // Tạo bảng
            Schema::create('comments', function (Blueprint $table) {
                $table->id();
                $table->text('content');
                //Tạo cột post_id trỏ khóa ngoại tới bảng posts
                $table->unsignedInteger('post_id');
                $table->foreign('post_id')->references('id')->on('posts')->cascadeOnDelete();
                // $table->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
