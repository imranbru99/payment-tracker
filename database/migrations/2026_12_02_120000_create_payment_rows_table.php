<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_rows', function (Blueprint $table) {
            $table->id();
            $table->string('payer');
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('method');
            $table->date('paid_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_rows');
    }
};
