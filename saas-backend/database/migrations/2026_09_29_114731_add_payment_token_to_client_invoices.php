<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('client_invoices', function (Blueprint $table) {
            $table->string('payment_token')->nullable()->unique()->after('invoice_number');
        });
    }

    public function down()
    {
        Schema::table('client_invoices', function (Blueprint $table) {
            $table->dropColumn('payment_token');
        });
    }
};