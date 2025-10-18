<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            // Polymorphic relationship
            $table->morphs('morphable');

            $table->string('variable')->nullable();
            $table->string('action')->nullable();
            $table->text('from')->nullable();
            $table->text('to')->nullable();

            // Created by (polymorphic)
            $table->nullableMorphs('created_byable');

            // Optional context
            $table->string('module')->nullable();
            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
