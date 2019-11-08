<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSuppliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->increments('SupplierID');
            $table->string('CompanyName');
            $table->string('ContactFName');
            $table->string('ConactLName');
            $table->string('ConactTitle');
            $table->string('Address1');
            $table->string('Address2');
            $table->string('City');
            $table->string('State');
            $table->string('PostalCode');
            $table->string('Country');
            $table->string('Phone');
            $table->string('Fax');
            $table->string('Email');
            $table->string('URL');
            $table->string('PaymentMethods');
            $table->string('DiscountType');
            $table->string('TypeGoods');
            $table->string('Notes');
            $table->boolean('DiscountAvailable');
            $table->boolean('CurrentOrder');
            $table->string('Logo');
            $table->integer('CustomerID')->unsigned();
            $table->integer('SiteURL');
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
        Schema::dropIfExists('suppliers');
    }
}
