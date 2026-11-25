@extends('layouts.app')

@section('content')
<div class="rounded-3xl bg-slate-50 p-4 sm:p-6 lg:p-8">

    {{-- Judul halaman --}}
    <div class="mb-8">
        <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-slate-400">
            Portofolio
        </p>

        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
            Dashboard
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Lihat ringkasan data portofolio yang kamu kelola.
        </p>
    </div>

    {{-- Kartu statistik --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card
            label="Projects"
            :value="$totalProjects"
            description="Project dalam portofolio"
            icon="folder"
            color="text-blue-600"
            background="bg-blue-50"
        />

        <x-stat-card
            label="Categories"
            :value="$totalCategories"
            description="Kategori yang tersedia"
            icon="category"
            color="text-green-600"
            background="bg-green-50"
        />

        <x-stat-card
            label="Technologies"
            :value="$totalTechnologies"
            description="Teknologi yang digunakan"
            icon="code"
            color="text-purple-600"
            background="bg-purple-50"
        />

        <x-stat-card
            label="Skills"
            :value="$totalSkills"
            description="Skill yang tercatat"
            icon="star"
            color="text-orange-600"
            background="bg-orange-50"
        />

        <x-stat-card label="Published" :value="$publishedProjects"
            color="text-green-600" background="bg-green-50" />

        <x-stat-card label="Draft" :value="$draftProjects"
            color="text-orange-600" background="bg-orange-50" />

        {{-- Total Messages --}}
        <a href="{{ route('post.contacts.index') }}" class="block">
            <x-stat-card
                label="Messages"
                :value="$totalMessages"
                description="Total pesan yang diterima"
                icon="mail"
                color="text-blue-600"
                background="bg-blue-50"
            />
        </a>

        {{-- Unread Messages --}}
        <a href="{{ route('post.contacts.index') }}" class="block">
            <x-stat-card
                label="Unread Messages"
                :value="$unreadMessages"
                description="Pesan belum dibaca"
                icon="mail"
                color="text-orange-600"
                background="bg-orange-50"
            />
        </a>

    </div>

    <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="mb-3 text-lg font-semibold text-slate-900">
            Project per Kategori
        </h2>

        <ul class="divide-y divide-slate-100">
            @forelse ($categories as $category)
                <li class="flex items-center justify-between gap-4 py-3">
                    <span>{{ $category->name ?: 'Kategori tanpa nama' }}</span>
                    <span class="font-semibold text-indigo-600">
                        {{ $category->projects_count }} project
                    </span>
                </li>
            @empty
                <li class="py-3 text-slate-500">Belum ada kategori.</li>
            @endforelse
        </ul>
    </section>

    <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-6">
        <h2 class="mb-3 text-lg font-semibold text-slate-900">Skill Teratas</h2>

        <ul class="divide-y divide-slate-100">
            @forelse ($topSkills as $skill)
                <li class="flex items-center justify-between gap-4 py-3">
                    <span>{{ $skill->name }}</span>
                    <span class="font-semibold text-indigo-600">
                        {{ $skill->proficiency }}/100
                    </span>
                </li>
            @empty
                <li class="py-3 text-slate-500">Belum ada skill.</li>
            @endforelse
        </ul>
    </section>

    {{-- Status Cache --}}
    <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-6">

        <div class="mb-5">
            <h2 class="text-lg font-semibold text-slate-900">
                Status Cache
            </h2>
        </div>

        <div class="space-y-4">

            {{-- Cache Experience --}}
            <div class="flex flex-col gap-3 rounded-xl bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h3 class="font-semibold text-slate-800">
                        Experience
                    </h3>

                    <p class="text-sm text-slate-500">
                        Status penyimpanan Cache Experience
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    @if ($experienceCacheStatus)
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                            Tersimpan
                        </span>
                    @else
                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                            Belum Tersimpan
                        </span>
                    @endif

                    <form action="{{ route('experience.cache.clear') }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">
                            Hapus Cache
                        </button>
                    </form>
                </div>
            </div>

            {{-- Cache Education --}}
            <div class="flex flex-col gap-3 rounded-xl bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h3 class="font-semibold text-slate-800">
                        Education
                    </h3>

                    <p class="text-sm text-slate-500">
                        Status penyimpanan Cache Education
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    @if ($educationCacheStatus)
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                            Tersimpan
                        </span>
                    @else
                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                            Belum Tersimpan
                        </span>
                    @endif

                    <form action="{{ route('education.cache.clear') }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">
                            Hapus Cache
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Queue Status --}}
    <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-6">

        <h2 class="mb-2 text-lg font-semibold text-slate-900">
            Queue Status
        </h2>

        <p class="mb-5 text-sm text-slate-500">
            Pantau jumlah Job yang menunggu dan gagal diproses.
        </p>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            {{-- Pending Jobs --}}
            <div class="rounded-xl bg-blue-50 p-5">
                <p class="text-sm font-medium text-blue-700">
                    Pending Jobs
                </p>

                <p class="mt-2 text-3xl font-bold text-blue-900">
                    {{ $pendingJobs }}
                </p>

                <p class="mt-1 text-xs text-blue-600">
                    Job yang menunggu diproses
                </p>
            </div>

            {{-- Failed Jobs --}}
            <div class="rounded-xl bg-red-50 p-5">
                <p class="text-sm font-medium text-red-700">
                    Failed Jobs
                </p>

                <p class="mt-2 text-3xl font-bold text-red-900">
                    {{ $failedJobs }}
                </p>

                <p class="mt-1 text-xs text-red-600">
                    Job yang gagal dijalankan
                </p>
            </div>

        </div>
    </section>

</div>
@endsection