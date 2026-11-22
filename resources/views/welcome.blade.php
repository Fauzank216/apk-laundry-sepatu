@extends('layouts.customer')
@section('content')
<section id="home" class="h-screen flex justify-evenly items-center gap-3">
    <div>
        <h1
            class="font-display leading-tight text-cyan-700 font-black text-[6rem] drop-shadow-[4px_4px_0_rgba(34,211,238,1)] [-webkit-text-stroke:2px_#0e7490]">
            No.1
            <br>
            Laundry
            <br>
            Express di
            <br>
            Indonesia
        </h1>
        <div class="flex flex-wrap items-center gap-4 text-sm text-slate-600 ml-2">
            <div class="flex items-center gap-2">
                <span class="font-bold text-slate-900">200+</span>
                <span>Pelanggan</span>
            </div>

            <span class="h-4 w-px bg-slate-300" aria-hidden="true"></span>

            <div class="flex items-center gap-1.5">
                <svg class="h-4 w-4 text-amber-400 fill-current" viewBox="0 0 20 20" aria-hidden="true">
                    <path
                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                <span class="font-bold text-slate-900">4.9/5</span>
                <span>Rating</span>
            </div>
        </div>

    </div>
    <div class="relative">
        <img class="w-[550px] h-[550px] rounded-lg object-cover" src="{{asset('img/ilustrasi5.jpg')}}" alt="">
        <div
            class="absolute -left-2 top-8 sm:-left-6 sm:top-12 flex items-center gap-3 rounded-2xl border-2 border-[#08333a] bg-white px-4 py-2.5 shadow-[4px_4px_0px_#08333a]">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-[#0b6b78]">
                <!-- Ikon Shield / Centang Aman -->
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <div class="leading-tight">
                <p class="font-display text-sm font-bold text-slate-900">Aman tiap bahan</p>
                <p class="text-xs text-slate-500">Formula khusus sepatu</p>
            </div>
        </div>

        <!-- Badge 2: Kanan Bawah (Alur Antar-Jemput / Lokasi) -->
        <div
            class="absolute -right-2 bottom-5 sm:-right-4 sm:bottom-10 flex items-center gap-3 rounded-2xl border-2 border-[#08333a] bg-white px-4 py-2.5 shadow-[4px_4px_0px_#08333a]">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                <!-- Ikon Pin Lokasi / Antar-Jemput -->
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div class="leading-tight">
                <p class="font-display text-sm font-bold text-slate-900">Antar-jemput praktis</p>
                <p class="text-xs text-slate-500">Bisa pickup & drop-off</p>
            </div>
        </div>
    </div>
</section>

<section id="laundry-services" class="min-h-screen flex justify-center items-center px-4 py-12">
    <div class="w-full max-w-6xl">
        <h2 class="font-display text-center text-[2rem] font-bold text-slate-800">Layanan Laundry</h2>
        <p class="mt-1 text-center text-slate-500">
            Pilih perawatan spesialis yang tepat sesuai jenis dan kondisi sepatu kesayangan Anda.
        </p>

        <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Kartu 1: Unyellowing -->
            <div
                class="group cursor-pointer rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:border-[#0b6b78]/40 hover:shadow-md">
                <div class="flex h-36 items-center justify-center rounded-xl bg-slate-100/80 p-4">
                    <img src="{{ asset('img/sepatu.webp') }}" alt="Unyellowing"
                        class="max-h-full w-auto object-contain" />
                </div>
                <div class="mt-4">
                    <h3 class="font-display text-lg font-bold text-slate-900">Unyellowing</h3>
                    <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500">
                        Mengatasi noda kuning pada midsole dan sol karet agar tampilan sepatu cerah kembali.
                    </p>
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                    <span class="text-sm font-bold text-[#0b6b78]">Rp35.000</span>
                    <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-600">
                        <svg class="h-4 w-4 fill-current text-amber-400" viewBox="0 0 20 20" aria-hidden="true">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <span>4.9</span>
                    </span>
                </div>
            </div>

            <!-- Kartu 2: Deep Cleaning -->
            <div
                class="group cursor-pointer rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:border-[#0b6b78]/40 hover:shadow-md">
                <div class="flex h-36 items-center justify-center rounded-xl bg-slate-100/80 p-4">
                    <img src="{{ asset('img/sepatu.webp') }}" alt="Deep Cleaning"
                        class="max-h-full w-auto object-contain" />
                </div>
                <div class="mt-4">
                    <h3 class="font-display text-lg font-bold text-slate-900">Deep Cleaning</h3>
                    <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500">
                        Pembersihan menyeluruh pada upper, midsole, outsole, tali, dan insole sepatu.
                    </p>
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                    <span class="text-sm font-bold text-[#0b6b78]">Rp30.000</span>
                    <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-600">
                        <svg class="h-4 w-4 fill-current text-amber-400" viewBox="0 0 20 20" aria-hidden="true">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <span>4.9</span>
                    </span>
                </div>
            </div>

            <!-- Kartu 3: Fast Cleaning -->
            <div
                class="group cursor-pointer rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:border-[#0b6b78]/40 hover:shadow-md">
                <div class="flex h-36 items-center justify-center rounded-xl bg-slate-100/80 p-4">
                    <img src="{{ asset('img/sepatu.webp') }}" alt="Fast Cleaning"
                        class="max-h-full w-auto object-contain" />
                </div>
                <div class="mt-4">
                    <h3 class="font-display text-lg font-bold text-slate-900">Fast Cleaning</h3>
                    <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500">
                        Perawatan kilat untuk bagian upper dan midsole agar sepatu siap dipakai lagi.
                    </p>
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                    <span class="text-sm font-bold text-[#0b6b78]">Rp20.000</span>
                    <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-600">
                        <svg class="h-4 w-4 fill-current text-amber-400" viewBox="0 0 20 20" aria-hidden="true">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <span>4.8</span>
                    </span>
                </div>
            </div>

            <!-- Kartu 4: Suede & Leather Care -->
            <div
                class="group cursor-pointer rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:border-[#0b6b78]/40 hover:shadow-md">
                <div class="flex h-36 items-center justify-center rounded-xl bg-slate-100/80 p-4">
                    <img src="{{ asset('img/sepatu.webp') }}" alt="Suede & Leather Care"
                        class="max-h-full w-auto object-contain" />
                </div>
                <div class="mt-4">
                    <h3 class="font-display text-lg font-bold text-slate-900">Suede &amp; Leather Care</h3>
                    <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500">
                        Perawatan khusus bahan sensitif dan kulit agar tekstur serta warnanya tetap terjaga.
                    </p>
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                    <span class="text-sm font-bold text-[#0b6b78]">Rp40.000</span>
                    <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-600">
                        <svg class="h-4 w-4 fill-current text-amber-400" viewBox="0 0 20 20" aria-hidden="true">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <span>4.9</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="promo" class="py-16 px-4">
    <div class="mx-auto max-w-6xl">
        <div class="mb-6 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
            <div>
                <h2 class="font-display text-[2rem] font-bold text-slate-800">Promo Minggu Ini</h2>
                <p class="text-sm text-slate-500">Masukkan kode saat mengisi form reservasi di bawah.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            <!-- Sorotan Utama (Kiri - 7 Kolom) -->
            <div class="flex flex-col justify-between rounded-2xl bg-[#0b6b78] p-6 text-white sm:p-8 lg:col-span-7">
                <div>
                    <span class="inline-block rounded-md bg-white/15 px-2.5 py-1 text-xs font-medium text-teal-50">
                        Khusus Pelanggan Baru
                    </span>
                    <h3 class="font-display mt-4 text-3xl font-bold leading-snug sm:text-4xl">
                        Potongan 20% untuk cuci sepatu pertama kali.
                    </h3>
                    <p class="mt-2 max-w-md text-sm text-teal-100/90">
                        Berlaku untuk Deep Cleaning &amp; Unyellowing. Tanpa minimal jumlah sepatu.
                    </p>
                </div>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <button type="button" data-copy="LND017R"
                        class="btn-copy-promo cursor-pointer rounded-lg bg-white px-4 py-2.5 text-sm font-bold text-[#0b6b78] transition hover:bg-teal-50">
                        Pakai Kode: LND017R
                    </button>
                    <span class="text-xs text-teal-100">Klik untuk menyalin &amp; isi otomatis</span>
                </div>
            </div>

            <!-- Dua Promo Pendamping (Kanan - 5 Kolom) -->
            <div class="flex flex-col gap-4 lg:col-span-5">
                <div class="flex flex-1 flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5">
                    <div>
                        <div class="flex items-center justify-between">
                            <h4 class="font-display text-lg font-bold text-slate-800">Cuci 2 Pasang Hemat Rp10rb</h4>
                            <span class="text-xs font-semibold text-[#0b6b78]">Bundling</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-500">
                            Gabungkan dua pasang sepatu dalam satu kali transaksi.
                        </p>
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                        <code class="text-xs font-bold tracking-wide text-slate-700">SEPATU2X</code>
                        <button type="button" data-copy="SEPATU2X"
                            class="btn-copy-promo cursor-pointer text-xs font-semibold text-[#0b6b78] hover:underline">
                            Salin kode
                        </button>
                    </div>
                </div>

                <div class="flex flex-1 flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5">
                    <div>
                        <div class="flex items-center justify-between">
                            <h4 class="font-display text-lg font-bold text-slate-800">Gratis Antar-Jemput</h4>
                            <span class="text-xs font-semibold text-[#0b6b78]">Min. Rp50rb</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-500">
                            Kurir jemput dan antar balik tanpa biaya tambahan.
                        </p>
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                        <code class="text-xs font-bold tracking-wide text-slate-700">ONGKIRFREE</code>
                        <button type="button" data-copy="ONGKIRFREE"
                            class="btn-copy-promo cursor-pointer text-xs font-semibold text-[#0b6b78] hover:underline">
                            Salin kode
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="order-steps" class="h-screen flex items-center justify-center">
    <div class="p-4 flex flex-col items-center">
        <div class="flex-1 w-[90%]">
            <div class="flex gap-5">
                <div>
                    <div class="my-3">
                        <p class="text-slate-500">Cara pesan</p>
                        <h2 class="text-[2rem] font-semibold text-slate-700">Tinggal duduk manis</h2>
                        <p class="text-slate-500">Empat langkah, cucian beres. Kamu cukup tunggu di rumah.</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4 h-[max-content]">
                        <!-- Langkah 1 -->
                        <div
                            class="rounded-2xl border border-teal-100 bg-teal-50/50 p-4 shadow-sm transition hover:border-[#0b6b78]/40 hover:bg-white">
                            <div
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#0b6b78] text-sm font-bold text-white">
                                1
                            </div>
                            <h3 class="font-display mt-3 text-lg font-bold text-slate-800">Isi reservasi</h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-500">
                                Registrasi, kemudian isi form pemesanan.
                            </p>
                        </div>

                        <!-- Langkah 2 -->
                        <div
                            class="rounded-2xl border border-teal-100 bg-teal-50/50 p-4 shadow-sm transition hover:border-[#0b6b78]/40 hover:bg-white">
                            <div
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-500 text-sm font-bold text-white">
                                2
                            </div>
                            <h3 class="font-display mt-3 text-lg font-bold text-slate-800">Pick up 30 menit</h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-500">
                                Kurir menjemput ke alamat kamu.
                            </p>
                        </div>

                        <!-- Langkah 3 -->
                        <div
                            class="rounded-2xl border border-teal-100 bg-teal-50/50 p-4 shadow-sm transition hover:border-[#0b6b78]/40 hover:bg-white">
                            <div
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-400 text-sm font-bold text-white">
                                3
                            </div>
                            <h3 class="font-display mt-3 text-lg font-bold text-slate-800">Dicuci</h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-500">
                                Sepatu dicuci menggunakan peralatan khusus.
                            </p>
                        </div>

                        <!-- Langkah 4 -->
                        <div
                            class="rounded-2xl border border-teal-100 bg-teal-50/50 p-4 shadow-sm transition hover:border-[#0b6b78]/40 hover:bg-white">
                            <div
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-rose-400 text-sm font-bold text-white">
                                4
                            </div>
                            <h3 class="font-display mt-3 text-lg font-bold text-slate-800">Diantar</h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-500">
                                Sepatu bersih dan wangi.
                            </p>
                        </div>
                    </div>
                </div>
                <div>
                    <img class="h-[400px] rounded-lg object-cover" src="{{asset('img/ilustrasi6.jpg')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<section id="order-form" class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-6xl">
        <div class="mb-6 text-center">
            <h2 class="font-display text-[2rem] font-bold text-slate-800">Reservasi Laundry</h2>
            <p class="mt-1 text-sm text-slate-500">
                Lengkapi data penyerahan dan detail sepatu yang ingin dirawat.
            </p>
        </div>

        <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-12">
            <!-- Kolom Kiri (6 Kolom): Informasi Pelanggan & Tambah Order -->
            <div class="space-y-4 lg:col-span-6">
                <!-- Card Informasi Pelanggan -->
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-display flex items-center gap-2 text-base font-bold text-slate-800 sm:text-lg">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-5 text-[#0b6b78] sm:size-6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                            </svg>
                            Informasi Pelanggan
                        </h3>
                        <button type="button"
                            class="cursor-pointer rounded-xl border border-[#0b6b78] px-3 py-1.5 text-xs font-semibold text-[#0b6b78] transition hover:bg-teal-50 sm:text-sm">
                            Pelanggan Baru
                        </button>
                    </div>

                    <hr class="my-3 border-slate-100">

                    <div class="space-y-3">
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-xs font-medium text-slate-700 sm:text-sm" for="method">
                                    Opsi Penyerahan
                                </label>
                                <select id="method" name="delivery_method"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 focus:border-[#0b6b78] focus:outline-none sm:text-sm">
                                    <option value="PICKUP">Antar Jemput</option>
                                    <option value="DROP_OFF">Drop-off ke Toko</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-medium text-slate-700 sm:text-sm" for="time">
                                    Waktu Penjemputan
                                </label>
                                <select id="time" name="pickup_time"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 focus:border-[#0b6b78] focus:outline-none sm:text-sm">
                                    <option value="PAGI">Pagi Hari (09.00 - 12.00)</option>
                                    <option value="SIANG">Siang Hari (12.00 - 14.00)</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-xs font-medium text-slate-700 sm:text-sm"
                                    for="payment-method">
                                    Metode Pembayaran
                                </label>
                                <select id="payment-method" name="payment_method"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 focus:border-[#0b6b78] focus:outline-none sm:text-sm">
                                    <option value="CASH">CASH</option>
                                    <option value="QRIS">QRIS</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-medium text-slate-700 sm:text-sm"
                                    for="code-vocher">
                                    Voucher Promo
                                </label>
                                <input id="code-vocher" name="voucher_code" type="text" placeholder="Contoh: LND017R"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 placeholder:text-slate-400 focus:border-[#0b6b78] focus:outline-none sm:text-sm" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Tambah Order -->
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display flex items-center gap-2 text-base font-bold text-slate-800 sm:text-lg">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-5 text-[#0b6b78] sm:size-6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" />
                            </svg>
                            Tambah Order
                        </h3>
                    </div>

                    <hr class="my-3 border-slate-100">

                    <div class="space-y-3">
                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-slate-700 sm:text-sm"
                                for="input-typeOfShoes">
                                Nama / Tipe Sepatu
                            </label>
                            <input id="input-typeOfShoes" name="shoe_type" type="text"
                                placeholder="Contoh: Vans Old Skool"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 placeholder:text-slate-400 focus:border-[#0b6b78] focus:outline-none sm:text-sm" />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-slate-700 sm:text-sm"
                                for="select-service">
                                Layanan Laundry
                            </label>
                            <select id="select-service" name="service_id"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 focus:border-[#0b6b78] focus:outline-none sm:text-sm">
                                <option value="1" data-name="Cuci Cepat" data-price="30000">Cuci Cepat</option>
                                <option value="2" data-name="Cuci Super" data-price="35000">Cuci Super</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-slate-700 sm:text-sm" for="input-foto">
                                Foto Sepatu
                            </label>
                            <input id="input-foto" name="shoe_photo" type="file"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-teal-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#0b6b78] hover:file:bg-teal-100 sm:text-sm" />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-slate-700 sm:text-sm"
                                for="text-description">
                                Catatan
                            </label>
                            <textarea id="text-description" name="notes"
                                placeholder="Contoh: ada sobekan kecil di sebelah kanan"
                                class="min-h-[64px] w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 placeholder:text-slate-400 focus:border-[#0b6b78] focus:outline-none sm:text-sm"></textarea>
                        </div>

                        <button id="btn-add" type="button"
                            class="flex w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-dashed border-[#0b6b78] px-4 py-2.5 text-xs font-semibold text-[#0b6b78] transition hover:bg-teal-50 sm:text-sm">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-4 sm:size-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Tambah Order
                        </button>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan (6 Kolom): Order Sepatu & Ringkasan Transaksi -->
            <div class="space-y-4 lg:col-span-6">
                <!-- Card Order Sepatu -->
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display flex items-center gap-2 text-base font-bold text-slate-800 sm:text-lg">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-5 text-[#0b6b78] sm:size-6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                            Order Sepatu
                        </h3>
                        <span id="order-count"
                            class="rounded-full bg-teal-50 px-3 py-1 text-xs font-semibold text-[#0b6b78] sm:text-sm">
                            0 Order
                        </span>
                    </div>

                    <hr class="my-3 border-slate-100">

                    <div id="card-container" class="space-y-2">
                        <p class="py-4 text-center text-xs text-slate-400 sm:text-sm">
                            Belum ada item sepatu yang ditambahkan.
                        </p>
                    </div>
                </div>

                <!-- Card Ringkasan Transaksi -->
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display flex items-center gap-2 text-base font-bold text-slate-800 sm:text-lg">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-5 text-[#0b6b78] sm:size-6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                            Ringkasan Transaksi
                        </h3>
                    </div>

                    <hr class="my-3 border-slate-100">

                    <div class="space-y-2 text-xs sm:text-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-slate-500">Total Sepatu (<span id="qty">0</span>)</p>
                            <p id="total-before-discount" class="font-medium text-slate-700">Rp 0</p>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-slate-500">Diskon (<span id="discount-percentage">0%</span>)</p>
                            <p id="nominal-discount" class="font-medium text-rose-600">-Rp 0</p>
                        </div>
                        <div class="flex items-center justify-between border-t border-slate-100 pt-2.5">
                            <p class="font-semibold text-slate-800 sm:text-base">Total Tagihan</p>
                            <p id="total-after-discount"
                                class="font-display text-base font-bold text-[#0b6b78] sm:text-lg">
                                Rp 0
                            </p>
                        </div>
                    </div>

                    <button id="btn-save-order" type="submit"
                        class="mt-4 w-full cursor-pointer rounded-xl bg-[#0b6b78] px-4 py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-[#095863] sm:text-sm">
                        Selesaikan Transaksi
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="mt-20 bg-cyan-900 pt-16 text-cyan-200/80">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-6 pb-12 md:grid-cols-2 lg:grid-cols-4">
        <!-- Kolom 1: Brand & Sosial Media -->
        <div class="space-y-4">
            <div class="flex items-center gap-2.5">
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-700 font-display text-sm font-bold text-white">
                    AL
                </div>
                <p class="font-display text-base font-bold tracking-wide text-white">APP LAUNDRY</p>
            </div>
            <p class="text-sm leading-relaxed text-cyan-200/80">
                No.1 Laundry Express di Indonesia. Solusi perawatan kilat, bersih, dan aman untuk sepatu kesayangan
                Anda.
            </p>

            <!-- Social Media Icons -->
            <div class="flex gap-3 pt-2">
                <a href="#" aria-label="Facebook"
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-cyan-800 text-cyan-200 transition hover:bg-[#0b6b78] hover:text-white">
                    <i class="fab fa-facebook-f text-sm" aria-hidden="true"></i>
                </a>
                <a href="#" aria-label="Instagram"
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-cyan-800 text-cyan-200 transition hover:bg-[#0b6b78] hover:text-white">
                    <i class="fab fa-instagram text-sm" aria-hidden="true"></i>
                </a>
                <a href="#" aria-label="WhatsApp"
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-cyan-800 text-cyan-200 transition hover:bg-[#0b6b78] hover:text-white">
                    <i class="fab fa-whatsapp text-sm" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <!-- Kolom 2: Menu Utama -->
        <div>
            <h3 class="font-display mb-4 text-base font-bold text-white">Menu Utama</h3>
            <ul class="space-y-2.5 text-sm">
                <li><a href="#" class="transition hover:text-white">Beranda</a></li>
                <li><a href="#promo" class="transition hover:text-white">Promo</a></li>
                <li><a href="#laundry-services" class="transition hover:text-white">Layanan</a></li>
                <li><a href="#order-form" class="transition hover:text-white">Pesan</a></li>
            </ul>
        </div>

        <!-- Kolom 3: Layanan Kami -->
        <div>
            <h3 class="font-display mb-4 text-base font-bold text-white">Layanan Kami</h3>
            <ul class="space-y-2.5 text-sm">
                <li><a href="#laundry-services" class="transition hover:text-white">Unyellowing</a></li>
                <li><a href="#laundry-services" class="transition hover:text-white">Deep Cleaning</a></li>
                <li><a href="#laundry-services" class="transition hover:text-white">Fast Cleaning</a></li>
                <li><a href="#laundry-services" class="transition hover:text-white">Suede &amp; Leather Care</a></li>
            </ul>
        </div>

        <!-- Kolom 4: Hubungi Kami -->
        <div>
            <h3 class="font-display mb-4 text-base font-bold text-white">Hubungi Kami</h3>
            <ul class="space-y-3 text-sm">
                <li class="flex items-start gap-3">
                    <i class="fas fa-map-marker-alt mt-1 text-cyan-400" aria-hidden="true"></i>
                    <span>Jl. Laundry Express No. 123, Jakarta</span>
                </li>
                <li class="flex items-center gap-3">
                    <i class="fas fa-phone-alt text-cyan-400" aria-hidden="true"></i>
                    <span>+62 812-3456-7890</span>
                </li>
                <li class="flex items-center gap-3">
                    <i class="fas fa-envelope text-cyan-400" aria-hidden="true"></i>
                    <span>support@applaundry.co.id</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="border-t border-cyan-800/80 bg-cyan-950 py-5 text-center text-xs text-cyan-400/80">
        <p>&copy; 2026 App Laundry. Hak Cipta Dilindungi.</p>
    </div>
</footer>

@endsection

@push('scripts')
<script>
    const btnAdd = document.getElementById('btn-add')
    const selectService = document.getElementById('select-service')
    const selectMethod = document.getElementById('payment-method')
    const priceOfService = document.getElementById('service-price')
    const cardContainer = document.getElementById('card-container')
    let orders = []

    function renderCard() {
        cardContainer.innerHTML = ""

        if (orders.length === 0) {
            cardContainer.innerHTML =
                `<p class="text-xs text-slate-400 text-center py-4">Belum ada item sepatu yang ditambahkan.</p>`;
            return;
        }

        cardContainer.innerHTML = orders.map((order, i) => {
            return ` 
            <hr class="my-2 border border-gray-100">
            <div class="flex justify-between items-center">
                    <div class="flex items-center gap-4">
                        <div>
                            <img class="w-25 rounded-sm" src="{{asset('img/ilustrasi.jpg')}}" alt="ilustrasi">
                        </div>
                        <div>
                            <p class="text-xs md:text-base text-slate-800 font-semibold">${order.typeof_shoes}</p>
                            <p class="text-xs md:text-base text-white bg-blue-300 px-2 rounded-sm w-[max-content]">${order.serviceName}</p>
                            <p class="text-xs md:text-base text-slate-500">${order.notes}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs md:text-base text-right mb-2 text-cyan-600">Rp. ${order.price.toLocaleString('id-ID')}</p>
                        <div class="flex gap-2">
                            <button
                               onclick="editOrder(${i})" class="text-xs md:text-base text-yellow-500 rounded-sm cursor-pointer p-2 border border-yellow-200 hover:bg-yellow-50">
                                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="size-4 md:size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </button>
                            <button
                               onclick="deleteOrder(${i})" class="text-xs md:text-base text-red-500 rounded-sm cursor-pointer p-2 border border-red-200 hover:bg-red-50">
                                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="size-4 md:size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </div>

                </div>
            `
        }).join('')

    }


    function addOrder() {

        const inputShoesName = document.getElementById('input-typeOfShoes')
        const notes = document.getElementById('text-description').value

        if (!inputShoesName.value.trim() && !selectService.value) {
            return alert('Tolong isi semuanya terlebih dahulu!')
        }

        let selectedOptions = selectService.selectedIndex
        let serviceName = selectService.options[selectedOptions].getAttribute('data-name')
        let servicePrice = parseInt(selectService.options[selectedOptions].getAttribute('data-price'))

        let serviceId = selectService.value

        orders.push({
            typeof_shoes: inputShoesName.value,
            service_id: serviceId,
            serviceName,
            price: servicePrice,
            notes
        })

        renderCard()
    }

    function editOrder(index) {
        let order = orders[index]
        document.getElementById('input-typeOfShoes').value = order.typeof_shoes
        document.getElementById('select-service').value = order.service_id
        document.getElementById('text-description').value = order.notes
        orders.splice(index, 1)

        renderCard()
    }

    function deleteOrder(index) {
        orders.splice(index, 1)
        renderCard()
    }

    btnAdd.addEventListener('click', addOrder)
</script>
@endpush