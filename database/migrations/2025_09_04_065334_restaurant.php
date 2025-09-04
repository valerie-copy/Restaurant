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
  Schema::create('customers', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->string('phone')->nullable();
    $table->timestamps();
});


Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('customer_id');
    $table->dateTime('order_date');
    $table->decimal('total_price', 8, 2)->default(0.00);
    $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending');
    $table->timestamps();

    // Foreign key
    $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
});


Schema::create('menu_items', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->text('description')->nullable();
    $table->decimal('price', 8, 2);
    $table->boolean('available')->default(true);
    $table->timestamps();
});



Schema::create('payments', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('order_id');
    $table->decimal('amount', 8, 2);
    $table->enum('method', ['cash', 'card', 'online']);
    $table->dateTime('paid_at');
    $table->timestamps();

    // Foreign key
    $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
});




    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('customers');
    }
};
