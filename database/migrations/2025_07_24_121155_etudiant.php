<?php

use Illuminate\Support\Facades\Schema;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create ('etudiant',function(Blueprint $table){
        $table->Integer('id')->autoIncrement()->require();
        $table->String('name')->require();
        $table->String('surname')->require();
        $table->String('email')->unique();
        $table->boolean('statut')->default(false);
       });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
