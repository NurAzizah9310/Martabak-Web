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
        Schema::table('promos', function (Blueprint $table) {
            $table->enum('tipe_diskon', ['persen', 'nominal'])->default('nominal')->after('keterangan');
            
            $table->integer('nilai_diskon')->default(0)->after('tipe_diskon');
            
            $table->integer('minimal_belanja')->default(0)->after('nilai_diskon');
        });
    }

    public function down()
    {
        Schema::table('promos', function (Blueprint $table) {
            $table->dropColumn(['tipe_diskon', 'nilai_diskon', 'minimal_belanja']);
        });
    }
};
