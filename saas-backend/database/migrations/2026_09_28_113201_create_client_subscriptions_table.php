<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::create('client_subscriptions', function (Blueprint $table) {
        $table->id();

        $table->foreignId('company_id')->constrained()->onDelete('cascade');
        $table->foreignId('client_id')->constrained()->onDelete('cascade');

      
        $table->string('name');
        $table->text('description')->nullable();
        $table->decimal('amount', 8, 2);
        $table->string('billing_cycle'); 

        $table->date('start_date');
        $table->date('end_date');

        $table->string('status')->default('active');

        $table->timestamps();
    });
}

    
    public function down(): void
    {
        Schema::dropIfExists('client_subscriptions');
    }
};
