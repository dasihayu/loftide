<?php

use App\Enums\OrderStatus;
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
            $table->string('reference_code', 32)->unique();
            $table->string('public_token', 64)->unique();
            $table->string('name', 120);
            $table->string('email', 180)->index();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('whatsapp', 40)->nullable();
            $table->string('package', 40)->index();
            $table->text('goal');
            $table->string('budget_range', 40);
            $table->date('target_date')->nullable();
            $table->timestamp('consent_at');
            $table->string('status', 32)->default(OrderStatus::Baru->value)->index();
            $table->string('source', 40)->default('website');
            $table->string('utm_source', 120)->nullable();
            $table->string('utm_medium', 120)->nullable();
            $table->string('utm_campaign', 120)->nullable();
            $table->text('internal_note')->nullable();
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
