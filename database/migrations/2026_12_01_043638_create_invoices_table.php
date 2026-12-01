<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->unique();
            $table->string('number')->nullable();
            $table->string('cufe')->nullable();
            $table->boolean('is_validated')->default(false);
            $table->string('status')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_identification')->nullable();
            $table->decimal('total', 15, 2)->default(0);
            $table->string('public_url')->nullable();
            $table->json('api_response')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
