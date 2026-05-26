<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dashboards', function (Blueprint $table) {
            if (! Schema::hasColumn('dashboards', 'nome')) {
                $table->string('nome')->default('');
            }

            if (! Schema::hasColumn('dashboards', 'link')) {
                $table->string('link')->default('');
            }

            if (! Schema::hasColumn('dashboards', 'tempo')) {
                $table->integer('tempo')->default(30);
            }

            if (! Schema::hasColumn('dashboards', 'ativo')) {
                $table->boolean('ativo')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('dashboards', function (Blueprint $table) {
            if (Schema::hasColumn('dashboards', 'ativo')) {
                $table->dropColumn('ativo');
            }

            if (Schema::hasColumn('dashboards', 'tempo')) {
                $table->dropColumn('tempo');
            }

            if (Schema::hasColumn('dashboards', 'link')) {
                $table->dropColumn('link');
            }

            if (Schema::hasColumn('dashboards', 'nome')) {
                $table->dropColumn('nome');
            }
        });
    }
};
