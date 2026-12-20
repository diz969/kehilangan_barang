<?php
namespace App\Http\Controllers\Petugas;
use App\Http\Controllers\Controller;
use App\Models\ItemReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class ReportReviewController extends Controller {
    public function index(): View {
        $reports=ItemReport::with('user','category','photos')->whereNull('verified_at')->latest()->paginate(15);
        return view('pages.petugas.laporan.index',compact('reports'));
    }
    public function verify(ItemReport $report): RedirectResponse {
        abort_unless($report->verified_at === null,422);
        $report->update(['verified_at'=>now()]);
        return back()->with('success','Laporan terverifikasi dan tampil publik.');
    }
}
