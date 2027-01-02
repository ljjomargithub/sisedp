<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('gradestext', function (Blueprint $table) {
        $table->id();
        $table->string('coursecode');
        $table->string('progysec');
        $table->string('teacher');
        $table->string('adviser');
        $table->string('semay');
        $table->string('status');
        $table->string('gradetext');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('gradestext');
}
};
