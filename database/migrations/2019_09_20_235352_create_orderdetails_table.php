<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrderdetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orderdetails', function (Blueprint $table) {
            $table->increments('OrderDetailID');
            $table->integer('ProductID')->unsigned();
            $table->foreign('ProductID')->references('ProductID')->on('products')->onDelete('cascade');
            $table->integer('OrderID')->unsigned();
            $table->foreign('OrderID')->references('OrderID')->on('orders')->onDelete('cascade');
            $table->float('Price');
            $table->float('Quantity');
            $table->float('Discount');
            $table->float('Total');
            $table->string('IDSKU');
            $table->string('Size');
            $table->string('Color');
            $table->string('Fulfilled');
            $table->string('ShipDate');
            $table->dateTime('BillDate');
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
        Schema::dropIfExists('orderdetails');
    }
}
