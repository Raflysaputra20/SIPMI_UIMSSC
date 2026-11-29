@extends('layouts.admin')

@section('title', 'Kelola Berita & Pengumuman - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-purple-700">Admin</a>
                    <span>/</span>
                    <span class="text-purple-700">Berita & Pengumuman</span>
                </div>
                <h1 class="text-2xl font-black text-slate-900">Kelola Berita & Artikel Internasional</h1>
                <p class="text-xs text-slate-500 mt-1">Publikasi warta berita International Office, Kaleidoscope, Mobility, dan pengumuman seleksi.</p>
            </div>
        </div>

        @include('components.alert')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Add Post Card (5 cols) -->
            <div class="lg:col-span-5">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sticky top-24">
                    <h2 class="text-sm font-bold text-slate-900 mb-1 flex items-center gap-2">
                        <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        Tulis Berita / Pengumuman Baru
                    </h2>
                    <p class="text-xs text-slate-500 mb-5">Rilis berita baru untuk pengunjung portal IOP.</p>

                    <form method="POST" action="{{ route('admin.posts.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Berita / Artikel</label>
                            <input
                                type="text"
                                name="title"
                                value="{{ old('title') }}"
                                placeholder="Contoh: International Student Orientation 2026..."
                                required
                                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                            <select name="category" required class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500">
                                <option value="news">News Update</option>
                                <option value="announcement">Announcement (Pengumuman)</option>
                                <option value="kaleidoscope">Kaleidoscope</option>
                                <option value="mobility">Student Mobility</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Singkat (Excerpt)</label>
                            <textarea
                                name="excerpt"
                                rows="2"
                                placeholder="Ringkasan 1-2 kalimat untuk preview kartu..."
                                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                            >{{ old('excerpt') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Konten Lengkap</label>
                            <textarea
                                name="content"
                                rows="6"
                                placeholder="Tulis artikel atau isi pengumuman lengkap..."
                                required
                                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                            >{{ old('content') }}</textarea>
                        </div>

                        <div class="pt-2 border-t border-slate-100">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="is_published"
                                    value="1"
                                    checked
                                    class="w-4 h-4 text-purple-600 rounded border-slate-300 focus:ring-purple-500"
                                />
                                <span class="text-xs text-slate-700 font-medium">Langsung Terbitkan (Published)</span>
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="w-full py-2.5 px-4 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-xl transition shadow-xs"
                        >
                            Terbitkan Artikel
                        </button>
                    </form>
                </div>
            </div>

            <!-- Posts List (7 cols) -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Daftar Berita & Pengumuman</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Semua artikel yang terbit pada portal berita.</p>
                        </div>
                        <span class="text-xs font-bold text-purple-700 bg-purple-50 px-3 py-1.5 rounded-xl border border-purple-200">
                            {{ $posts->count() }} Artikel
                        </span>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse ($posts as $post)
                            <div class="p-6 hover:bg-slate-50/60 transition" x-data="{ editing: false }">
                                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800 uppercase">
                                                {{ $post->category }}
                                            </span>
                                            @if ($post->is_published)
                                                <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-600">
                                                    ● Terbit ({{ $post->published_at ? $post->published_at->format('d M Y') : 'Hari ini' }})
                                                </span>
                                            @else
                                                <span class="text-[10px] font-semibold text-slate-400">● Draft</span>
                                            @endif
                                        </div>
                                        <h3 class="text-sm font-bold text-slate-900">{{ $post->title }}</h3>
                                        <p class="text-xs text-slate-500 line-clamp-2">{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}</p>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        <button
                                            type="button"
                                            @click="editing = !editing"
                                            class="p-1.5 text-slate-500 hover:text-purple-700 hover:bg-slate-100 rounded-lg transition"
                                            title="Edit"
                                        >
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>

                                        <form method="POST" action="{{ route('admin.posts.destroy', $post->id) }}" onsubmit="return confirm('Hapus artikel ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition"
                                                title="Hapus"
                                            >
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Inline Edit Box -->
                                <div x-show="editing" x-cloak class="mt-4 p-4 bg-purple-50/60 rounded-xl border border-purple-200">
                                    <form method="POST" action="{{ route('admin.posts.update', $post->id) }}" class="space-y-3">
                                        @csrf
                                        @method('PUT')
                                        <div>
                                            <label class="block text-[11px] font-bold text-purple-900 mb-0.5">Judul Artikel</label>
                                            <input type="text" name="title" value="{{ $post->title }}" required class="w-full px-2 py-1 text-xs border border-purple-300 rounded-lg bg-white" />
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-purple-900 mb-0.5">Kategori</label>
                                            <select name="category" required class="w-full px-2 py-1 text-xs border border-purple-300 rounded-lg bg-white">
                                                <option value="news" {{ $post->category === 'news' ? 'selected' : '' }}>News Update</option>
                                                <option value="announcement" {{ $post->category === 'announcement' ? 'selected' : '' }}>Announcement</option>
                                                <option value="kaleidoscope" {{ $post->category === 'kaleidoscope' ? 'selected' : '' }}>Kaleidoscope</option>
                                                <option value="mobility" {{ $post->category === 'mobility' ? 'selected' : '' }}>Student Mobility</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-purple-900 mb-0.5">Ringkasan</label>
                                            <textarea name="excerpt" rows="2" class="w-full px-2 py-1 text-xs border border-purple-300 rounded-lg bg-white">{{ $post->excerpt }}</textarea>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-purple-900 mb-0.5">Konten</label>
                                            <textarea name="content" rows="4" required class="w-full px-2 py-1 text-xs border border-purple-300 rounded-lg bg-white">{{ $post->content }}</textarea>
                                        </div>
                                        <div class="flex items-center justify-between pt-2">
                                            <label class="flex items-center gap-1.5 text-xs text-purple-900">
                                                <input type="checkbox" name="is_published" value="1" {{ $post->is_published ? 'checked' : '' }} class="rounded text-purple-600" />
                                                <span>Terbitkan</span>
                                            </label>
                                            <div class="flex items-center gap-2">
                                                <button type="button" @click="editing = false" class="px-2.5 py-1 text-xs text-slate-500 hover:text-slate-700">Batal</button>
                                                <button type="submit" class="px-3 py-1 bg-purple-700 text-white rounded-lg text-xs font-bold hover:bg-purple-800">Simpan Perubahan</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-slate-400 text-xs">Belum ada berita atau artikel yang diterbitkan.</div>
                        @endforelse
                    </div>
                </div>
            </div>
    </div>
</div>
@endsection
