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
        Schema::table('tours', function (Blueprint $table) {
            $table->string('category')->default('Tour')->after('slug');
            $table->string('pricing_type')->default('per_person')->after('price');
            $table->unsignedSmallInteger('minimum_guests')->default(1)->after('pricing_type');
            $table->unsignedSmallInteger('maximum_guests')->default(20)->after('minimum_guests');
            $table->unsignedSmallInteger('daily_capacity')->default(20)->after('maximum_guests');
            $table->time('default_start_time')->nullable()->after('duration');
            $table->string('meeting_point')->nullable()->after('default_start_time');
            $table->json('exclusions')->nullable()->after('features');
            $table->boolean('is_active')->default(true)->after('is_featured')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->dropColumn([
                'category', 'pricing_type', 'minimum_guests', 'maximum_guests',
                'daily_capacity', 'default_start_time', 'meeting_point',
                'exclusions', 'is_active',
            ]);
        });
    }
};
