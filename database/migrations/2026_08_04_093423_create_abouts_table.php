<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('abouts', function (Blueprint $table) {
            $table->id();
            $table->text('heading');
            $table->text('mission');
            $table->text('vision');
            $table->string('feature_title');
            $table->text('features')->nullable();
            $table->string('feature_image');
            $table->string('side_heading');
            $table->string('side_image');
            $table->timestamps();
        });

        DB::table('abouts')->insert([
            'heading' => 'We are a trusted Accounting, Tax, Audit, and Business Consulting firm committed to delivering accuracy, transparency, and strategic insight. With a focus on client success, we help businesses of all sizes maintain financial health, ensure compliance, and drive growth through data-backed decision-making.',
            'mission' => 'Our mission is to provide accurate, transparent, and strategic financial solutions that drive lasting business success.',
            'vision' => 'To be the most trusted partner for transformative financial solutions, driving sustainable success for businesses worldwide.',
            'feature_title' => 'Trust Builders',
            'features' => "Certified Accountants & Tax Advisors\nTech-Driven Financial Reporting\nTransparent & Scalable Pricing\n20+ Years Of Industry Experience",
            'feature_image' => 'about/about-img-2.jpg',
            'side_heading' => 'A growing team of 50+ professionals, including CPAs, tax specialists, and audit experts.',
            'side_image' => 'about/about-img-4.png',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abouts');
    }
};
