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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();

            // Brand & Media
            $table->string('site_name', 80)->default('Loftide');
            $table->string('site_subtitle', 80)->default('Software & Creative');
            $table->string('tagline', 120)->default('Software & Creative Studio');
            $table->string('services_line', 180)->default('Websites • UI/UX • Apps • Visual Design');
            $table->string('logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->string('og_image_path')->nullable();

            // SEO & Metadata
            $table->string('meta_title', 160)->default('Loftide — Software & Creative Studio');
            $table->string('meta_description', 320)->nullable();
            $table->string('meta_keywords', 255)->nullable();

            // Landing Page Copy
            $table->string('hero_headline', 180)->default('Turning ideas into digital experiences.');
            $table->text('hero_description')->nullable();
            $table->string('hero_primary_cta_label', 60)->default('Start a Project');
            $table->string('hero_secondary_cta_label', 60)->default('Explore Selected Work');
            $table->string('capabilities_heading', 160)->default('Engineering rigor meets creative craft.');
            $table->text('capabilities_description')->nullable();
            $table->json('capabilities')->nullable();
            $table->string('contact_heading', 160)->default('Tell us what you are building next.');
            $table->text('contact_description')->nullable();
            $table->string('footer_description', 300)->nullable();

            // Location, Contact & WhatsApp
            $table->string('contact_email', 180)->default('hello@loftide.com');
            $table->string('location', 120)->default('Semarang, Indonesia');
            $table->string('location_detail', 180)->nullable();
            $table->string('whatsapp_number', 40)->nullable();
            $table->string('whatsapp_message', 255)->nullable();
            $table->boolean('whatsapp_enabled')->default(true);

            // Social Media Links
            $table->string('instagram_url', 255)->nullable();
            $table->string('dribbble_url', 255)->nullable();
            $table->string('behance_url', 255)->nullable();
            $table->string('linkedin_url', 255)->nullable();
            $table->string('github_url', 255)->nullable();
            $table->string('x_url', 255)->nullable();
            $table->string('youtube_url', 255)->nullable();
            $table->string('tiktok_url', 255)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
