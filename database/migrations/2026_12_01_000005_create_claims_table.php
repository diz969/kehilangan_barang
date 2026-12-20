<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('claims', function (Blueprint $table) {
        $table->id(); $table->foreignId('item_report_id')->constrained()->cascadeOnDelete(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->text('proof_description'); $table->string('proof_path')->nullable(); $table->string('status')->default('pending'); $table->text('officer_note')->nullable(); $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('claims'); }
};
