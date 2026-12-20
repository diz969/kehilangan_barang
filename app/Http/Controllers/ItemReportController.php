<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\ItemReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
class ItemReportController extends Controller {
    public function index(Request $request): View {
        $filters = $request->validate(['type'=>['nullable','in:hilang,ditemukan'],'q'=>['nullable','string','max:120']]);
        $reports = ItemReport::with('user','category','photos')->where(function ($q) use ($request) {
            $q->whereNotNull('verified_at');
            if ($request->user()) $q->orWhere('user_id',$request->user()->id);
        })->when($filters['type'] ?? null, fn ($q,$type)=>$q->where('report_type',$type))
          ->when($filters['q'] ?? null, fn ($q,$term)=>$q->where('item_name','like',"%{$term}%"))->latest()->paginate(12)->withQueryString();
        return view('pages.laporan.index',compact('reports'));
    }
    public function create(): View {
        return view('pages.laporan.create',['categories'=>Category::where('is_active',true)->orderBy('name')->pluck('name','id'),'types'=>config('items.types')]);
    }
    public function store(Request $request): RedirectResponse {
        $data = $request->validate([
            'report_type'=>['required','in:hilang,ditemukan'], 'category_id'=>['required',Rule::exists('categories','id')->where('is_active',true)],
            'item_name'=>['required','string','max:120'],'description'=>['required','string','min:15','max:1000'],
            'color'=>['nullable','string','max:50'],'brand'=>['nullable','string','max:100'], 'location'=>['required','string','max:150'],
            'event_date'=>['required','date','before_or_equal:today'], 'storage_place'=>['nullable','required_if:report_type,ditemukan','string','max:150'],
            'contact'=>['required','string','max:100'],'photos'=>['nullable','array','max:5'],'photos.*'=>['image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);
        unset($data['photos']);
        if ($data['report_type']==='hilang') $data['storage_place']=null;
        $paths=[];
        try {
            DB::transaction(function () use ($request,$data,&$paths) {
                $report=$request->user()->itemReports()->create($data);
                foreach ($request->file('photos',[]) as $photo) {
                    $path=$photo->store('items','public');
                    if (!$path) throw new \RuntimeException('Gagal menyimpan foto.');
                    $paths[]=$path; $report->photos()->create(['path'=>$path]);
                }
            });
        } catch (\Throwable $e) { Storage::disk('public')->delete($paths); throw $e; }
        return to_route('laporan.index')->with('success','Laporan dikirim. Menunggu verifikasi petugas.');
    }
    public function show(Request $request, ItemReport $laporan): View {
        abort_unless($laporan->verified_at || $request->user()?->id === $laporan->user_id || $request->user()?->isPetugas(),404);
        $laporan->load('user','category','photos');
        $myClaims=$request->user() ? $laporan->claims()->where('user_id',$request->user()->id)->latest()->get() : collect();
        return view('pages.laporan.show',['report'=>$laporan,'myClaims'=>$myClaims]);
    }
    public function destroy(Request $request, ItemReport $laporan): RedirectResponse {
        abort_unless($laporan->user_id === $request->user()->id,403);
        [$photos,$proofs] = DB::transaction(function () use ($laporan) {
            $report=ItemReport::query()->lockForUpdate()->findOrFail($laporan->id);
            $photos=$report->photos()->pluck('path')->push($report->photo_path)->filter()->unique()->values()->all();
            $proofs=$report->claims()->whereNotNull('proof_path')->pluck('proof_path')->all();
            $report->delete(); return [$photos,$proofs];
        });
        Storage::disk('public')->delete($photos); Storage::disk('local')->delete($proofs);
        return to_route('laporan.index')->with('success','Laporan dihapus.');
    }
}
