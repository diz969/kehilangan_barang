<?php
namespace App\Http\Controllers;
use App\Models\ItemReport;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
class ClaimController extends Controller {
    public function store(Request $request, ItemReport $report): RedirectResponse {
        abort_if($report->user_id === $request->user()->id,403);
        $data=$request->validate(['proof_description'=>['required','string','min:20','max:1000'],'proof'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048']]);
        unset($data['proof']); $path=null;
        try {
            DB::transaction(function () use ($request,$report,$data,&$path) {
                $locked=ItemReport::query()->lockForUpdate()->findOrFail($report->id);
                abort_unless($locked->verified_at && $locked->report_type==='ditemukan' && $locked->status==='open',422);
                abort_if($locked->claims()->where('user_id',$request->user()->id)->where('status','pending')->exists(),422,'Klaim masih menunggu.');
                if ($request->hasFile('proof')) {
                    $path=$request->file('proof')->store('proofs','local');
                    if (!$path) throw new \RuntimeException('Gagal menyimpan bukti.');
                    $data['proof_path']=$path;
                }
                $locked->claims()->create($data+['user_id'=>$request->user()->id]);
            });
        } catch (\Throwable $e) { if ($path) Storage::disk('local')->delete($path); throw $e; }
        return back()->with('success','Klaim dikirim. Tunggu verifikasi petugas.');
    }
}
