<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_towings', function (Blueprint $table) {
            $table->string('car_color')->nullable()->after('car_condition');
            $table->string('nopol')->nullable()->after('car_color');
            $table->string('chassis_number')->nullable()->after('nopol');
            $table->string('receiver_name')->nullable()->after('chassis_number');
            $table->text('notes')->nullable()->after('payment_requirement');
        });

        Schema::table('order_ambulances', function (Blueprint $table) {
            $table->string('patient_name')->nullable()->after('order_id');
        });
    }

    public function down(): void
    {
        Schema::table('order_towings', function (Blueprint $table) {
            $table->dropColumn([
                'car_color',
                'nopol',
                'chassis_number',
                'receiver_name',
                'notes',
            ]);
        });

        Schema::table('order_ambulances', function (Blueprint $table) {
            $table->dropColumn('patient_name');
        });
    }
};
