<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */public function up(): void
{
    Schema::create('item_reports', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('report_type');
        $table->string('category');
        $table->string('item_name');
        $table->text('description');
        $table->string('color', 50)->nullable();
        $table->string('brand', 100)->nullable();
        $table->string('location');
        $table->date('event_date');
        $table->string('storage_place')->nullable();
        $table->string('contact');
        $table->string('photo_path')->nullable();
        $table->string('status')->default('open');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_reports');
    }
};
