@extends('layouts.student')

@section('title', 'Apply for ' . $scholarship->name . ' - Student Portal')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 font-sans">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-2">
            <a href="{{ route('student.dashboard') }}" class="hover:text-emerald-700 transition">Dashboard</a>
            <span class="text-slate-300">/</span>
            <a href="{{ route('student.scholarships.index') }}" class="hover:text-emerald-700 transition">Scholarships</a>
            <span class="text-slate-300">/</span>
            <span class="text-emerald-700 font-bold">Apply</span>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                        {{ $scholarship->name }}
                    </h1>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-black uppercase tracking-wider {{ $scholarship->coverage_type === 'Full' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-blue-100 text-blue-800 border border-blue-200' }}">
                        {{ $scholarship->coverage_type === 'Full' ? 'FULL COVERAGE' : 'PARTIAL GRANT' }}
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Upload your specific supporting documents to complete your institutional scholarship application.
                </p>
            </div>

            <a
                href="{{ route('student.scholarships.index') }}"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 shadow-2xs transition self-start sm:self-auto"
            >
                <span>&larr; Back to Schemes</span>
            </a>
        </div>
    </div>

    @include('components.alert')

    <!-- Scheme Summary Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs p-6 sm:p-8 mb-8 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/80">
                <span class="text-[10px] font-bold text-emerald-800 uppercase tracking-wider block">Awarded Benefits</span>
                <p class="text-xs text-emerald-950 font-medium mt-1 leading-relaxed">
                    {{ $scholarship->coverage_details }}
                </p>
            </div>
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Selection Process Stages</span>
                <p class="text-xs text-slate-800 font-bold mt-1">
                    {{ $scholarship->selection_stages ?: '1. Seleksi Berkas -> 2. Wawancara Komite -> 3. Penetapan Penerima' }}
                </p>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200 text-xs text-blue-900 leading-relaxed">
            <strong>Notice:</strong> All uploaded files must be clear official scans in <strong>PDF format</strong> with a maximum file size of <strong>2MB (2048 KB)</strong> per document.
        </div>
    </div>

    <!-- Application Form with Document Uploads -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs p-6 sm:p-8">
        <div class="pb-4 mb-6 border-b border-slate-100">
            <h2 class="text-lg font-black text-slate-900 tracking-tight">Required Dossier Documents</h2>
            <p class="text-xs text-slate-500 mt-0.5">Please provide and upload each of the documents specified by the scholarship committee below:</p>
        </div>

        <form method="POST" action="{{ route('student.scholarships.submit', $scholarship->id) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="space-y-5">
                @forelse ($requiredDocs as $idx => $docName)
                    @php
                        $inputKey = 'doc_' . \Illuminate\Support\Str::slug($docName, '_');
                    @endphp
                    <div class="p-5 rounded-2xl border border-slate-200 hover:border-emerald-300 bg-slate-50/50 transition">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2.5">
                            <label for="{{ $inputKey }}" class="text-xs sm:text-sm font-bold text-slate-900 flex items-center gap-2">
                                <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-800 text-xs flex items-center justify-center font-bold">
                                    {{ $idx + 1 }}
                                </span>
                                <span>{{ $docName }}</span>
                                <span class="text-rose-500">*</span>
                            </label>
                            <span class="text-[11px] font-semibold text-slate-400">PDF &bull; Max 2MB</span>
                        </div>

                        <input
                            type="file"
                            id="{{ $inputKey }}"
                            name="{{ $inputKey }}"
                            accept=".pdf,application/pdf"
                            required
                            onchange="validateSinglePdf(this)"
                            class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 file:transition cursor-pointer border border-slate-200 rounded-xl bg-white p-2"
                        />
                        @error($inputKey)
                            <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                @empty
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
                        This scheme does not require additional uploaded documents. You may proceed directly to submission.
                    </div>
                @endforelse
            </div>

            <!-- Statement confirmation -->
            <div class="pt-4 border-t border-slate-100">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" required class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500 mt-0.5" />
                    <span class="text-xs text-slate-700 leading-relaxed font-medium">
                        I hereby declare that all submitted supporting documents and information are genuine and accurate. I understand that any false statements or unverified documents will result in automatic disqualification from the scholarship award.
                    </span>
                </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-2 flex items-center justify-between">
                <a href="{{ route('student.scholarships.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                    Cancel
                </a>
                <button
                    type="submit"
                    class="px-8 py-3.5 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-bold text-xs sm:text-sm rounded-xl transition shadow-md shadow-emerald-950/20 flex items-center gap-2"
                >
                    <span>Submit Scholarship Application</span>
                    <span>&rarr;</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function validateSinglePdf(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    const maxBytes = 2 * 1024 * 1024; // 2MB

    // Check extension / mime
    if (!file.name.toLowerCase().endsWith('.pdf') && file.type !== 'application/pdf') {
        alert('File "' + file.name + '" harus berformat PDF (.pdf). Format lain tidak diperbolehkan.');
        input.value = '';
        return;
    }

    // Check individual file size
    if (file.size > maxBytes) {
        const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
        alert('File "' + file.name + '" berukuran ' + sizeMb + ' MB melebihi batas maksimal 2MB per berkas. Silakan kompres atau pilih berkas di bawah 2MB.');
        input.value = '';
        return;
    }
}
</script>
@endsection

