<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('invoices', function (Blueprint $table) {
        $table->id();

        $table->foreignId('company_id')
              ->constrained()
              ->onDelete('cascade');

      
        $table->foreignId('plan_id')
              ->constrained()
              ->onDelete('cascade');

        $table->decimal('amount', 8, 2);
        $table->string('status')->default('pending');
        $table->date('due_date')->nullable();

        $table->timestamps();
    });
}

public function down()
{
    Schema::table('invoices', function (Blueprint $table) {
        $table->dropForeign(['plan_id']);
        $table->dropColumn('plan_id');
    });
}
};
