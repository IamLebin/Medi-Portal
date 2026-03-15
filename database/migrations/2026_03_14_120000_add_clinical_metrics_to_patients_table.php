<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddClinicalMetricsToPatientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->string('blood_type', 8)->nullable()->after('allergies');
            $table->decimal('height_cm', 5, 2)->nullable()->after('blood_type');
            $table->decimal('weight_kg', 5, 2)->nullable()->after('height_cm');
            $table->decimal('bmi', 5, 2)->nullable()->after('weight_kg');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['blood_type', 'height_cm', 'weight_kg', 'bmi']);
        });
    }
}
