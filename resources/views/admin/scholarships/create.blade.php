@extends('layouts.admin')

@section('title', 'Tambah Skema Beasiswa Baru - Admin')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-12">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.scholarships.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-purple-700 hover:underline mb-2">
            &larr; Kembali ke Kelola Beasiswa
        </a>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Tambah Skema Beasiswa Internasional Baru</h1>
        <p class="text-xs text-slate-500 mt-1">Daftarkan program pendanaan baru untuk calon mahasiswa asing di UIN Siber Syekh Nurjati Cirebon.</p>
    </div>

    @include('components.alert')

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.scholarships.store') }}" class="space-y-6">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Skema Beasiswa <span class="text-rose-500">*</span>
                </label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: UINSSC Global Excellence Scholarship"
                    required
                    class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                />
                @error('name')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Tipe Cakupan <span class="text-rose-500">*</span>
                    </label>
                    <select name="coverage_type" required class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 bg-white">
                        <option value="Full" {{ old('coverage_type') === 'Full' ? 'selected' : '' }}>Full Coverage (Beasiswa Penuh)</option>
                        <option value="Partial" {{ old('coverage_type') === 'Partial' ? 'selected' : '' }}>Partial Coverage (Beasiswa Sebagian)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kuota Mahasiswa <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="number"
                        name="quota"
                        value="{{ old('quota', 10) }}"
                        min="0"
                        required
                        class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                    />
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Rincian Fasilitas & Cakupan Benefit <span class="text-rose-500">*</span>
                </label>
                <textarea
                    name="coverage_details"
                    rows="3"
                    required
                    placeholder="Rincian bebas biaya pendaftaran, biaya kuliah (tuition fee), asrama, kursus bahasa..."
                    class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                >{{ old('coverage_details', 'Free enrollment, training of Bahasa Indonesia, tuition fee, examination fee and dormitory.') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Sasaran Pendaftar & Kriteria (Eligibility)
                </label>
                <textarea
                    name="eligibility"
                    rows="3"
                    placeholder="Contoh: Mahasiswa internasional lulusan SLTA/sederajat dengan prestasi akademik unggul..."
                    class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                >{{ old('eligibility', 'Foreign students with high academic achievement and active English or Arabic proficiency.') }}</textarea>
            </div>

            <div x-data="{
                items: {{ json_encode(old('additional_requirements', ['Financial Guarantee Statement', 'Embassy or Academic Recommendation Letter'])) }},
                addItem(val = '') {
                    this.items.push(val);
                },
                removeItem(idx) {
                    this.items.splice(idx, 1);
                }
            }">
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Dokumen Tambahan Khusus Beasiswa (Repeater Checklist)
                    </label>
                    <button type="button" @click="addItem()" class="inline-flex items-center gap-1 text-xs font-bold text-purple-700 hover:text-purple-900 bg-purple-50 hover:bg-purple-100 px-2.5 py-1 rounded-lg border border-purple-200 transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah Dokumen</span>
                    </button>
                </div>

                <div class="space-y-2 mb-2">
                    <template x-for="(item, idx) in items" :key="idx">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-slate-400 w-6 text-center" x-text="idx + 1"></span>
                            <input
                                type="text"
                                name="additional_requirements[]"
                                x-model="items[idx]"
                                placeholder="Nama berkas persyaratan, misal: Financial Statement / Bank Account Guarantee"
                                class="flex-1 px-3.5 py-2 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                                required
                            />
                            <button
                                type="button"
                                @click="removeItem(idx)"
                                class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition"
                                title="Hapus dokumen ini"
                            >
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </template>
                </div>
                
                <div class="flex flex-wrap items-center gap-2 mt-2 pt-2 border-t border-slate-100">
                    <span class="text-[11px] text-slate-400">Rekomendasi Cepat:</span>
                    <button type="button" @click="if(!items.includes('Financial Guarantee Statement')) addItem('Financial Guarantee Statement')" class="text-[11px] font-semibold text-slate-600 bg-slate-100 hover:bg-purple-100 hover:text-purple-700 px-2 py-0.5 rounded-md transition">+ Financial Guarantee</button>
                    <button type="button" @click="if(!items.includes('Embassy Recommendation Letter')) addItem('Embassy Recommendation Letter')" class="text-[11px] font-semibold text-slate-600 bg-slate-100 hover:bg-purple-100 hover:text-purple-700 px-2 py-0.5 rounded-md transition">+ Embassy Recommendation</button>
                    <button type="button" @click="if(!items.includes('Academic Reference Letter')) addItem('Academic Reference Letter')" class="text-[11px] font-semibold text-slate-600 bg-slate-100 hover:bg-purple-100 hover:text-purple-700 px-2 py-0.5 rounded-md transition">+ Academic Reference</button>
                </div>
                <span class="text-[11px] text-slate-400 block mt-1.5">Setiap dokumen yang dimasukkan di atas otomatis akan menjadi slot unggah wajib (PDF, maks 2MB) pada akun mahasiswa yang memilih skema ini.</span>
            </div>

            <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        checked
                        class="w-4 h-4 text-purple-600 rounded border-slate-300 focus:ring-purple-500"
                    />
                    <span class="text-xs text-slate-800 font-bold">Publikasikan dan Buka Status Pendaftaran Beasiswa</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('admin.scholarships.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800">
                    Batal
                </a>
                <button
                    type="submit"
                    class="px-6 py-2.5 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-xl transition shadow-xs flex items-center gap-2"
                >
                    <span>Simpan & Terbitkan Beasiswa</span>
                    <span>&rarr;</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

