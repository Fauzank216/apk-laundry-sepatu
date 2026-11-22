@extends('layouts.admin')

@section('content')
<div class="px-1 py-2 md:py-4 md:px-8">
    <div class="mb-2 md:mb-4 flex flex-col md:flex-row md:justify-between">
        <div class="">
            <p class="text-xs md:text-base text-slate-500">Menu Utama > Pesanan Online</p>
            <p class="text-lg md:text-2xl text-slate-900  font-semibold">Kelola Pesanan</p>
        </div>
        <div class="flex items-center"></div>
    </div>
    <div class="flex flex-wrap items-end gap-3 my-4">
        <!-- Input Pencarian (Lebih Lebar) -->
        <div class="flex-1 min-w-[220px]">
            <label class="block text-xs font-medium text-gray-700 mb-1">Cari</label>
            <input id="search-transaction" type="search" placeholder="Masukan Invoice"
                class="text-xs md:text-base block border border-gray-400 rounded-sm px-3 py-2 w-full focus:outline-none focus:ring-1 focus:ring-cyan-600">
        </div>

        <!-- Filter Tahun -->
        <div class="w-30">
            <label class="block text-xs font-medium text-gray-700 mb-1">Tahun</label>
            <select
                class="text-xs md:text-base w-full border border-gray-400 rounded-sm px-3 py-2 bg-white focus:outline-none focus:ring-1 focus:ring-cyan-600">
                <option value="">Semua</option>
                <option value="2026">2026</option>
                <option value="2027">2027</option>
                <option value="2028">2028</option>
            </select>
        </div>

        <!-- Filter Bulan -->
        <div class="w-30">
            <label class="block text-xs font-medium text-gray-700 mb-1">Bulan</label>
            <select
                class="text-xs md:text-base w-full border border-gray-400 rounded-sm px-3 py-2 bg-white focus:outline-none focus:ring-1 focus:ring-cyan-600">
                <option value="">Semua</option>
                <option value="01">Januari</option>
                <option value="02">Februari</option>
                <option value="03">Maret</option>
                <!-- Tambahkan bulan lainnya -->
            </select>
        </div>

        <!-- Filter Status Pesanan -->
        <div class="w-30">
            <label class="block text-xs font-medium text-gray-700 mb-1">Status</label>
            <select
                class="text-xs md:text-base w-full border border-gray-400 rounded-sm px-3 py-2 bg-white focus:outline-none focus:ring-1 focus:ring-cyan-600">
                <option value="">Semua</option>
                <option value="diterima">Diterima</option>
                <option value="dicuci">Dicuci</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>

        <!-- Filter Status Pembayaran -->
        <div class="w-30">
            <label class="block text-xs font-medium text-gray-700 mb-1">Status Pembayaran</label>
            <select
                class="text-xs md:text-base w-full border border-gray-400 rounded-sm px-3 py-2 bg-white focus:outline-none focus:ring-1 focus:ring-cyan-600">
                <option value="">Semua</option>
                <option value="lunas">Lunas</option>
                <option value="belum">Belum Lunas</option>
            </select>
        </div>

        <!-- Tombol Clear Filter -->
        <div>
            <button type="button"
                class="text-xs md:text-base border border-gray-300 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-sm px-4 py-2 transition-colors">
                Clear Filter
            </button>
        </div>
    </div>
    <div class="rounded-t-lg border border-gray-300 overflow-x-auto">
        <table id="history-table" class="text-xs md:text-base rounded-sm min-w-[700px] w-full text-center">
            <thead class="bg-cyan-700 text-white text-xs md:text-base text-slate-800 font-semibold">
                <tr>
                    <th class="p-3 border-b border-gray-100">INVOICE</th>
                    <th class="p-3 border-b border-gray-100">PELANGGAN</th>
                    <th class="p-3 border-b border-gray-100">ESTIMASI BIAYA</th>
                    <th class="p-3 border-b border-gray-100">METODE</th>
                    <th class="p-3 border-b border-gray-100">Tanggal</th>
                    <th class="p-3 border-b border-gray-100">AKSI</th>
                </tr>
            </thead>
            <tbody class="bg-slate-50">
                <tr>
                    <td class="p-2 border-b border-gray-200">INV-20261011L7G</td>
                    <td class="p-2 border-b border-gray-200">Pasha</td>
                    <td class="p-2 border-b border-gray-200">Rp. 20,000</td>
                    <td class="p-2 border-b border-gray-200">Dijemput</td>
                    <td class="p-2 border-b border-gray-200">11 Oct 2026</td>
                    <td class="p-2 border-b border-gray-200">
                        <button
                            class="text-xs md:text-base cursor-pointer bg-green-600 rounded-sm text-white p-2 hover:bg-green-700">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>

                        </button>


                        <button
                            class="text-xs md:text-base cursor-pointer bg-red-500 rounded-sm text-white p-2 hover:bg-red-600">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>

                        </button>

                        <button
                            class="text-xs md:text-base cursor-pointer bg-orange-500 rounded-sm text-white p-2 hover:bg-orange-600">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                            </svg>
                        </button>


                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection