<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flows', function (Blueprint $table) {
            $table->id();
            $table->string('source');
            $table->string('destination');
            $table->decimal('quantity', 14, 2);
            $table->string('type', 32);
            $table->date('date');
            $table->foreignId('zone_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->index(['date', 'type']);
            $table->index(['source', 'destination']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flows');
    }
};
