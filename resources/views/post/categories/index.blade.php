@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Kelola Kategori</h1>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('post.categories.store') }}" method="POST" class="flex gap-2 mb-6">
        @csrf
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama kategori baru"
               class="flex-1 border rounded px-3 py-2">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah</button>
    </form>
    @error('name')
        <p class="text-red-500 text-sm mb-4">{{ $message }}</p>
    @enderror

    <table class="w-full bg-white border rounded shadow-sm">
        <thead>
            <tr class="border-b bg-gray-50 text-left">
                <th class="p-3">Nama</th>
                <th class="p-3">Slug</th>
                <th class="p-3">Jumlah Project</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr class="border-b">
                    <td class="p-3">{{ $category->name }}</td>
                    <td class="p-3 text-gray-500">{{ $category->slug }}</td>
                    <td class="p-3">{{ $category->projects_count }}</td>
                    <td class="p-3 flex gap-3">
                        <a href="{{ route('post.categories.edit', $category) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('post.categories.destroy', $category) }}" method="POST"
                              onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-3 text-center text-gray-500">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection