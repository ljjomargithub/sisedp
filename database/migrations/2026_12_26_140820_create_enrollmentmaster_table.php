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
        Schema::create('enrollmentmaster', function (Blueprint $table) {
            $table->id();
            $table->string('enMasterid');
            $table->string('studentnumber');
            $table->string('semester');
            $table->string('acadyear');
            $table->string('program');
            $table->string('yearsec');
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollmentmaster');
    }
};
