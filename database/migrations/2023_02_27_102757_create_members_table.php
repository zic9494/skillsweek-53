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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string(column: "name");
            $table->string(column: "passwd");
            $table->integer(column: "right");
            $table->timestamps();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
