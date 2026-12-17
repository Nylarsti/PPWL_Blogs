@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
    <div class="rounded-xl bg-white p-6 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Project</h1>

        @if (session('success'))
            <div class="mb-5 rounded-lg bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('post.projects.update', $project) }}"
              method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="mb-1 block text-sm font-medium text-gray-700">Nama Project</label>
                <input id="title" type="text" name="title" value="{{ old('title', $project->title) }}" required
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="mb-1 block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $project->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="project_date" class="mb-1 block text-sm font-medium text-gray-700">Tanggal Proyek</label>
                    <input id="project_date" name="project_date" type="date"
                        value="{{ old('project_date', $project->project_date ?? '') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('project_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="mb-1 block text-sm font-medium text-gray-700">Status Project</label>
                    <select id="status" name="status"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="draft" @selected(old('status', $project->status) === 'draft')>Draft</option>
                        <option value="published" @selected(old('status', $project->status) === 'published')>Published</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            @if ($project->thumbnail)
                <div>
                    <p class="mb-2 text-sm font-medium text-gray-700">Thumbnail saat ini</p>
                    <img src="{{ asset('storage/' . $project->thumbnail) }}"
                         alt="Thumbnail saat ini"
                         class="h-44 w-full max-w-sm rounded-lg border border-gray-200 object-cover">
                </div>
            @endif

            <div>
                <label for="thumbnail" class="mb-1 block text-sm font-medium text-gray-700">Thumbnail baru</label>
                <input id="thumbnail" type="file" name="thumbnail"
                    accept="image/jpeg,image/png,image/webp"
                    class="block w-full rounded-lg border border-gray-300 text-sm text-gray-700 file:mr-4 file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                <p class="mt-1 text-sm text-gray-500">Minimal 400 × 300 piksel, maksimal 2 MB.</p>
                @error('thumbnail')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <section class="rounded-xl bg-white p-6 shadow-sm sm:p-8">
        <h2 class="mb-4 text-lg font-bold text-gray-900">Tambah Gambar Galeri</h2>

        <form action="{{ route('post.projects.gallery.store', $project) }}"
            method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="gallery-images" class="mb-1 block text-sm font-medium text-gray-700">Pilih gambar</label>
                <input id="gallery-images" type="file" name="images[]"
                    accept="image/jpeg,image/png,image/webp" multiple required
                    class="block w-full rounded-lg border border-gray-300 text-sm text-gray-700 file:mr-4 file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                @error('images')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('images.*')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                Upload Gambar
            </button>
        </form>
    </section>

    <section class="rounded-xl bg-white p-6 shadow-sm sm:p-8">
        <h2 class="mb-4 text-lg font-bold text-gray-900">Edit Caption Galeri</h2>

        @error('caption')
            <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div class="grid gap-4 sm:grid-cols-2">
            @forelse ($project->images as $image)
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                    <img src="{{ asset('storage/' . $image->image) }}"
                        alt="{{ $image->caption ?: $project->title }}"
                        class="mb-3 h-40 w-full rounded-lg object-cover">

                    <form action="{{ route('post.projects.gallery.update', [$project, $image]) }}"
                        method="POST" class="space-y-3">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="caption-{{ $image->id }}" class="mb-1 block text-sm font-medium text-gray-700">
                                Keterangan gambar
                            </label>
                            <input id="caption-{{ $image->id }}" type="text" name="caption"
                                value="{{ $image->caption }}" maxlength="255"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <button type="submit"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                            Simpan Caption
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada gambar galeri.</p>
            @endforelse
        </div>
    </section>

    <section class="rounded-xl bg-white p-6 shadow-sm sm:p-8">
        <h2 class="mb-4 text-lg font-bold text-gray-900">Hapus Gambar Galeri</h2>

        <div class="grid gap-4 sm:grid-cols-2">
            @forelse ($project->images as $image)
                <form action="{{ route('post.projects.gallery.destroy', [$project, $image]) }}"
                    method="POST"
                    class="flex items-center justify-between gap-3 rounded-lg border border-gray-200 bg-gray-50 p-3">
                    @csrf
                    @method('DELETE')

                    <div class="flex min-w-0 items-center gap-3">
                        <img src="{{ asset('storage/' . $image->image) }}"
                            alt="{{ $image->caption ?: 'Gambar #' . $image->id }}"
                            class="h-12 w-16 shrink-0 rounded-md object-cover">
                        <p class="truncate text-sm text-gray-700">
                            {{ $image->caption ?: 'Gambar #' . $image->id }}
                        </p>
                    </div>

                    <button type="submit"
                        class="shrink-0 rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700">
                        Hapus Gambar
                    </button>
                </form>
            @empty
                <p class="text-sm text-gray-500">Belum ada gambar galeri untuk dihapus.</p>
            @endforelse
        </div>
    </section>

    <section class="rounded-xl border border-red-200 bg-white p-6 shadow-sm sm:p-8">
        <h2 class="mb-2 text-lg font-bold text-red-700">Hapus Project</h2>

        @error('project')
            <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <form action="{{ route('post.projects.destroy', $project) }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin menghapus project ini beserta seluruh gambarnya?')">
            @csrf
            @method('DELETE')

            <button type="submit"
                class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700">
                Hapus Project
            </button>
        </form>
    </section>
</div>
@endsection