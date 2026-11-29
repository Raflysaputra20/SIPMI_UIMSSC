@extends('layouts.admin')

@section('title', 'Kelola Mobility & Kemitraan Internasional - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-16">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700">Admin</a>
                <span>/</span>
                <span class="text-emerald-700">Mobility & Kemitraan</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900">Kemitraan Internasional & Program Mobilitas</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola data universitas mitra luar negeri, status MoU, serta program pertukaran dan riset internasional.</p>
        </div>
    </div>

    @include('components.alert')

    <!-- Section 1: Mitra Kerjasama Internasional (Partnerships) -->
    <div class="mb-12">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                    Daftar Universitas Mitra Internasional ({{ $partnerships->count() }})
                </h2>
                <p class="text-xs text-slate-500">Mitra resmi yang tampil pada direktori kemitraan UINSSC.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Add Partner Form (4 cols) -->
            <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sticky top-24">
                <h3 class="text-sm font-bold text-slate-900 mb-1 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Tambah Mitra Internasional
                </h3>
                <p class="text-xs text-slate-500 mb-4">Daftarkan universitas atau institusi mitra luar negeri baru.</p>

                <form method="POST" action="{{ route('admin.mobility.partners.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Universitas / Institusi <span class="text-rose-500">*</span></label>
                        <input type="text" name="partner_name" value="{{ old('partner_name') }}" required placeholder="Contoh: Al-Azhar University, Cairo" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500"/>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Asal Negara <span class="text-rose-500">*</span></label>
                        <input type="text" name="country" value="{{ old('country') }}" required placeholder="Contoh: Mesir, Arab Saudi, Malaysia..." class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500"/>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Status MoU <span class="text-rose-500">*</span></label>
                            <select name="mou_status" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500">
                                <option value="Active">Active</option>
                                <option value="In Review">In Review</option>
                                <option value="Extended">Extended</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Bidang Kerjasama <span class="text-rose-500">*</span></label>
                            <select name="program_type" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500">
                                <option value="Student Exchange">Student Exchange</option>
                                <option value="Joint Research">Joint Research</option>
                                <option value="Visiting Scholar">Visiting Scholar</option>
                                <option value="Seminar & Workshop">Seminar & Workshop</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Website Resmi (Opsional)</label>
                        <input type="url" name="website" value="{{ old('website') }}" placeholder="https://..." class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500"/>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Logo Institusi (Opsional)</label>
                        <input type="file" name="logo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100"/>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Singkat</label>
                        <textarea name="description" rows="2" placeholder="Catatan kolaborasi atau ruang lingkup MoU..." class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500">{{ old('description') }}</textarea>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500"/>
                            <span class="text-xs text-slate-700 font-medium">Aktifkan di Direktori Publik</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl transition shadow-xs">
                        Simpan Data Mitra
                    </button>
                </form>
            </div>

            <!-- Partner List Table (8 cols) -->
            <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-600 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">Mitra & Negara</th>
                                <th class="py-3 px-3">Bidang</th>
                                <th class="py-3 px-3">Status MoU</th>
                                <th class="py-3 px-3">Status</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($partnerships as $partner)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3 px-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $partner->logo_url }}" alt="{{ $partner->partner_name }}" class="w-8 h-8 rounded-lg object-contain bg-slate-50 border border-slate-200 p-0.5 shrink-0"/>
                                            <div>
                                                <div class="font-bold text-slate-900">{{ $partner->partner_name }}</div>
                                                <div class="text-[11px] text-slate-500 flex items-center gap-1">
                                                    <span>{{ $partner->country }}</span>
                                                    @if($partner->website)
                                                        <span>•</span>
                                                        <a href="{{ $partner->website }}" target="_blank" class="text-emerald-700 hover:underline">Web ↗</a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3 text-slate-600 whitespace-nowrap">
                                        {{ $partner->program_type }}
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $partner->mou_status === 'Active' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $partner->mou_status }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        @if($partner->is_active)
                                            <span class="text-emerald-600 font-bold text-[11px]">Aktif</span>
                                        @else
                                            <span class="text-slate-400 font-medium text-[11px]">Non-aktif</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        <form method="POST" action="{{ route('admin.mobility.partners.destroy', $partner->id) }}" onsubmit="return confirm('Hapus mitra {{ $partner->partner_name }}?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 text-[11px] font-semibold text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400 text-xs">Belum ada data mitra internasional yang tersimpan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 2: Program Mobilitas Global (Mobility Programs) -->
    <div class="pt-8 border-t border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                    Program Mobilitas Mahasiswa & Dosen ({{ $programs->count() }})
                </h2>
                <p class="text-xs text-slate-500">Skema program pertukaran, fellowship, dan riset internasional yang dibuka untuk pendaftaran.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Add Program Form (4 cols) -->
            <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6">
                <h3 class="text-sm font-bold text-slate-900 mb-1 flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Buka Program Mobilitas Baru
                </h3>
                <p class="text-xs text-slate-500 mb-4">Daftarkan skema pertukaran mahasiswa atau dosen baru.</p>

                <form method="POST" action="{{ route('admin.mobility.programs.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul Program <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Southeast Asia Student Exchange 2026" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500"/>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                            <select name="category" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500">
                                <option value="Inbound">Inbound</option>
                                <option value="Outbound">Outbound</option>
                                <option value="Fellowship">Fellowship</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Jenjang Target <span class="text-rose-500">*</span></label>
                            <select name="level" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500">
                                <option value="Undergraduate">Undergraduate (S1)</option>
                                <option value="Master">Master (S2)</option>
                                <option value="Doctorate">Doctorate (S3)</option>
                                <option value="Faculty / Staff">Faculty / Staff</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Durasi <span class="text-rose-500">*</span></label>
                            <input type="text" name="duration" value="{{ old('duration', '1 Semester') }}" required placeholder="Contoh: 1 Semester / 2 Minggu" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500"/>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kuota Peserta <span class="text-rose-500">*</span></label>
                            <input type="number" name="target_quota" value="{{ old('target_quota', 15) }}" min="1" required class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 font-mono"/>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Batas Waktu Pendaftaran (Deadline)</label>
                        <input type="date" name="deadline" value="{{ old('deadline') }}" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500"/>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Persyaratan Dokumen</label>
                        <textarea name="requirements" rows="2" placeholder="Passport validitas 6 bln, IPK min 3.25, TOEFL/IELTS..." class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500">{{ old('requirements') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Fasilitas / Manfaat</label>
                        <textarea name="benefits" rows="2" placeholder="Bebas biaya kuliah, akomodasi asrama, sertifikat resmi..." class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500">{{ old('benefits') }}</textarea>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_open" value="1" checked class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500"/>
                            <span class="text-xs text-slate-700 font-medium">Buka Pendaftaran (Status Open)</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs rounded-xl transition shadow-xs">
                        Terbitkan Program Mobilitas
                    </button>
                </form>
            </div>

            <!-- Program List Table (8 cols) -->
            <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-600 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">Nama Program</th>
                                <th class="py-3 px-3">Kategori</th>
                                <th class="py-3 px-3">Jenjang / Durasi</th>
                                <th class="py-3 px-3">Kuota</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($programs as $prog)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3 px-4 font-bold text-slate-900">
                                        {{ $prog->title }}
                                        @if($prog->deadline)
                                            <div class="text-[10px] text-slate-400 font-normal mt-0.5">Deadline: {{ $prog->deadline->format('d M Y') }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-blue-100 text-blue-800">
                                            {{ $prog->category }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-slate-600 whitespace-nowrap">
                                        {{ $prog->level }} • {{ $prog->duration }}
                                    </td>
                                    <td class="py-3 px-3 font-mono font-bold text-slate-700 whitespace-nowrap">
                                        {{ $prog->target_quota }} Kursi
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        <form method="POST" action="{{ route('admin.mobility.programs.destroy', $prog->id) }}" onsubmit="return confirm('Hapus program {{ $prog->title }}?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 text-[11px] font-semibold text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400 text-xs">Belum ada program mobilitas aktif yang terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
