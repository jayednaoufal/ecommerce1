<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
             $table->increments('ProductID')->unsigned();
            $table->string('SKU');
            $table->string('IDSKU');
            $table->integer('VendorProductID');
            $table->string('ProductName');
            $table->string('ProductDescription');
            $table->integer('SupplierID')->unsigned();
            $table->foreign('SupplierID')->references('SupplierID')->on('suppliers')->onDelete('cascade');
            $table->integer('CategoryID')->unsigned();
            $table->foreign('CategoryID')->references('CategoryID')->on('categories')->onDelete('cascade');
            $table->integer('QuantityPerUnit');
            $table->string('UnitSize');
            $table->float('UnitPrice');
            $table->float('MSRP');
            $table->string('AvailableSize');
            $table->string('AvailableColors');
            $table->string('Size');
            $table->string('Color');
            $table->string('Discount');
            $table->float('UnitWeight');
            $table->integer('UnitsInStock');
            $table->integer('UnitsOnOrder');
            $table->integer('ReorderLevel');
            $table->boolean('ProductAvailable');
            $table->boolean('DiscountAvailable');
            $table->boolean('CurrentOrder');
            $table->string('Picture');
            $table->integer('Ranking');
            $table->string('Note');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}
