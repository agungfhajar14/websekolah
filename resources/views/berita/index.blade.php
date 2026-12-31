@extends('layouts.app')

@section('title', 'Berita')

@section('content')

{{-- ========================================================= --}}
{{-- HEADER BERITA --}}
{{-- ========================================================= --}}

<section class="bg-green-950">

```
<div class="mx-auto max-w-7xl px-4 py-20
            sm:px-6 lg:px-8">

    <div class="max-w-3xl">

        <span class="inline-flex rounded-full
                     border border-green-300/30
                     bg-green-500/10
                     px-4 py-2
                     text-sm font-medium
                     text-green-200">

            Informasi Sekolah

        </span>

        <h1 class="mt-6 text-4xl font-bold
                   tracking-tight text-white
                   sm:text-5xl lg:text-6xl">

            Berita Sekolah

        </h1>

        <p class="mt-6 max-w-2xl
                  text-lg leading-8
                  text-green-100">

            Informasi terbaru mengenai kegiatan,
            prestasi, pengumuman, dan berbagai
            aktivitas sekolah.

        </p>

    </div>

</div>
```

</section>

{{-- ========================================================= --}}
{{-- DAFTAR BERITA --}}
{{-- ========================================================= --}}

<section class="bg-gray-50">

```
<div class="mx-auto max-w-7xl px-4 py-20
            sm:px-6 lg:px-8">

    {{-- JUDUL --}}

    <div class="flex items-end justify-between">

        <div>

            <span class="text-sm font-semibold uppercase
                         tracking-wider text-green-600">

                Informasi

            </span>

            <h2 class="mt-2 text-3xl font-bold
                       text-gray-900 sm:text-4xl">

                Berita Terbaru

            </h2>

        </div>

        <a
            href="{{ url('/') }}"
            class="hidden text-sm font-semibold
                   text-green-600
                   hover:text-green-700
                   sm:block">

            ← Kembali ke Beranda

        </a>

    </div>


    {{-- GRID BERITA --}}

    <div class="mt-10 grid gap-8
                md:grid-cols-2
                lg:grid-cols-3">

        @forelse ($berita as $item)

            <article
                class="group overflow-hidden
                       rounded-2xl
                       border border-gray-200
                       bg-white shadow-sm
                       transition duration-300
                       hover:-translate-y-1
                       hover:shadow-lg">


                {{-- GAMBAR --}}

                <div class="relative h-56
                            overflow-hidden
                            bg-green-100">

                    @if ($item->gambar)

                        <img
                            src="{{ asset('storage/' . $item->gambar) }}"
                            alt="{{ $item->judul }}"
                            class="h-full w-full
                                   object-cover
                                   transition duration-500
                                   group-hover:scale-105"
                        >

                    @else

                        <div class="flex h-full
                                    items-center
                                    justify-center
                                    bg-gradient-to-br
                                    from-green-100
                                    to-green-200
                                    text-green-600">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-16 w-16"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M4 16l4-4a3 3 0 014 0l4 4m-2-2l1-1a3 3 0 014 0l1 1M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                />

                            </svg>

                        </div>

                    @endif


                    {{-- KATEGORI --}}

                    <div class="absolute left-4 top-4">

                        <span
                            class="inline-flex rounded-full
                                   bg-green-600
                                   px-3 py-1.5
                                   text-xs font-semibold
                                   text-white shadow-lg">

                            {{ $item->kategori->nama ?? 'Berita' }}

                        </span>

                    </div>

                </div>


                {{-- ISI CARD --}}

                <div class="p-6">

                    {{-- TANGGAL --}}

                    @if ($item->tanggal_terbit)

                        <p class="text-xs font-medium
                                  text-gray-400">

                            {{ \Carbon\Carbon::parse(
                                $item->tanggal_terbit
                            )->translatedFormat('d F Y') }}

                        </p>

                    @endif


                    {{-- JUDUL --}}

                    <h3
                        class="mt-3 text-xl font-bold
                               leading-snug
                               text-gray-900
                               transition
                               group-hover:text-green-600">

                        {{ $item->judul }}

                    </h3>


                    {{-- RINGKASAN --}}

                    @if ($item->ringkasan)

                        <p class="mt-3 text-sm
                                  leading-6
                                  text-gray-500">

                            {{ \Illuminate\Support\Str::limit(
                                $item->ringkasan,
                                140
                            ) }}

                        </p>

                    @endif


                    {{-- DETAIL --}}

                    <a
                        href="{{ route(
                            'berita.show',
                            $item->slug
                        ) }}"
                        class="mt-5 inline-flex
                               items-center gap-2
                               text-sm font-semibold
                               text-green-600
                               transition
                               hover:text-green-700">

                        Baca Selengkapnya

                        <span
                            class="transition
                                   group-hover:translate-x-1">

                            →

                        </span>

                    </a>

                </div>

            </article>

        @empty

            {{-- JIKA BELUM ADA BERITA --}}

            <div class="col-span-full
                        rounded-2xl
                        border border-gray-200
                        bg-white p-12
                        text-center shadow-sm">

                <div class="flex justify-center">

                    <div class="flex h-16 w-16
                                items-center justify-center
                                rounded-2xl
                                bg-green-50">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-8 w-8
                                   text-green-400"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13h-1a2 2 0 01-2-2v-1m0-10V5a2 2 0 012-2h1a2 2 0 012 2v10"
                            />

                        </svg>

                    </div>

                </div>


                <h3 class="mt-5 text-lg
                           font-bold text-gray-900">

                    Belum Ada Berita

                </h3>


                <p class="mt-2 text-sm
                          text-gray-500">

                    Belum ada berita yang
                    dipublikasikan oleh sekolah.

                </p>

            </div>

        @endforelse

    </div>


    {{-- PAGINATION --}}

    @if ($berita instanceof
         \Illuminate\Contracts\Pagination\LengthAwarePaginator)

        <div class="mt-12">

            {{ $berita->links() }}

        </div>

    @endif

</div>
```

</section>

{{-- ========================================================= --}}
{{-- CTA --}}
{{-- ========================================================= --}}

<section class="bg-green-900">

```
<div class="mx-auto max-w-7xl px-4 py-16
            text-center
            sm:px-6 lg:px-8">

    <span class="text-sm font-semibold
                 uppercase tracking-wider
                 text-green-300">

        Website Sekolah

    </span>


    <h2 class="mt-3 text-3xl font-bold
               text-white sm:text-4xl">

        Tetap Ikuti Informasi Sekolah

    </h2>


    <p class="mx-auto mt-4 max-w-2xl
              text-green-100">

        Temukan berita dan informasi terbaru
        mengenai kegiatan sekolah.

    </p>


    <a
        href="{{ url('/') }}"
        class="mt-8 inline-flex
               rounded-xl bg-white
               px-6 py-3
               text-sm font-semibold
               text-green-700
               shadow-lg
               transition
               hover:bg-green-50">

        ← Kembali ke Beranda

    </a>

</div>

</section>

@endsection
