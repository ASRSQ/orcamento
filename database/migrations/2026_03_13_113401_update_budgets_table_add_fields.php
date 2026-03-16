<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {

        Schema::table('budgets', function (Blueprint $table) {

            $table->decimal('materials_cost',10,2)->default(0)->after('labor_cost');

            $table->date('budget_date')->nullable()->after('status');

            $table->date('delivery_date')->nullable()->after('budget_date');

        });

    }

    public function down()
    {

        Schema::table('budgets', function (Blueprint $table) {

            $table->dropColumn('materials_cost');

            $table->dropColumn('budget_date');

            $table->dropColumn('delivery_date');

        });

    }
};