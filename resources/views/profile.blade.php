@extends('layouts.app')

@section('title', 'Profil Sekolah')

@section('content')

{{-- ========================================================= --}}
{{-- HEADER / HERO PROFILE --}}
{{-- ========================================================= --}}

<section class="relative overflow-hidden bg-green-950">

    <div class="mx-auto max-w-7xl px-4 py-20
                sm:px-6 lg:px-8">

        <div class="max-w-3xl">

            <span class="inline-flex rounded-full
                         border border-green-300/30
                         bg-green-500/10
                         px-4 py-2
                         text-sm font-medium
                         text-green-200">

                Profil Sekolah

            </span>

            <h1 class="mt-6 text-4xl font-bold
                       tracking-tight text-white
                       sm:text-5xl lg:text-6xl">

                {{ $profilSekolah->nama_sekolah ?? 'Profil Sekolah' }}

            </h1>

            @if ($profilSekolah?->nama_singkat)

                <p class="mt-3 text-xl font-semibold text-green-300">

                    {{ $profilSekolah->nama_singkat }}

                </p>

            @endif

            @if ($profilSekolah?->deskripsi_singkat)

                <p class="mt-6 max-w-2xl
                          text-lg leading-8
                          text-green-100">

                    {{ $profilSekolah->deskripsi_singkat }}

                </p>

            @endif

        </div>

    </div>

</section>


{{-- ========================================================= --}}
{{-- TENTANG SEKOLAH --}}
{{-- ========================================================= --}}

<section class="bg-white">

    <div class="mx-auto max-w-7xl px-4 py-20
                sm:px-6 lg:px-8">

        <div class="grid items-center gap-12 lg:grid-cols-2">

            {{-- FOTO / LOGO --}}
            <div>

                @if ($profilSekolah?->foto)

                    <div class="overflow-hidden rounded-3xl shadow-lg">

                        <img
                            src="{{ asset('storage/' . $profilSekolah->foto) }}"
                            alt="{{ $profilSekolah->nama_sekolah ?? 'Foto Sekolah' }}"
                            class="h-[420px] w-full object-cover"
                        >

                    </div>

                @elseif ($profilSekolah?->logo)

                    <div class="flex h-[420px]
                                items-center justify-center
                                rounded-3xl
                                bg-green-50
                                shadow-sm">

                        <img
                            src="{{ asset('storage/' . $profilSekolah->logo) }}"
                            alt="{{ $profilSekolah->nama_sekolah ?? 'Logo Sekolah' }}"
                            class="max-h-72 max-w-sm object-contain"
                        >

                    </div>

                @else

                    <div class="flex h-[420px]
                                items-center justify-center
                                rounded-3xl
                                bg-green-50">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-24 w-24 text-green-300"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="1.5"
                                  d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>

                        </svg>

                    </div>

                @endif

            </div>


            {{-- INFORMASI --}}
            <div>

                <span class="text-sm font-semibold uppercase
                             tracking-wider text-green-600">

                    Tentang Kami

                </span>

                <h2 class="mt-3 text-3xl font-bold
                           leading-tight text-gray-900
                           sm:text-4xl">

                    {{ $profilSekolah->nama_sekolah
                        ?? 'Nama Sekolah' }}

                </h2>

                @if ($profilSekolah?->nama_singkat)

                    <p class="mt-2 font-medium text-green-600">

                        {{ $profilSekolah->nama_singkat }}

                    </p>

                @endif

                @if ($profilSekolah?->deskripsi_singkat)

                    <p class="mt-6 font-medium
                              leading-8 text-gray-700">

                        {{ $profilSekolah->deskripsi_singkat }}

                    </p>

                @endif

                @if ($profilSekolah?->deskripsi)

                    <div class="mt-5 space-y-4
                                text-base leading-8
                                text-gray-600">

                        {!! nl2br(e($profilSekolah->deskripsi)) !!}

                    </div>

                @endif

            </div>

        </div>

    </div>

</section>


{{-- ========================================================= --}}
{{-- VISI & MISI --}}
{{-- ========================================================= --}}

<section class="bg-gray-50">

    <div class="mx-auto max-w-7xl px-4 py-20
                sm:px-6 lg:px-8">

        <div class="grid gap-8 lg:grid-cols-2">

            {{-- VISI --}}
            <div class="rounded-3xl
                        border border-green-100
                        bg-white p-8 shadow-sm">

                <span class="text-sm font-semibold uppercase
                             tracking-wider text-green-600">

                    Visi

                </span>

                <div class="mt-5">

                    @if ($profilSekolah?->visi)

                        <p class="text-xl font-semibold
                                  leading-8 text-gray-800">

                            {{ $profilSekolah->visi }}

                        </p>

                    @else

                        <p class="text-gray-500">

                            Visi belum tersedia.

                        </p>

                    @endif

                </div>

            </div>


            {{-- MISI --}}
            <div class="rounded-3xl
                        border border-green-100
                        bg-white p-8 shadow-sm">

                <span class="text-sm font-semibold uppercase
                             tracking-wider text-green-600">

                    Misi

                </span>

                <div class="mt-5">

                    @if ($profilSekolah?->misi)

                        <div class="space-y-3
                                    text-base leading-8
                                    text-gray-600">

                            {!! nl2br(e($profilSekolah->misi)) !!}

                        </div>

                    @else

                        <p class="text-gray-500">

                            Misi belum tersedia.

                        </p>

                    @endif

                </div>

            </div>

        </div>

    </div>

</section>


{{-- ========================================================= --}}
{{-- INFORMASI KONTAK --}}
{{-- ========================================================= --}}

<section class="bg-white">

    <div class="mx-auto max-w-7xl px-4 py-20
                sm:px-6 lg:px-8">

        <div class="text-center">

            <span class="text-sm font-semibold uppercase
                         tracking-wider text-green-600">

                Informasi Sekolah

            </span>

            <h2 class="mt-2 text-3xl font-bold
                       text-gray-900">

                Informasi & Kontak

            </h2>

        </div>


        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-4">

            {{-- ALAMAT --}}
            @if ($profilSekolah?->alamat)

                <div class="rounded-2xl
                            border border-green-100
                            bg-green-50/50 p-6">

                    <div class="flex h-12 w-12
                                items-center justify-center
                                rounded-xl
                                bg-green-100
                                text-green-600">

                        📍

                    </div>

                    <h3 class="mt-5 font-bold text-gray-900">

                        Alamat

                    </h3>

                    <p class="mt-2 text-sm
                              leading-6 text-gray-600">

                        {{ $profilSekolah->alamat }}

                    </p>

                </div>

            @endif


            {{-- TELEPON --}}
            @if ($profilSekolah?->telepon)

                <div class="rounded-2xl
                            border border-green-100
                            bg-green-50/50 p-6">

                    <div class="flex h-12 w-12
                                items-center justify-center
                                rounded-xl
                                bg-green-100
                                text-green-600">

                        ☎

                    </div>

                    <h3 class="mt-5 font-bold text-gray-900">

                        Telepon

                    </h3>

                    <a
                        href="tel:{{ $profilSekolah->telepon }}"
                        class="mt-2 block text-sm
                               leading-6 text-gray-600
                               hover:text-green-600">

                        {{ $profilSekolah->telepon }}

                    </a>

                </div>

            @endif


            {{-- EMAIL --}}
            @if ($profilSekolah?->email)

                <div class="rounded-2xl
                            border border-green-100
                            bg-green-50/50 p-6">

                    <div class="flex h-12 w-12
                                items-center justify-center
                                rounded-xl
                                bg-green-100
                                text-green-600">

                        ✉

                    </div>

                    <h3 class="mt-5 font-bold text-gray-900">

                        Email

                    </h3>

                    <a
                        href="mailto:{{ $profilSekolah->email }}"
                        class="mt-2 block break-all
                               text-sm leading-6
                               text-gray-600
                               hover:text-green-600">

                        {{ $profilSekolah->email }}

                    </a>

                </div>

            @endif


            {{-- WEBSITE --}}
            @if ($profilSekolah?->website)

                <div class="rounded-2xl
                            border border-green-100
                            bg-green-50/50 p-6">

                    <div class="flex h-12 w-12
                                items-center justify-center
                                rounded-xl
                                bg-green-100
                                text-green-600">

                        🌐

                    </div>

                    <h3 class="mt-5 font-bold text-gray-900">

                        Website

                    </h3>

                    <a
                        href="{{ $profilSekolah->website }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-2 block break-all
                               text-sm leading-6
                               text-green-600
                               hover:text-green-700">

                        {{ $profilSekolah->website }}

                    </a>

                </div>

            @endif

        </div>

    </div>

</section>


{{-- ========================================================= --}}
{{-- LOGO SEKOLAH --}}
{{-- ========================================================= --}}

@if ($profilSekolah?->logo)

<section class="bg-gray-50">

    <div class="mx-auto max-w-7xl px-4 py-16
                sm:px-6 lg:px-8">

        <div class="text-center">

            <span class="text-sm font-semibold uppercase
                         tracking-wider text-green-600">

                Identitas Sekolah

            </span>

            <h2 class="mt-2 text-3xl font-bold
                       text-gray-900">

                Logo Sekolah

            </h2>

        </div>


        <div class="mt-10 flex justify-center">

            <div class="flex h-72 w-full max-w-md
                        items-center justify-center
                        rounded-3xl
                        border border-green-100
                        bg-white
                        p-8 shadow-sm">

                <img
                    src="{{ asset('storage/' . $profilSekolah->logo) }}"
                    alt="Logo {{ $profilSekolah->nama_sekolah ?? 'Sekolah' }}"
                    class="max-h-56 max-w-xs object-contain"
                >

            </div>

        </div>

    </div>

</section>

@endif


{{-- ========================================================= --}}
{{-- SOCIAL MEDIA --}}
{{-- ========================================================= --}}

@if (
    $profilSekolah?->facebook ||
    $profilSekolah?->instagram ||
    $profilSekolah?->youtube ||
    $profilSekolah?->tiktok
)

<section class="bg-green-50">

    <div class="mx-auto max-w-7xl px-4 py-16
                text-center sm:px-6 lg:px-8">

        <span class="text-sm font-semibold uppercase
                     tracking-wider text-green-600">

            Media Sosial

        </span>

        <h2 class="mt-2 text-3xl font-bold
                   text-gray-900">

            Ikuti Kami

        </h2>

        <p class="mx-auto mt-3 max-w-2xl
                  text-gray-500">

            Temukan informasi dan kegiatan terbaru
            melalui media sosial sekolah.

        </p>


        <div class="mt-8 flex flex-wrap
                    justify-center gap-3">

            @if ($profilSekolah?->facebook)

                <a
                    href="{{ $profilSekolah->facebook }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="rounded-xl bg-white
                           px-5 py-3 text-sm
                           font-semibold text-green-700
                           shadow-sm transition
                           hover:bg-green-600
                           hover:text-white">

                    Facebook

                </a>

            @endif


            @if ($profilSekolah?->instagram)

                <a
                    href="{{ $profilSekolah->instagram }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="rounded-xl bg-white
                           px-5 py-3 text-sm
                           font-semibold text-green-700
                           shadow-sm transition
                           hover:bg-green-600
                           hover:text-white">

                    Instagram

                </a>

            @endif


            @if ($profilSekolah?->youtube)

                <a
                    href="{{ $profilSekolah->youtube }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="rounded-xl bg-white
                           px-5 py-3 text-sm
                           font-semibold text-green-700
                           shadow-sm transition
                           hover:bg-green-600
                           hover:text-white">

                    YouTube

                </a>

            @endif


            @if ($profilSekolah?->tiktok)

                <a
                    href="{{ $profilSekolah->tiktok }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="rounded-xl bg-white
                           px-5 py-3 text-sm
                           font-semibold text-green-700
                           shadow-sm transition
                           hover:bg-green-600
                           hover:text-white">

                    TikTok

                </a>

            @endif

        </div>

    </div>

</section>

@endif


{{-- ========================================================= --}}
{{-- CTA --}}
{{-- ========================================================= --}}

<section class="bg-green-900">

    <div class="mx-auto max-w-7xl px-4 py-16
                text-center sm:px-6 lg:px-8">

        <h2 class="text-3xl font-bold text-white">

            {{ $profilSekolah->nama_singkat
                ?? $profilSekolah->nama_sekolah
                ?? 'Sekolah Kami' }}

        </h2>

        <p class="mx-auto mt-4 max-w-2xl
                  text-green-100">

            {{ $profilSekolah->deskripsi_singkat
                ?? 'Selamat datang di website resmi sekolah.' }}

        </p>

        @if ($profilSekolah?->website)

            <a
                href="{{ $profilSekolah->website }}"
                target="_blank"
                rel="noopener noreferrer"
                class="mt-8 inline-flex
                       rounded-xl bg-white
                       px-6 py-3
                       text-sm font-semibold
                       text-green-700
                       shadow-lg
                       transition
                       hover:bg-green-50">

                Kunjungi Website

            </a>

        @endif

    </div>

</section>

@endsection
