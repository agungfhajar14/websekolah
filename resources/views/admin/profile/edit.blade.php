@extends('layouts.admin')

@section('title', 'Kelola Profile Sekolah')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Kelola Profile Sekolah
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola informasi, identitas, visi, misi, kontak,
                dan media sosial sekolah.
            </p>
        </div>

        <a href="{{ url('/profile') }}"
           target="_blank"
           class="inline-flex items-center justify-center gap-2
                  rounded-xl border border-green-600
                  bg-white px-5 py-3
                  text-sm font-semibold text-green-700
                  transition hover:bg-green-50">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>

            Lihat Profile
        </a>
    </div>


    {{-- SUCCESS --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200
                    bg-green-50 px-5 py-4
                    text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif


    {{-- ERROR --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200
                    bg-red-50 px-5 py-4
                    text-sm text-red-700">

            <p class="font-semibold">
                Terdapat kesalahan:
            </p>

            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    {{-- FORM --}}
    <form action="{{ route('admin.profile.update') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf
        @method('PUT')


        {{-- ========================================= --}}
        {{-- IDENTITAS SEKOLAH --}}
        {{-- ========================================= --}}

        <div class="overflow-hidden rounded-2xl
                    border border-gray-200 bg-white
                    shadow-sm">

            <div class="border-b border-gray-200 px-6 py-5">
                <h2 class="text-lg font-bold text-gray-900">
                    Identitas Sekolah
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Informasi utama mengenai sekolah.
                </p>
            </div>


            <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">

                {{-- Nama Sekolah --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Nama Sekolah
                    </label>

                    <input type="text"
                           name="nama_sekolah"
                           value="{{ old('nama_sekolah', $profilSekolah->nama_sekolah) }}"
                           class="w-full rounded-xl border border-gray-300
                                  px-4 py-3 text-sm
                                  focus:border-green-500
                                  focus:ring-green-500">

                </div>


                {{-- Nama Singkat --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Nama Singkat
                    </label>

                    <input type="text"
                           name="nama_singkat"
                           value="{{ old('nama_singkat', $profilSekolah->nama_singkat) }}"
                           class="w-full rounded-xl border border-gray-300
                                  px-4 py-3 text-sm
                                  focus:border-green-500
                                  focus:ring-green-500">

                </div>


                {{-- Website --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Website
                    </label>

                    <input type="url"
                           name="website"
                           value="{{ old('website', $profilSekolah->website) }}"
                           placeholder="https://contoh.sch.id"
                           class="w-full rounded-xl border border-gray-300
                                  px-4 py-3 text-sm
                                  focus:border-green-500
                                  focus:ring-green-500">

                </div>


                {{-- Deskripsi Singkat --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Deskripsi Singkat
                    </label>

                    <input type="text"
                           name="deskripsi_singkat"
                           value="{{ old('deskripsi_singkat', $profilSekolah->deskripsi_singkat) }}"
                           class="w-full rounded-xl border border-gray-300
                                  px-4 py-3 text-sm
                                  focus:border-green-500
                                  focus:ring-green-500">

                </div>


                {{-- Deskripsi --}}
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Deskripsi Sekolah
                    </label>

                    <textarea name="deskripsi"
                              rows="6"
                              class="w-full rounded-xl border border-gray-300
                                     px-4 py-3 text-sm
                                     focus:border-green-500
                                     focus:ring-green-500">{{ old('deskripsi', $profilSekolah->deskripsi) }}</textarea>
                </div>

            </div>
        </div>



        {{-- ========================================= --}}
        {{-- LOGO & FOTO --}}
        {{-- ========================================= --}}

        <div class="overflow-hidden rounded-2xl
                    border border-gray-200 bg-white
                    shadow-sm">

            <div class="border-b border-gray-200 px-6 py-5">
                <h2 class="text-lg font-bold text-gray-900">
                    Logo & Foto Sekolah
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Ganti logo atau foto sekolah.
                </p>
            </div>


            <div class="grid grid-cols-1 gap-8 p-6 md:grid-cols-2">


                {{-- LOGO --}}
                <div>

                    <label class="mb-3 block text-sm font-semibold text-gray-700">
                        Logo Sekolah
                    </label>

                    @if($profilSekolah->logo)
                        <div class="mb-4 flex h-40 items-center justify-center
                                    rounded-xl border border-gray-200
                                    bg-gray-50 p-4">

                            <img src="{{ asset('storage/' . $profilSekolah->logo) }}"
                                 alt="Logo Sekolah"
                                 class="max-h-32 max-w-full object-contain">
                        </div>
                    @endif

                    <input type="file"
                           name="logo"
                           accept="image/*"
                           class="block w-full rounded-xl
                                  border border-gray-300
                                  bg-white text-sm text-gray-700
                                  file:mr-4 file:border-0
                                  file:bg-green-600
                                  file:px-4 file:py-3
                                  file:text-sm file:font-semibold
                                  file:text-white
                                  hover:file:bg-green-700">

                    <p class="mt-2 text-xs text-gray-500">
                        JPG, JPEG, PNG atau WEBP. Maksimal 2 MB.
                    </p>

                </div>


                {{-- FOTO --}}
                <div>

                    <label class="mb-3 block text-sm font-semibold text-gray-700">
                        Foto Sekolah
                    </label>

                    @if($profilSekolah->foto)
                        <div class="mb-4 overflow-hidden rounded-xl
                                    border border-gray-200
                                    bg-gray-50">

                            <img src="{{ asset('storage/' . $profilSekolah->foto) }}"
                                 alt="Foto Sekolah"
                                 class="h-40 w-full object-cover">
                        </div>
                    @endif

                    <input type="file"
                           name="foto"
                           accept="image/*"
                           class="block w-full rounded-xl
                                  border border-gray-300
                                  bg-white text-sm text-gray-700
                                  file:mr-4 file:border-0
                                  file:bg-green-600
                                  file:px-4 file:py-3
                                  file:text-sm file:font-semibold
                                  file:text-white
                                  hover:file:bg-green-700">

                    <p class="mt-2 text-xs text-gray-500">
                        JPG, JPEG, PNG atau WEBP. Maksimal 2 MB.
                    </p>

                </div>

            </div>
        </div>



        {{-- ========================================= --}}
        {{-- VISI & MISI --}}
        {{-- ========================================= --}}

        <div class="overflow-hidden rounded-2xl
                    border border-gray-200 bg-white
                    shadow-sm">

            <div class="border-b border-gray-200 px-6 py-5">
                <h2 class="text-lg font-bold text-gray-900">
                    Visi & Misi
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Visi dan misi sekolah.
                </p>
            </div>


            <div class="space-y-6 p-6">

                {{-- VISI --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Visi
                    </label>

                    <textarea name="visi"
                              rows="5"
                              class="w-full rounded-xl border border-gray-300
                                     px-4 py-3 text-sm
                                     focus:border-green-500
                                     focus:ring-green-500">{{ old('visi', $profilSekolah->visi) }}</textarea>
                </div>


                {{-- MISI --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Misi
                    </label>

                    <textarea name="misi"
                              rows="7"
                              class="w-full rounded-xl border border-gray-300
                                     px-4 py-3 text-sm
                                     focus:border-green-500
                                     focus:ring-green-500">{{ old('misi', $profilSekolah->misi) }}</textarea>
                </div>

            </div>
        </div>



        {{-- ========================================= --}}
        {{-- INFORMASI KONTAK --}}
        {{-- ========================================= --}}

        <div class="overflow-hidden rounded-2xl
                    border border-gray-200 bg-white
                    shadow-sm">

            <div class="border-b border-gray-200 px-6 py-5">
                <h2 class="text-lg font-bold text-gray-900">
                    Informasi Kontak
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Informasi yang dapat digunakan untuk menghubungi sekolah.
                </p>
            </div>


            <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">

                {{-- ALAMAT --}}
                <div class="md:col-span-2">

                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Alamat
                    </label>

                    <textarea name="alamat"
                              rows="4"
                              class="w-full rounded-xl border border-gray-300
                                     px-4 py-3 text-sm
                                     focus:border-green-500
                                     focus:ring-green-500">{{ old('alamat', $profilSekolah->alamat) }}</textarea>

                </div>


                {{-- TELEPON --}}
                <div>

                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Telepon
                    </label>

                    <input type="text"
                           name="telepon"
                           value="{{ old('telepon', $profilSekolah->telepon) }}"
                           class="w-full rounded-xl border border-gray-300
                                  px-4 py-3 text-sm
                                  focus:border-green-500
                                  focus:ring-green-500">

                </div>


                {{-- EMAIL --}}
                <div>

                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           value="{{ old('email', $profilSekolah->email) }}"
                           class="w-full rounded-xl border border-gray-300
                                  px-4 py-3 text-sm
                                  focus:border-green-500
                                  focus:ring-green-500">

                </div>


                {{-- WEBSITE --}}
                <div class="md:col-span-2">

                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Website
                    </label>

                    <input type="url"
                           name="website"
                           value="{{ old('website', $profilSekolah->website) }}"
                           placeholder="https://contoh.sch.id"
                           class="w-full rounded-xl border border-gray-300
                                  px-4 py-3 text-sm
                                  focus:border-green-500
                                  focus:ring-green-500">

                </div>

            </div>
        </div>



        {{-- ========================================= --}}
        {{-- MEDIA SOSIAL --}}
        {{-- ========================================= --}}

        <div class="overflow-hidden rounded-2xl
                    border border-gray-200 bg-white
                    shadow-sm">

            <div class="border-b border-gray-200 px-6 py-5">
                <h2 class="text-lg font-bold text-gray-900">
                    Media Sosial
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Masukkan alamat media sosial resmi sekolah.
                </p>
            </div>


            <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">

                {{-- FACEBOOK --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Facebook
                    </label>

                    <input type="url"
                           name="facebook"
                           value="{{ old('facebook', $profilSekolah->facebook) }}"
                           placeholder="https://facebook.com/..."
                           class="w-full rounded-xl border border-gray-300
                                  px-4 py-3 text-sm
                                  focus:border-green-500
                                  focus:ring-green-500">
                </div>


                {{-- INSTAGRAM --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Instagram
                    </label>

                    <input type="url"
                           name="instagram"
                           value="{{ old('instagram', $profilSekolah->instagram) }}"
                           placeholder="https://instagram.com/..."
                           class="w-full rounded-xl border border-gray-300
                                  px-4 py-3 text-sm
                                  focus:border-green-500
                                  focus:ring-green-500">
                </div>


                {{-- YOUTUBE --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        YouTube
                    </label>

                    <input type="url"
                           name="youtube"
                           value="{{ old('youtube', $profilSekolah->youtube) }}"
                           placeholder="https://youtube.com/..."
                           class="w-full rounded-xl border border-gray-300
                                  px-4 py-3 text-sm
                                  focus:border-green-500
                                  focus:ring-green-500">
                </div>


                {{-- TIKTOK --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        TikTok
                    </label>

                    <input type="url"
                           name="tiktok"
                           value="{{ old('tiktok', $profilSekolah->tiktok) }}"
                           placeholder="https://tiktok.com/@..."
                           class="w-full rounded-xl border border-gray-300
                                  px-4 py-3 text-sm
                                  focus:border-green-500
                                  focus:ring-green-500">
                </div>

            </div>
        </div>



        {{-- ========================================= --}}
        {{-- BUTTON --}}
        {{-- ========================================= --}}

        <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">

            <a href="{{ url('/profile') }}"
               target="_blank"
               class="inline-flex items-center justify-center
                      rounded-xl border border-gray-300
                      bg-white px-6 py-3
                      text-sm font-semibold text-gray-700
                      transition hover:bg-gray-50">
                Lihat Profile
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center
                           rounded-xl bg-green-600
                           px-6 py-3
                           text-sm font-semibold text-white
                           shadow-sm transition
                           hover:bg-green-700
                           hover:shadow-md">

                Simpan Perubahan

            </button>

        </div>

    </form>

</div>

@endsection
