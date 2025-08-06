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
        Schema::create('products', function (Blueprint $table) {
            // ------------ Mine --------------
            // $table->id();
            // $table->unsignedBigInteger('category_id')->index();
            // $table->unsignedBigInteger('sub_category_id')->nullable()->index();
            // $table->unsignedBigInteger('child_category_id')->nullable()->index();
            // $table->unsignedBigInteger('brand_id')->nullable()->index();
            // $table->string('name');
            // $table->string('slug')->unique();
            // $table->text('short_description')->nullable();
            // $table->longText('long_description')->nullable();
            // $table->decimal('price', 10, 2);
            // $table->decimal('old_price', 10, 2)->nullable();
            // // $table->decimal('discount_price', 10, 2)->nullable();
            // $table->integer('stock')->default(0);
            // $table->string('sku')->nullable()->unique();
            // $table->string('image')->nullable();
            // $table->boolean('status')->default(1); // 1 = Active, 0 = Inactive
            // $table->timestamps();

            // // Foreign keys
            // $table->foreign('brand_id')->references('id')->on('brands')->onDelete('set null');
            // $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            // $table->foreign('sub_category_id')->references('id')->on('sub_categories')->onDelete('set null');
            // $table->foreign('child_category_id')->references('id')->on('child_categories')->onDelete('set null');
            // ------------- End -------------

            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('brand_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->string('unit')->nullable(); // optional unit name (like pcs, box, kg)
            $table->integer('stock')->default(0);
            // $table->string('sku')->nullable()->unique();
            $table->decimal('purchase_price', 10, 2)->nullable();
            $table->decimal('selling_price', 10, 2)->nullable();
            // $table->decimal('discount_price', 10, 2)->nullable();
            $table->text('description')->nullable();
            $table->boolean('status')->default(1); // 1 = Active, 0 = Inactive
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
