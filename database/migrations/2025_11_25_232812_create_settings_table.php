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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            
            $table->text('gofood_link')->nullable();      
            $table->text('grabfood_link')->nullable();    
            $table->text('shopeefood_link')->nullable();  
            $table->string('whatsapp_number')->nullable(); 
            $table->longText('about_text')->nullable();    
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
