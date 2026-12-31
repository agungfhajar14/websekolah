@extends('layouts.app')

@section('title', $berita->judul)

@section('content')

{{-- HEADER --}}

<section class="bg-green-900">

<div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8">

    <div class="text-center">

        <span class="inline-flex rounded-full
                     bg-green-700 px-4 py-2
                     text-xs font-semibold
                     text-green-100">

            {{ $berita->kategori->nama ?? 'Berita' }}

        </span>

        <h1 class="mt-6 text-3xl font-bold
                   leading-tight text-white
                   sm:text-4xl lg:text-5xl">

            {{ $berita->judul }}

        </h1>

        <div class="mt-6 flex items-center
                    justify-center gap-4
                    text-sm text-green-200">

            <span>
                {{ $berita->created_at->translatedFormat('d F Y') }}
            </span>

            <span class="h-1 w-1 rounded-full bg-green-400"></span>

            <span>
                {{ $berita->user->name ?? 'Admin' }}
            </span>

        </div>

    </div>

</div>
```

</section>

{{-- ARTICLE --}}

<section class="bg-gray-50">

```
<div class="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">

    {{-- Featured Image --}}
    @if($berita->gambar)

        <div class="overflow-hidden rounded-2xl
                    border border-gray-200
                    bg-white shadow-green">

            <img
                src="{{ asset('storage/' . $berita->gambar) }}"
                alt="{{ $berita->judul }}"
                class="h-auto w-full object-cover">

        </div>

    @endif


    {{-- Article --}}
    <article class="mt-10 rounded-2xl
                    border border-gray-200
                    bg-white p-6 shadow-sm
                    sm:p-10">

        <div class="prose prose-green max-w-none">

            {!! $berita->isi !!}

        </div>

    </article>


    {{-- Back --}}
    <div class="mt-8">

        <a href="{{ url('/berita') }}"
           class="inline-flex items-center gap-2
                  rounded-xl border border-gray-200
                  bg-white px-5 py-3 text-sm
                  font-semibold text-gray-600
                  shadow-sm transition
                  hover:border-green-200
                  hover:text-green-600">

            ← Kembali ke Berita

        </a>

    </div>

</div>

</section>

@endsection
