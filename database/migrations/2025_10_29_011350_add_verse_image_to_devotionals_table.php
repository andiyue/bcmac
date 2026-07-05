<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('devotionals', function (Blueprint $table) {
        $table->text('verse_image')->nullable()->after('is_featured');
    });
}

public function down()
{
    Schema::table('devotionals', function (Blueprint $table) {
        $table->dropColumn('verse_image');
    });
}
};
