<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
 $table->increments('CustomerID')->unsigned();
            $table->string('FirstName');
            $table->string('LastName');
            $table->string('Class');
            $table->string('Room');
            $table->string('Address1');
            $table->string('Address2');
            $table->string('City');
            $table->string('State');
            $table->string('PostalCode');
            $table->string('Country');
            $table->string('Phone');
            $table->string('Email');
            $table->string('VoiceMail');
            $table->string('Password');
            $table->string('CreditCard');
            $table->integer('CreditCardTypeID');
            $table->string('CardExpMo');
            $table->year('CardExpYr');
            $table->string('BillingAddress');
            $table->string('BillingCity');
            $table->string('BillingRegion');
            $table->string('BillingPostalCode');
            $table->string('BillingCountry');
            $table->string('ShipAddress');
            $table->string('ShipCity');
            $table->string('ShipRegion');
            $table->string('ShipPostalCode');
            $table->string('ShipCountry');
            $table->dateTime('DateEntered');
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
        Schema::dropIfExists('customers');
    }
}
