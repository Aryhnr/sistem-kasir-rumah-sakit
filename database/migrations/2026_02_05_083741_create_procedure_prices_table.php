<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procedure_prices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('procedure_id');
            $table->decimal('unit_price', 15, 2);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
            $table->foreign('procedure_id')
                  ->references('id')
                  ->on('procedures')
                  ->onDelete('cascade');
            $table->index(['procedure_id', 'start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procedure_prices');
    }
};