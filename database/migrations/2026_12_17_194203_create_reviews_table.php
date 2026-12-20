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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Order::class)->unique();
            $table->foreignId('executor_id')->nullable()->constrained('users');
            $table->foreignId('customer_id')->nullable()->constrained('users');
            $table->integer('rating');
            $table->text('comment')->nullable();
            $table->boolean('is_hidden');
            $table->string('hide_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
