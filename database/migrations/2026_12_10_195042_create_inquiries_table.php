<?php

use App\Enums\InquiryStatus;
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
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 180)->index();
            $table->string('company', 120)->nullable();
            $table->string('subject', 180);
            $table->text('message');
            $table->string('status', 32)->default(InquiryStatus::Unread->value)->index();
            $table->foreignId('replied_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reply_subject', 180)->nullable();
            $table->longText('reply_body')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
