<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sa_masters', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_parent')->default(0);
            $table->string('name')->nullable();
            $table->string('slug')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('sa_masters', 'id');
            $table->string('board_name')->nullable();
            $table->string('board_code')->nullable();
            $table->boolean('active')->default(1);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sa_masters');
    }
};
