<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('flows', 'material')) {
            return;
        }

        Schema::table('flows', function (Blueprint $table) {
            $table->string('material', 64)->nullable();
        });

        Schema::table('flows', function (Blueprint $table) {
            $table->index('material');
        });
    }

    public function down(): void
    {
        // Intentionally left blank: `material` may have been created by an earlier migration in this app.
    }
};
