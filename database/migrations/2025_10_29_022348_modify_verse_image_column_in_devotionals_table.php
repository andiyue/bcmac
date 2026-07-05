<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('devotionals', function (Blueprint $table) {
            $table->longText('verse_image')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('devotionals', function (Blueprint $table) {
            $table->text('verse_image')->nullable()->change();
        });
    }
};