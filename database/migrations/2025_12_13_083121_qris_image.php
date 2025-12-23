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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('gofood_link')->nullable();
            $table->string('grabfood_link')->nullable();
            $table->string('shopeefood_link')->nullable();
            $table->text('about_text')->nullable();
            $table->string('qris_image')->nullable();
        });
    }

    public function down()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['gofood_link', 'grabfood_link', 'shopeefood_link', 'about_text', 'qris_image']);
        });
    }
};
