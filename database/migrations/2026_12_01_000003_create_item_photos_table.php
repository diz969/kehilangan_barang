<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void {
        Schema::create('item_photos', function (Blueprint $table) {
            $table->id(); $table->foreignId('item_report_id')->constrained()->cascadeOnDelete(); $table->string('path'); $table->timestamps();
        });
        DB::table('item_reports')->whereNotNull('photo_path')->orderBy('id')->chunkById(100, function ($rows) {
            foreach ($rows as $row) if ($row->photo_path !== '') DB::table('item_photos')->insert(['item_report_id'=>$row->id,'path'=>$row->photo_path,'created_at'=>now(),'updated_at'=>now()]);
        });
    }
    public function down(): void { Schema::dropIfExists('item_photos'); }
};
