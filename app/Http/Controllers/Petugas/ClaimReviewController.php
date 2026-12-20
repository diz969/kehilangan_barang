<?php
namespace App\Http\Controllers\Petugas;
use App\Http\Controllers\Controller;
use App\Models\Claim;
use App\Models\ItemReport;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
class ClaimReviewController extends Controller {
    public function index(Request $request): View {
        $data=$request->validate(['status'=>['nullable','in:pending,approved,rejected']]);
        $claims=Claim::with('user','itemReport.category')->when($data['status']??null,fn($q,$s)=>$q->where('status',$s))->latest()->paginate(15)->withQueryString();
        return view('pages.petugas.klaim.index',compact('claims'));
    }
    public function approve(Claim $claim): RedirectResponse {
        DB::transaction(function () use ($claim) {
            $report=ItemReport::query()->lockForUpdate()->findOrFail($claim->item_report_id);
            $current=Claim::query()->lockForUpdate()->findOrFail($claim->id);
            abort_unless($current->status==='pending' && $report->status==='open' && $report->report_type==='ditemukan' && $report->verified_at,422);
            $current->update(['status'=>'approved']); $report->update(['status'=>'returned']);
            $report->claims()->where('id','!=',$current->id)->where('status','pending')->update(['status'=>'rejected','officer_note'=>'Barang sudah diklaim pihak lain.']);
        });
        return back()->with('success','Klaim disetujui. Barang ditandai sudah dikembalikan.');
    }
    public function reject(Request $request, Claim $claim): RedirectResponse {
        $data=$request->validate(['officer_note'=>['required','string','min:5','max:1000']]);
        DB::transaction(function () use ($claim,$data) {
            ItemReport::query()->lockForUpdate()->findOrFail($claim->item_report_id);
            $current=Claim::query()->lockForUpdate()->findOrFail($claim->id);
            abort_unless($current->status==='pending',422);
            $current->update(['status'=>'rejected','officer_note'=>$data['officer_note']]);
        });
        return back()->with('success','Klaim ditolak.');
    }
    public function proof(Claim $claim) {
        abort_unless($claim->proof_path && Storage::disk('local')->exists($claim->proof_path),404);
        return Storage::disk('local')->download($claim->proof_path);
    }
}
