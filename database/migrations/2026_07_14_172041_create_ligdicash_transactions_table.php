<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ligdicash_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');

            // Champs du payload (rien que la doc)
            $table->string('transaction_id')->unique();
            $table->json('items');
            $table->integer('total_amount');
            $table->string('devise')->default('XOF');
            $table->string('description');
            $table->string('customer')->default('');
            $table->string('customer_firstname')->nullable();
            $table->string('customer_lastname')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('store_name');
            $table->string('store_website_url');
            $table->string('cancel_url');
            $table->string('return_url');
            $table->string('callback_url');

            // Champs de la réponse
            $table->string('token')->nullable();
            $table->string('payment_url')->nullable();
            $table->string('response_code')->nullable();
            $table->string('response_text')->nullable();
            $table->string('status')->default('pending');
            $table->json('response_data')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ligdicash_transactions');
    }
};
