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
            $table->string('site_name')->nullable();
            $table->string('site_title')->nullable();
            $table->string('logo_text')->nullable();
            $table->string('footer_text')->nullable();
            $table->string('tagline')->nullable();
            $table->string('footer_copy')->nullable();
            $table->boolean('show_hero')->default(true);
            $table->boolean('show_about')->default(true);
            $table->boolean('show_services')->default(true);
            $table->boolean('show_portfolio')->default(true);
            $table->boolean('show_contact')->default(true);
            $table->string('admin_name')->nullable();
            $table->string('admin_email')->nullable();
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
