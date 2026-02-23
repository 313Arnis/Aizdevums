<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aizdevums', function (Blueprint $table) {
            $table->id();
            $table->string('veids')->default('prieksmets');
            $table->string('prieksmets');           
            $table->string('draugs');               
            $table->string('drauga_epasts');
            $table->date('aizdosanas_datums');         
            $table->date('atgriezsanas_datums');    
            $table->boolean('ir_atgriezts')->default(false); 
            $table->timestamps();                  
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aizdevums');
    }
};