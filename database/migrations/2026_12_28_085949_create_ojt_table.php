
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ojt', function (Blueprint $table) {
            $table->id('ojtid');
            $table->string('studentid')->nullable();
            $table->string('title')->nullable();
            $table->string('fullname');
            $table->text('currentaddress')->nullable();
            $table->string('Gender')->nullable();

            $table->string('CompanyName')->nullable();
            $table->text('CompanyAddress')->nullable();

            $table->string('cmpcoorfn')->nullable();
            $table->string('cmpcoorjp')->nullable();

            $table->string('endrecpfn')->nullable();
            $table->string('endrecpjp')->nullable();

            $table->string('guardian')->nullable();
            $table->string('messgracc')->nullable();

             $table->string('semay')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ojt');
    }
};
