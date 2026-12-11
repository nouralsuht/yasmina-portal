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
        Schema::create('policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained('users');
            $table->unsignedBigInteger('yasmina_policy_id')->unique();

            $table->string('customer_name');
            $table->string('customer_nationality_id', 20);
            $table->json('personal_details');
            $table->json('building_details');
            $table->json('address');

            $table->string('insurance_provider');
            $table->decimal('property_cost', 14, 2)->nullable();
            $table->decimal('contents_cost', 14, 2)->nullable();
            $table->decimal('price', 14, 2);
            $table->date('start_date');
            $table->string('status');

            $table->text('payment_link')->nullable();
            $table->text('policy_url')->nullable();
            $table->text('invoice_url')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('policies');
    }
};
