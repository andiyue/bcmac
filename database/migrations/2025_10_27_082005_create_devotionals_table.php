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
        Schema::create('devotionals', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('scripture');
            $table->text('message');
            $table->text('reflection')->nullable();
            $table->string('author')->nullable();
            $table->date('devotional_date')->unique();
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false);
           $table->longText('verse_image')->nullable(); // ✅ Add this
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devotionals');
    }
};
