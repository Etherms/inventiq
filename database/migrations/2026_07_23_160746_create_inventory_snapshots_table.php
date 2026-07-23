<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_snapshots', function (Blueprint $table) {
            $table->id();

            /*
             * Add organization_id or business_id here if Inventiq
             * supports multiple organizations.
             */
            // $table->foreignId('organization_id')
            //     ->constrained()
            //     ->cascadeOnDelete();

            $table->date('snapshot_date')->unique();

            $table->decimal('inventory_value', 15, 2)->default(0);
            $table->decimal('potential_sales_value', 15, 2)->default(0);
            $table->decimal('potential_gross_profit', 15, 2)->default(0);

            $table->unsignedInteger('low_stock_items')->default(0);
            $table->unsignedInteger('out_of_stock_items')->default(0);

            $table->timestamps();

            $table->index('snapshot_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_snapshots');
    }
};