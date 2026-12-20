<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users');
            $table->foreignId('executor_id')->nullable()->constrained('users');
            $table->foreignIdFor(\App\Models\Category::class);
            $table->foreignIdFor(\App\Models\Subcategory::class);
            $table->string('title');
            $table->text('description');
            $table->string('city');
            $table->string('address');
            $table->date('start_date');
            $table->date('end_date');
            $table->float('budget_min');
            $table->float('budget_max');
            $table->string('status');
            $table->boolean('is_blocked')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
