<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('public_reports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('store_name')->nullable();
            $table->string('store_address')->nullable();
            $table->string('store_phone', 64)->nullable();
            $table->string('timezone', 64)->nullable();
            $table->string('sync_type', 20)->default('manual');
            $table->timestamp('snapshot_at')->nullable();
            $table->decimal('today_revenue', 16, 2)->default(0);
            $table->unsignedInteger('today_count')->default(0);
            $table->decimal('month_revenue', 16, 2)->default(0);
            $table->decimal('month_profit', 16, 2)->default(0);
            $table->decimal('month_purchase', 16, 2)->default(0);
            $table->json('payload');
            $table->timestamps();

            $table->index('created_at');
            $table->index(['store_name', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('public_reports');
    }
};
