<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up()
{
    Schema::create('client_payments', function (Blueprint $table) {
        $table->id();

        $table->foreignId('company_id')->constrained()->onDelete('cascade');
        $table->foreignId('client_invoice_id')->constrained()->onDelete('cascade');

        $table->decimal('amount', 8, 2);
        $table->string('method');
        $table->string('status')->default('success');

        $table->timestamps();
    });
}

    
    public function down(): void
    {
        Schema::dropIfExists('client_payments');
    }
};
