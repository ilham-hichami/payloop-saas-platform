<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('client_invoices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('client_id')->constrained()->onDelete('cascade');

           
            $table->foreignId('client_subscription_id')
                  ->nullable()
                  ->constrained()
                  ->onDelete('set null');

           
            $table->string('invoice_number')->unique();

            $table->decimal('amount', 8, 2);
            $table->decimal('tax', 10, 2)->default(0);       
            $table->decimal('total', 10, 2)->default(0);    
            $table->string('status')->default('pending');

            $table->date('issue_date')->nullable();          
            $table->date('due_date')->nullable();
            $table->timestamp('paid_at')->nullable();        
            $table->text('notes')->nullable();              

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_invoices');
    }
};