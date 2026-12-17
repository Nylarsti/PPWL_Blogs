@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10 sm:px-6 lg:px-8">
    <div class="rounded-xl bg-white p-6 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Tambah Project</h1>

        @if (session('success'))
            <div class="mb-5 rounded-lg bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('post.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="title" class="mb-1 block text-sm font-medium text-gray-700">Nama Project</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required maxlength="255"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category_id" class="mb-1 block text-sm font-medium text-gray-700">Kategori</label>
                <select id="category_id" name="category_id"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Pilih kategori (opsional)</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @if ($categories->isEmpty())
                    <p class="mt-1 text-sm text-gray-500">Belum ada kategori. Project tetap bisa disimpan tanpa kategori.</p>
                @endif
                @error('category_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="short_description" class="mb-1 block text-sm font-medium text-gray-700">Ringkasan</label>
                <input id="short_description" type="text" name="short_description" maxlength="255"
                    value="{{ old('short_description') }}" placeholder="Ringkasan singkat mengenai project..."
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('short_description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="mb-1 block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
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
                        <option value="draft" @selected(old('status', 'draft') === 'draft')>Draft</option>
                        <option value="published" @selected(old('status') === 'published')>Published</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="project_url" class="mb-1 block text-sm font-medium text-gray-700">URL Proyek</label>
                    <input id="project_url" type="url" name="project_url" value="{{ old('project_url') }}"
                        placeholder="https://contoh-proyek.com"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('project_url')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="repository_url" class="mb-1 block text-sm font-medium text-gray-700">URL Repository</label>
                    <input id="repository_url" type="url" name="repository_url" value="{{ old('repository_url') }}"
                        placeholder="https://github.com/username/repo"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('repository_url')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="thumbnail" class="mb-1 block text-sm font-medium text-gray-700">Thumbnail</label>
                <input id="thumbnail" type="file" name="thumbnail" accept=".jpg,.jpeg,.png,.webp"
                    class="block w-full rounded-lg border border-gray-300 text-sm text-gray-700 file:mr-4 file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                <p class="mt-1 text-sm text-gray-500">JPG, PNG, atau WebP; maksimal 2 MB; ukuran minimal 400×300 px.</p>
                @error('thumbnail')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="images" class="mb-1 block text-sm font-medium text-gray-700">Gallery Project</label>
                <input id="images" type="file" name="images[]" accept=".jpg,.jpeg,.png,.webp" multiple
                    class="block w-full rounded-lg border border-gray-300 text-sm text-gray-700 file:mr-4 file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                <p class="mt-1 text-sm text-gray-500">Pilih hingga 10 gambar; maksimal 4 MB per gambar; ukuran minimal 400×300 px.</p>
                @error('images')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('images.*')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <fieldset>
                <legend class="mb-2 block text-sm font-medium text-gray-700">Teknologi</legend>
                <div class="flex flex-wrap gap-2">
                    @foreach ($technologies as $technology)
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <input type="checkbox" name="technologies[]" value="{{ $technology->id }}"
                                @checked(in_array($technology->id, (array) old('technologies', [])))
                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span>{{ $technology->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('technologies')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </fieldset>

            <div class="pt-2">
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                    Simpan Project
                </button>
            </div>
        </form>
    </div>
</div>
@endsection