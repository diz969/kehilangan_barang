<x-app-layout>
    <x-slot name="header">
        <div class="lf-eyebrow">DIREKTORI BARANG</div><h1>Buat laporan</h1><p>Isi detail barang dengan benar sebelum dikirim ke petugas.</p>
    </x-slot>

    <div class="lf-form-wrap">
        <div>
            <div class="lf-panel">
                <form x-data="{ reportType: @js(old('report_type', 'hilang')) }" method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="report_type" value="Jenis Laporan" />
                        <select id="report_type" name="report_type" x-model="reportType" class="mt-1 block w-full rounded-md border-gray-300">
                            @foreach ($types as $key => $label)
                                <option value="{{ $key }}" @selected(old('report_type') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('report_type')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="category_id" value="Kategori" />
                            <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300">
                                <option value="">-- Pilih --</option>
                                @foreach ($categories as $key => $label)
                                    <option value="{{ $key }}" @selected((string) old('category_id') === (string) $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="item_name" value="Nama Barang" />
                            <x-text-input id="item_name" name="item_name" class="mt-1 block w-full"
                                :value="old('item_name')" placeholder="Contoh: Dompet kulit hitam" />
                            <x-input-error :messages="$errors->get('item_name')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="color" value="Warna" />
                            <x-text-input id="color" name="color" class="mt-1 block w-full" :value="old('color')" />
                        </div>
                        <div>
                            <x-input-label for="brand" value="Merek" />
                            <x-text-input id="brand" name="brand" class="mt-1 block w-full" :value="old('brand')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="description" value="Ciri-ciri Detail" />
                        <textarea id="description" name="description" rows="4"
                            class="mt-1 block w-full rounded-md border-gray-300"
                            placeholder="Tulis ciri yang cuma diketahui pemiliknya, misal goresan, isi tas, stiker">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="location" value="Lokasi" />
                            <x-text-input id="location" name="location" class="mt-1 block w-full"
                                :value="old('location')" placeholder="Contoh: Kantin Gedung B lantai 1" />
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="event_date" value="Tanggal Kejadian" />
                            <x-text-input id="event_date" name="event_date" type="date" class="mt-1 block w-full"
                                :value="old('event_date')" />
                            <x-input-error :messages="$errors->get('event_date')" class="mt-2" />
                        </div>
                    </div>

                    <div x-show="reportType === 'ditemukan'" x-cloak>
                        <x-input-label for="storage_place" value="Barang Dititipkan Di (khusus laporan menemukan)" />
                        <x-text-input id="storage_place" name="storage_place" ::required="reportType === 'ditemukan'" class="mt-1 block w-full"
                            :value="old('storage_place')" placeholder="Contoh: Pos Satpam Gedung B" />
                        <x-input-error :messages="$errors->get('storage_place')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="contact" value="Kontak yang Bisa Dihubungi" />
                        <x-text-input id="contact" name="contact" class="mt-1 block w-full"
                            :value="old('contact')" placeholder="Nomor WhatsApp atau email" />
                        <x-input-error :messages="$errors->get('contact')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="photos" value="Foto Barang (opsional)" />
                        <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple
                            class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:rounded-md file:border-0
                                   file:bg-gray-800 file:px-4 file:py-2 file:text-sm file:text-white" />
                        <p class="mt-1 text-xs text-gray-500">JPG, PNG, atau WEBP. Maksimal 5 foto, 2 MB per foto.</p>
                        <x-input-error :messages="$errors->get('photos')" class="mt-2" />
                        @foreach($errors->get('photos.*') as $messages)<x-input-error :messages="$messages" class="mt-2" />@endforeach
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('laporan.index') }}" class="px-4 py-2 text-sm text-gray-600">Batal</a>
                        <button type="submit" class="lf-button">Kirim Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
