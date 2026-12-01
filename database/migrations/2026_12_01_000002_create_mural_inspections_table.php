<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mural_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('mural_code');
            $table->string('mural_name');
            $table->string('site_type');
            $table->date('inspection_date');
            $table->string('condition');
            $table->unsignedInteger('affected_area_percent');
            $table->text('inspection_notes');
            $table->string('follow_up_priority');
            $table->timestamps();
            $table->unique(['mural_code', 'inspection_date'], 'mural_inspections_code_date_unique');
            $table->index(['site_type', 'follow_up_priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mural_inspections');
    }
};
