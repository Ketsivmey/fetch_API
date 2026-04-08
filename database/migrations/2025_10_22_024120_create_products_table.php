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
            $table->id();
            $table->string('name',100);
            $table->decimal('price',10,2);
            $table->integer('qty');
            $table->longText('image');
            $table->tinyInteger('isInStock')
                  ->virtualAs('CASE WHEN qty > 0 THEN 1 ELSE 0 END') // ប្រើ 'qty'
                  ->stored();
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
