@extends('layouts.app')

@section('content')
<main class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
    <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Portofolio</p>
    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Education</h1>

    <section class="mt-8 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-900">Pendidikan</h2>

        @forelse ($educations as $education)
            <div class="mt-4 border-b pb-4">
                <h3 class="font-semibold">{{ $education->institution }}</h3>
                <p>{{ $education->degree }} {{ $education->field_of_study }}</p>
                <p class="text-sm text-slate-600">{{ $education->description }}</p>
                <p class="text-sm text-slate-500">
                    {{ $education->start_date }} - {{ $education->end_date ?? 'Sekarang' }}
                </p>
            </div>
        @empty
            <p class="mt-2 text-slate-600">Informasi pendidikan belum ditambahkan.</p>
        @endforelse
    </section>
</main>
@endsection