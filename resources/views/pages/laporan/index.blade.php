<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Barang Hilang dan Temuan</h2>
            <a href="{{ route('laporan.create') }}" class="rounded-md bg-gray-800 px-4 py-2 text-sm text-white">
                Buat Laporan
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-100 p-4 text-green-800">{{ session('success') }}</div>
            @endif

            <form method="GET" class="mb-6 flex flex-wrap gap-3">
                <input name="q" value="{{ request('q') }}" placeholder="Cari nama barang"
                    class="rounded-md border-gray-300 text-sm" />
                <select name="type" class="rounded-md border-gray-300 text-sm">
                    <option value="">Semua Jenis</option>
                    <option value="hilang" @selected(request('type') === 'hilang')>Kehilangan</option>
                    <option value="ditemukan" @selected(request('type') === 'ditemukan')>Menemukan</option>
                </select>
                <button class="rounded-md bg-gray-800 px-4 text-sm text-white">Cari</button>
            </form>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($reports as $report)
                    <a href="{{ route('laporan.show', $report) }}"
                       class="overflow-hidden rounded-lg bg-white shadow-sm transition hover:shadow-md">
                        <img src="{{ $report->photoUrl() }}" alt="Foto {{ $report->item_name }}"
                             class="h-44 w-full bg-gray-100 object-cover" loading="lazy" />
                        <div class="p-4">
                            <span @class([
                                'rounded-full px-2 py-1 text-xs',
                                'bg-red-100 text-red-800' => $report->report_type === 'hilang',
                                'bg-green-100 text-green-800' => $report->report_type === 'ditemukan',
                            ])>{{ config('items.types')[$report->report_type] }}</span>

                            <h3 class="mt-2 font-semibold text-gray-900">{{ $report->item_name }}</h3>
                            <p class="text-sm text-gray-600">{{ $report->location }}</p>
                            <p class="mt-1 text-xs text-gray-500">
                                {{ $report->event_date->format('d/m/Y') }} &middot;
                                {{ config('items.categories')[$report->category] }}
                            </p>
                        </div>
                    </a>
                @empty
                    <p class="col-span-full py-10 text-center text-gray-500">Belum ada laporan.</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $reports->links() }}</div>
        </div>
    </div>
</x-app-layout>
