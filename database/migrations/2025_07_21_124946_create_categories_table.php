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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            // $table->text('description')->nullable();     // gpt
            $table->string('image');
            $table->boolean('status')->default(1);
            $table->unsignedBigInteger('branch_id')->nullable(); // multi-branch support (gpt)
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('set null');   // gpt
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
