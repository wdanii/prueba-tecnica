<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customerId')->constrained('customers')->onDelete('cascade');
        $table->string('orderNumber')->unique();
        $table->enum('status', ['CREATED', 'PAID', 'CANCELLED'])->default('CREATED');
        $table->decimal('totalAmount', 10, 2);
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
