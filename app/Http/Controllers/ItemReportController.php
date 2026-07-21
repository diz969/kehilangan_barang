<?php

namespace App\Http\Controllers;

use App\Models\ItemReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ItemReportController extends Controller
{
    public function index(Request $request): View
    {
        $reports = ItemReport::with('user')
            ->when($request->type, fn ($query, $type) => $query->where('report_type', $type))
            ->when($request->q, fn ($query, $q) => $query->where('item_name', 'like', "%{$q}%"))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('pages.laporan.index', compact('reports'));
    }

    public function create(): View
    {
        return view('pages.laporan.create', [
            'categories' => config('items.categories'),
            'types' => config('items.types'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'report_type' => ['required', 'in:hilang,ditemukan'],
            'category' => ['required', 'in:' . implode(',', array_keys(config('items.categories')))],
            'item_name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'min:15', 'max:1000'],
            'color' => ['nullable', 'string', 'max:50'],
            'brand' => ['nullable', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:150'],
            'event_date' => ['required', 'date', 'before_or_equal:today'],
            'storage_place' => ['nullable', 'required_if:report_type,ditemukan', 'string', 'max:150'],
            'contact' => ['required', 'string', 'max:100'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('items', 'public');
        }

        $request->user()->itemReports()->create($data);

        return to_route('laporan.index')->with('success', 'Laporan berhasil dikirim.');
    }

    public function show(ItemReport $laporan): View
    {
        return view('pages.laporan.show', ['report' => $laporan->load('user')]);
    }

    public function destroy(ItemReport $laporan): RedirectResponse
    {
        abort_unless($laporan->user_id === request()->user()->id, 403);

        if ($laporan->photo_path) {
            Storage::disk('public')->delete($laporan->photo_path);
        }

        $laporan->delete();

        return to_route('laporan.index')->with('success', 'Laporan dihapus.');
    }
}
