<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDetailsToServicesTable extends Migration
{
    public function up()
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('feature_icon')->nullable()->after('description'); // for icons like 'icofont-pen-alt-2'
            $table->string('service_type')->nullable()->after('feature_icon'); // e.g., 'Personalized Assistance'
            $table->text('summary')->nullable()->after('service_type'); // short description
        });
    }

    public function down()
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['feature_icon', 'service_type', 'summary']);
        });
    }
}
