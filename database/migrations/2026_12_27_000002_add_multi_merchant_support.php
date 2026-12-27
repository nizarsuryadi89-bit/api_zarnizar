<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('merchant')->after('password');
        });

        Schema::create('merchants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('phone', 64)->nullable();
            $table->string('address', 500)->nullable();
            $table->string('api_key', 80)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('is_active');
        });

        Schema::table('public_reports', function (Blueprint $table) {
            $table->foreignId('merchant_id')
                ->nullable()
                ->after('id')
                ->constrained('merchants')
                ->nullOnDelete();
            $table->index(['merchant_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('public_reports', function (Blueprint $table) {
            $table->dropIndex(['merchant_id', 'created_at']);
            $table->dropConstrainedForeignId('merchant_id');
        });

        Schema::dropIfExists('merchants');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
