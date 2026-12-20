<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('item_reports',fn (Blueprint $table)=>$table->timestamp('verified_at')->nullable());
        // Existing Level 1 reports were already public.
        DB::table('item_reports')->update(['verified_at'=>now()]);
    }
    public function down(): void { Schema::table('item_reports',fn (Blueprint $table)=>$table->dropColumn('verified_at')); }
};
