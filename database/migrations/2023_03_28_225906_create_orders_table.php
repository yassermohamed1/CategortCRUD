<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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

            $table->id(); // Auto-incrementing ID field
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();


            $table->string('shipping_method'); // Shipping method selected for the order
            $table->decimal('shipping_amount', 8, 2)->nullable(); // Order shipping amount, up to 8 digits with 2 decimal places


            $table->decimal('tax_amount', 8, 2)->nullable(); // Order tax amount, up to 8 digits with 2 decimal places
            $table->decimal('total', 8, 2); // Order total, up to 8 digits with 2 decimal places


            $table->string('payment_method'); // Payment method used for the order
            $table->string('payment_status')->default('pending'); // Payment status for the order


            $table->string('status')->default('pending'); // Order status
            $table->string('notes')->nullable(); // Additional notes for the order

            $table->timestamps(); // Timestamps for creation and updates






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
