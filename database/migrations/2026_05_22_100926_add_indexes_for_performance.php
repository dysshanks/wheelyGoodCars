<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->index(['sold_at', 'created_at'], 'cars_sold_created_idx');
            $table->index(['make', 'model'], 'cars_make_model_idx');
            $table->index('price', 'cars_price_idx');
            $table->index('created_at', 'cars_created_at_idx');
            $table->index('views', 'cars_views_idx');
            $table->index('license_plate', 'cars_license_plate_idx');
            $table->index('production_year', 'cars_production_year_idx');
        });

        Schema::table('car_tag', function (Blueprint $table) {
            $table->index('car_id', 'car_tag_car_id_idx');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('is_admin', 'users_is_admin_idx');
            $table->index('phone_number', 'users_phone_number_idx');
        });
    }

    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropIndex('cars_sold_created_idx');
            $table->dropIndex('cars_make_model_idx');
            $table->dropIndex('cars_price_idx');
            $table->dropIndex('cars_created_at_idx');
            $table->dropIndex('cars_views_idx');
            $table->dropIndex('cars_license_plate_idx');
            $table->dropIndex('cars_production_year_idx');
        });

        Schema::table('car_tag', function (Blueprint $table) {
            $table->dropIndex('car_tag_car_id_idx');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_is_admin_idx');
            $table->dropIndex('users_phone_number_idx');
        });
    }
};
