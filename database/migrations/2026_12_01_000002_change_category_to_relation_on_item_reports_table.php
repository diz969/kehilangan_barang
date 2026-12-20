<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
return new class extends Migration {
    public function up(): void {
        Schema::table('item_reports', fn (Blueprint $table) => $table->foreignId('category_id')->nullable()->constrained('categories'));
        $names = config('items.categories');
        DB::table('item_reports')->orderBy('id')->chunkById(100, function ($rows) use ($names) {
            foreach ($rows as $row) {
                $name = $names[$row->category] ?? $row->category;
                $slug = Str::slug($name) ?: 'lainnya';
                $category = DB::table('categories')->where('slug', $slug)->first();
                $id = $category?->id ?? DB::table('categories')->insertGetId(['slug'=>$slug,'name'=>$name ?: 'Lainnya','created_at'=>now(),'updated_at'=>now()]);
                DB::table('item_reports')->where('id',$row->id)->update(['category_id'=>$id]);
            }
        });
        Schema::table('item_reports', fn (Blueprint $table) => $table->dropForeign(['category_id']));
        Schema::table('item_reports', fn (Blueprint $table) => $table->unsignedBigInteger('category_id')->nullable(false)->change());
        Schema::table('item_reports', fn (Blueprint $table) => $table->foreign('category_id')->references('id')->on('categories'));
        Schema::table('item_reports', fn (Blueprint $table) => $table->dropColumn('category'));
    }
    public function down(): void {
        Schema::table('item_reports', fn (Blueprint $table) => $table->string('category')->nullable());
        DB::table('item_reports')->orderBy('id')->chunkById(100, function ($rows) {
            foreach ($rows as $row) {
                $slug = DB::table('categories')->where('id',$row->category_id)->value('slug');
                DB::table('item_reports')->where('id',$row->id)->update(['category'=>$slug ?? 'lainnya']);
            }
        });
        Schema::table('item_reports', fn (Blueprint $table) => $table->dropConstrainedForeignId('category_id'));
    }
};
