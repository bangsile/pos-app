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
        Schema::create('cash_sessions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants');
            $table->foreignUuid('outlet_id')->constrained('outlets');
            $table->foreignUuid('user_id')->constrained('users');
            $table->decimal('opening_cash');
            $table->decimal('expected_cash')->nullable();
            $table->decimal('actual_cash')->nullable();
            $table->decimal('difference')->nullable();
            $table->timestamp('opened_at')->default(now());
            $table->timestamp('closed_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_sessions');
    }
};
