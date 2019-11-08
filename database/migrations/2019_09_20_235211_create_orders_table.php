<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->increments('OrderID')->unsigned();
            $table->integer('CustomerID')->unsigned();
            $table->foreign('CustomerID')->references('CustomerID')->on('customers')->onDelete('cascade');
            $table->integer('PaymentID')->unsigned();
            $table->foreign('PaymentID')->references('PaymentID')->on('payments')->onDelete('cascade');
            $table->integer('ShipperID')->unsigned();
            $table->foreign('ShipperID')->references('ShipperID')->on('shippers')->onDelete('cascade');
            $table->integer('OrderNumber');
            $table->dateTime('OrderDate');
            $table->dateTime('ShipDate');
            $table->dateTime('RequiredDate')->nullable(false)->change();
            $table->float('Freight');
            $table->float('SalesTax');
            $table->string('TransactStatus');
            $table->string('ErrLoc');
            $table->string('ErrMsg');
            $table->boolean('Fulfilled');
            $table->boolean('Deleted');
            $table->float('Paid');
            $table->dateTime('PaymentDate');
            $table->string('timestamp');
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
        Schema::dropIfExists('orders');
    }
}
