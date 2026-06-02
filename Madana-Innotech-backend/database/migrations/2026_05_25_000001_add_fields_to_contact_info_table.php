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
        Schema::table('contact_info', function (Blueprint $table) {
            $table->string('city')->nullable()->after('address');
            $table->string('office_hours')->nullable()->after('city');
            $table->string('linkedin')->nullable()->after('office_hours');
            $table->string('instagram')->nullable()->after('linkedin');
            $table->string('twitter')->nullable()->after('instagram');
            $table->string('facebook')->nullable()->after('twitter');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_info', function (Blueprint $table) {
            $table->dropColumn(['city', 'office_hours', 'linkedin', 'instagram', 'twitter', 'facebook']);
        });
    }
};
