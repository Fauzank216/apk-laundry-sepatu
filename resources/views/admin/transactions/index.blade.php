@extends('layouts.admin')
@section('title', 'Transaksi')
@section('content')
<div class="px-1 md:py-4 md:px-8">
    <div class="grid grid-cols-1 md:grid-cols-6 gap-2 md:gap-5">
        <div class="col-span-1 md:col-span-4">
            <div class="p-4 bg-white rounded-lg border border-gray-300 mb-2 md:mb-4">
                <div class="flex justify-between items-center">
                    <p class="flex items-center gap-2 text-xs md:text-lg font-semibold text-slate-800">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                            class="text-cyan-700 size-4 md:size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                        </svg>
                        Informasi Pelanggan
                    </p>
                    <button
                        class="text-xs md:text-base rounded-sm cursor-pointer p-1 md:p-2 border border-cyan-600 hover:bg-cyan-50">Pelanggan
                        Baru</button>
                </div>
                <hr class="my-2 border border-gray-100">
                <div id="customer-info" class="px-1 md:px-2 flex justify-between items-center">
                    <div class="flex-1 text-center">
                        <button onclick="showModal('modal-search-customer')"
                            class="text-xs md:text-base rounded-sm cursor-pointer p-1 md:p-2 text-cyan-600 font-semibold hover:underline">Cari
                            Pelanggan </button>
                    </div>
                </div>
            </div>

            <div class="p-4 bg-white rounded-lg border border-gray-300">
                <div class="mb-2 flex justify-between items-center">
                    <p class="flex items-center gap-2 text-xs md:text-lg font-semibold text-slate-800">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                            class="text-cyan-700 size-4 md:size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" />
                        </svg>

                        Order Sepatu
                    </p>
                    <p class="text-xs md:text-lg">0 Order</p>
                </div>
                <div id="card-container">
                    <hr class="my-2 border border-gray-100">
                    <p class="text-xs text-slate-400 text-center py-2">Belum ada item sepatu yang ditambahkan.</p>
                </div>
            </div>
        </div>

        <div class="col-span-1 md:col-span-2">
            <div class="mb-3 bg-white rounded-lg border border-gray-300 p-4">
                <div class="mb-2 flex justify-between items-center">
                    <p class="text-xs md:text-lg flex items-center gap-2 font-semibold text-slate-800">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                            class="text-cyan-700 size-4 md:size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                        Tambah Order
                    </p>
                </div>
                <hr class="my-2 border border-gray-100">
                <div>
                    <div id="crud-form">
                        <div class="mb-2">
                            <label class="text-xs md:text-base mb-2 block" for="#">Nama / Tipe sepatu</label>
                            <input name="name"
                                class="form-control text-xs md:text-base w-full border border-gray-200 rounded-sm p-2"
                                type="text" placeholder="Contoh : Vans old school">
                        </div>
                        <div class="mb-2">
                            <label class="text-xs md:text-base mb-2 block" for="#">Layanan Laundry</label>
                            <select name="service"
                                class="form-control text-xs md:text-base w-full border border-gray-200 rounded-sm p-2">
                                @foreach($services as $service)
                                <option value="{{$service->id}}" data-name="{{$service->name}}"
                                    data-price="{{$service->price}}">{{$service->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="text-xs md:text-base mb-2 block" for="#">Foto Sepatu</label>
                            <input name="photo"
                                class="form-control text-xs md:text-base w-full border border-gray-200 rounded-sm p-2"
                                type="file">
                        </div>
                        <div class="mb-2">
                            <label class="text-xs md:text-base mb-2 block" for="#">Catatan</label>
                            <textarea name="description"
                                class="form-control text-xs md:text-base w-full min-h-[40px] border border-gray-200 rounded-sm p-2"
                                placeholder="Contoh : ada sobekan kecil di sebelah kanan"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="text-xs md:text-base mb-2 block" for="#">Harga Layanan</label>
                            <input id="service-price"
                                class="form-control text-xs md:text-base w-full border border-gray-200 rounded-sm p-2"
                                type="text" value="Rp. 0" readonly>
                        </div>
                        <div>
                            <button id="btn-add-order"
                                class="text-xs md:text-base flex items-center justify-center text-cyan-600 font-semibold p-2 rounded-sm cursor-pointer border border-dashed border-cyan-600 w-full hover:bg-cyan-50">
                                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="size-4 md:size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                Tambah Order
                            </button>

                        </div>
                    </div>
                </div>

            </div>

            <div class="bg-white rounded-lg border border-gray-300 p-4">
                <div class="mb-2 flex justify-between items-center">
                    <p class="text-xs md:text-lg flex items-center gap-2 text-lg font-semibold text-slate-800">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                            class="size-4 md:size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                        Ringkasan Transaksi
                    </p>
                </div>

                <hr class="my-2 border border-gray-100">

                <div>
                    <div class="flex justify-between items-center">
                        <p class="text-xs md:text-base text-slate-500">Total Sepatu <span id="qty">0</span></p>
                        <p id="total-before-discount" class="text-xs md:text-base text-slate-700">Rp. 0</p>
                    </div>
                    <div class="flex justify-between items-center">
                        <p class="text-xs md:text-base text-slate-500">Diskon <span id="discount-percentage"> 0% </span>
                        </p>
                        <p id="nominal-discount" class="text-xs md:text-base text-red-700">-Rp. 0</p>
                    </div>
                    <div class="flex justify-between items-center">
                        <p class="text-xs md:text-base text-slate-700">Total Tagihan</p>
                        <p id="total-after-discount" class="text-xs md:text-base text-cyan-600 text-lg">Rp. 0</p>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-xs md:text-base mb-2 block" for="#">Bayar</label>
                    <input id="amount-paid" class="text-xs md:text-base w-full border border-gray-200 rounded-sm p-2"
                        type="text" value="Rp. 0">
                </div>
                <div class="mb-3">
                    <label class="text-xs md:text-base mb-2 block" for="#">Metode Pembayaran</label>
                    <select id="payment-method"
                        class="text-xs md:text-base w-full border border-gray-200 rounded-sm p-2">
                        <option value="CASH">CASH</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                </div>
                <button id="btn-save-order" type="submit"
                    class="text-xs md:text-base mt-2 text-white bg-cyan-600 font-semibold p-2 rounded-sm cursor-pointer border border-cyan-600 w-full">Selesaikan
                    Transaksi</button>
            </div>
        </div>
    </div>
</div>

@include('admin.transactions.modal-search')
@include('admin.transactions.modal-success')

@endsection
@push('scripts')
<script src="{{asset('transaction.js')}}"></script>
@endpush