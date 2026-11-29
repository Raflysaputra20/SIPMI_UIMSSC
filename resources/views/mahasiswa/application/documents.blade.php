@extends('layouts.app')

@section('title', 'Upload Required Documents - Student Portal')

@section('content')
<div class="py-10 bg-slate-100 min-h-[calc(100vh-16rem)]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        @php
            $standardItems = isset($requirements) && $requirements->isNotEmpty() ? $requirements : collect($requiredDocs)->reject(fn($v, $k) => str_starts_with($k, 'scholarship_'))->map(function($title, $key) {
                return (object) [
                    'code' => $key,
                    'title' => $title,
                    'description' => null,
                    'is_mandatory' => true,
                    'allowed_types' => ['pdf', 'jpg', 'png'],
                    'max_size_kb' => 2048,
                    'accept' => '.pdf,.jpg,.jpeg,.png',
                ];
            });

            $totalReqs = $standardItems->count();
            $uploadedCount = $uploadedDocs->count();
        @endphp

        <!-- Top Header & Breadcrumb -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#065f46] hover:underline mb-1">
                    &larr; Back to Student Dashboard
                </a>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Upload Requirement Documents</h1>
                <p class="text-xs sm:text-sm text-slate-500">Upload your 10 mandatory admission documents in accordance with official university standards.</p>
            </div>
            <div class="bg-white p-3 rounded-xl border border-slate-200 text-right shrink-0">
                <span class="text-[11px] font-bold text-slate-400 block">Document Progress:</span>
                <span class="font-bold text-[#065f46] text-sm">{{ $uploadedCount }} / {{ $totalReqs }} Documents Uploaded</span>
            </div>
        </div>

        @include('components.alert')

        <!-- Instruction Banner -->
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 mb-8 flex items-start gap-3">
            <svg class="w-5 h-5 text-[#065f46] shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
                <span class="font-bold">Official Translation & Legalization Notice:</span>
                Academic documents such as certificates and transcripts that are not originally issued in English or Indonesian must be accompanied by an official certified translation from an authorized Sworn Translator.
            </div>
        </div>

        <!-- =======================================================================
             BAGIAN 1: STANDARD ADMISSION CREDENTIALS (10 DOCUMENTS)
             ======================================================================= -->
        <div class="mb-10">
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-200">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-emerald-600 text-white font-black text-xs flex items-center justify-center">1</span>
                    <div>
                        <h2 class="text-base sm:text-lg font-black text-slate-900">Standard Admission Credentials</h2>
                        <p class="text-xs text-slate-500">Mandatory verification documents for all international academic degree applicants.</p>
                    </div>
                </div>
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-slate-200 text-slate-700">
                    {{ $standardItems->count() }} Documents
                </span>
            </div>

            <div class="space-y-4">
                @php $stdNum = 1; @endphp
                @foreach ($standardItems as $item)
                    @php
                        $key = is_object($item) ? $item->code : $loop->index;
                        $docTitle = is_object($item) ? $item->title : $item;
                        $desc = is_object($item) ? ($item->description ?? null) : null;
                        $isMandatory = is_object($item) ? ($item->is_mandatory ?? true) : true;
                        $allowedStr = is_object($item) && method_exists($item, 'getFormattedAllowedTypes')
                            ? $item->getFormattedAllowedTypes()
                            : (is_object($item) && isset($item->allowed_types) ? strtoupper(implode(', ', (array) $item->allowed_types)) : 'PDF, JPG, PNG');
                        $maxSizeStr = is_object($item) && method_exists($item, 'getFormattedMaxSize')
                            ? $item->getFormattedMaxSize()
                            : (is_object($item) && isset($item->max_size_kb) ? round($item->max_size_kb / 1024, 1) . ' MB' : '2 MB');
                        $acceptAttr = is_object($item) && isset($item->accept) ? $item->accept : '.pdf,.jpg,.jpeg,.png';

                        $doc = $uploadedDocs->get($key);
                    @endphp
                    <div class="bg-white rounded-2xl p-5 sm:p-6 border {{ $doc ? ($doc->isApproved() ? 'border-emerald-300 shadow-xs' : ($doc->isRejected() ? 'border-rose-300' : 'border-amber-300')) : 'border-slate-200' }} shadow-xs transition">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">

                            <!-- Document Info -->
                            <div class="flex items-start gap-3.5">
                                <span class="shrink-0 w-8 h-8 rounded-xl {{ $doc ? ($doc->isApproved() ? 'bg-emerald-600 text-white' : ($doc->isRejected() ? 'bg-rose-600 text-white' : 'bg-amber-500 text-white')) : 'bg-slate-200 text-slate-700' }} flex items-center justify-center font-bold text-xs mt-0.5">
                                    {{ $stdNum++ }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="text-sm font-bold text-slate-900 leading-snug">{{ $docTitle }}</h3>
                                        @if ($isMandatory)
                                            <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 uppercase">
                                                Mandatory
                                            </span>
                                        @else
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 uppercase">
                                                Optional
                                            </span>
                                        @endif
                                    </div>

                                    @if ($desc)
                                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $desc }}</p>
                                    @endif

                                    <div class="mt-1.5 flex flex-wrap items-center gap-2 text-xs">
                                        <span class="text-slate-400 font-mono text-[11px]">Format: {{ $allowedStr }} • Max Size: {{ $maxSizeStr }}</span>
                                        @if ($doc)
                                            <span class="text-slate-300">•</span>
                                            <span class="text-emerald-700 font-medium font-mono text-[11px]">{{ $doc->original_name ?? 'Uploaded file' }} ({{ $doc->file_size ?? 0 }} KB)</span>
                                            <span class="text-slate-300">•</span>
                                            <span class="text-slate-400 text-[11px]">Uploaded: {{ $doc->updated_at->format('d M Y, H:i') }}</span>
                                        @endif
                                    </div>

                                    <!-- Admin Feedback Note if Rejected -->
                                    @if ($doc && ($doc->admin_feedback || $doc->admin_note))
                                        <div class="mt-2.5 p-2.5 rounded-lg {{ $doc->isRejected() ? 'bg-rose-50 text-rose-800 border border-rose-200' : 'bg-blue-50 text-blue-800 border border-blue-200' }} text-xs">
                                            <span class="font-bold">Reviewer Note / Revision Feedback:</span> {{ $doc->admin_feedback ?? $doc->admin_note }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Status Badge & Upload Action -->
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3 shrink-0">
                                <!-- Status Badge -->
                                <div>
                                    @if (! $doc)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                            Not Uploaded
                                        </span>
                                    @elseif ($doc->isApproved())
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Verified (Approved)
                                        </span>
                                    @elseif ($doc->isRejected())
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300">
                                            <svg class="w-3.5 h-3.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            Action Required (Revision)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                            <svg class="w-3.5 h-3.5 text-amber-600 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                            Under Review
                                        </span>
                                    @endif
                                </div>

                                <!-- Upload / Re-upload Form -->
                                <form method="POST" action="{{ route('mahasiswa.documents.upload') }}" enctype="multipart/form-data" class="flex items-center gap-2">
                                    @csrf
                                    <input type="hidden" name="document_type" value="{{ $key }}">
                                    <label class="cursor-pointer inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-[#065f46] bg-emerald-50 hover:bg-emerald-100 border border-emerald-300 transition shadow-2xs">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                        <span>{{ $doc ? 'Replace File' : 'Upload File' }}</span>
                                        <input type="file" name="document_file" class="hidden" accept="{{ $acceptAttr }}" onchange="if(validateDocumentUpload(this)) this.form.submit();">
                                    </label>
                                </form>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Bottom Action Bar to Finalize Submission -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-md flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h3 class="font-bold text-slate-900 text-sm">Ready to Submit Your Application?</h3>
                <p class="text-xs text-slate-500 mt-0.5">Please ensure all mandatory documents are uploaded and clear before clicking the final submission button.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('mahasiswa.profile') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                    &larr; Review Biodata
                </a>
                @if ($application->status === 'draft')
                    <form method="POST" action="{{ route('mahasiswa.submit') }}">
                        @csrf
                        <button
                            type="submit"
                            onclick="return confirm('Are all uploaded documents correct and are you ready to submit your application?');"
                            class="px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider text-white bg-[#065f46] hover:bg-[#044e3a] shadow-md shadow-emerald-900/20 transition active:scale-95"
                        >
                            Submit Final Application &rarr;
                        </button>
                    </form>
                @else
                    <span class="px-5 py-2.5 rounded-xl font-bold text-xs uppercase bg-emerald-100 text-emerald-800 border border-emerald-300">
                        Application Submitted ({{ strtoupper($application->status) }})
                    </span>
                @endif
            </div>
        </div>

    </div>
</div>

<script>
function validateDocumentUpload(input) {
    if (!input.files || !input.files[0]) return false;
    const file = input.files[0];
    const maxBytes = 2 * 1024 * 1024; // 2MB

    if (file.size > maxBytes) {
        const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
        alert('File "' + file.name + '" berukuran ' + sizeMb + ' MB melebihi batas maksimal 2MB (2048 KB). Silakan kompres atau pilih berkas di bawah 2MB.');
        input.value = '';
        return false;
    }
    return true;
}
</script>
@endsection
