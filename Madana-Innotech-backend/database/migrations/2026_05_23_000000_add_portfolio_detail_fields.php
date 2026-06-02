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
        Schema::table('portofolio', function (Blueprint $table) {
            // Metrics
            $table->string('conversion_improvement')->nullable()->comment('e.g., +31%');
            $table->string('checkout_time_reduction')->nullable()->comment('e.g., -42%');
            $table->string('project_duration_metric')->nullable()->comment('e.g., 3 mo');

            // Project Info
            $table->string('client_name')->nullable();
            $table->string('year')->nullable();
            $table->string('scope')->nullable();
            $table->string('industry')->nullable();
            $table->string('duration')->nullable();

            // Overview & Deliverables
            $table->longText('overview')->nullable();
            $table->json('deliverables')->nullable()->comment('JSON array of {number, title, description}');
            
            // Image/Hero
            $table->string('hero_image')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('portofolio', function (Blueprint $table) {
            $table->dropColumn([
                'conversion_improvement',
                'checkout_time_reduction',
                'project_duration_metric',
                'client_name',
                'year',
                'scope',
                'industry',
                'duration',
                'overview',
                'deliverables',
                'hero_image',
            ]);
        });
    }
};
