@extends('layouts.admin')
@section('content')
<div class="relative px-1 py-2 md:py-4 md:px-8">
    <div>
        <!-- Ini section header -->
        <header class="shadow-sm rounded-sm p-4 mb-4 bg-cyan-700">
            <nav class="flex items-center justify-between">
                <div>
                    <span class="text-white font-semibold">#{{$transaction->no_invoice}}</span>
                    <p class="text-slate-400 text-xs"> <span class="text-slate-300">{{$transaction->customers->name}} -
                        </span>{{$transaction->created_at->format('d M, H:i')}} WIB
                    </p>
                </div>
                <div>
                    <a href="{{route('admin.transaction.history')}}" class="text-white">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </a>
                </div>
            </nav>
        </header>


        <div class="grid grid-cols-5 gap-4">
            <!-- Ini div tracking -->
            <div class="shadow-sm p-3 bg-white rounded-sm col-span-6 min-h-[150px]">
                <div class="flex mb-3 items-center justify-between text-xs">
                    <div class="flex items-center gap-1">
                        <div class="text-cyan-600">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <p class="uppercase font-semibold text-slate-500">
                            PROGRES OPERASIONAL
                        </p>
                    </div>
                    <p class="font-semibold text-slate-700">
                        <span class="text-slate-400">Estimasi Selesai: </span>
                        5 Okt, 16:00 WIB
                    </p>
                </div>

                <!-- Ini section tracking -->
                <div class="px-2 md:px-8">
                    <div class="relative flex items-center justify-between md:justify-around">
                        @php
                        $status = ['Diterima', 'Dicuci', 'Dikeringkan', 'Quality Check', 'Selesai', 'Diambil'];
                        @endphp
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-full h-[2px] bg-slate-200 -z-0"></div>

                        <div
                            class="absolute left-0 top-1/2 -translate-y-1/2 w-[0%] h-[2px] bg-green-700 z-0 transition-all duration-500 ease-in-out">
                        </div>

                        @for($i = 0; $i <= 5; $i++) <div class="relative flex flex-col items-center">
                            <!-- Icon -->
                            @if(isset($transaction->tracks[$i]) && $transaction->tracks[$i]->status == 'completed')
                            <div
                                class="shadow-lg mb-1 flex w-8 h-8 md:w-10 md:h-10  items-center justify-center rounded-full border border-green-700 bg-green-700 text-white font-semibold transition-all duration-500 ease-in-out">
                                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="size-4 md:size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </div>
                            <!-- Text -->
                            <div
                                class="absolute top-11 text-center w-[max-content] block whitespace-nowrap text-xs font-semibold text-slate-700 text-center">
                                <span class="block whitespace-nowrap text-xs font-semibold text-slate-700">
                                    {{$transaction->tracks[$i]->progres}}
                                </span>
                                <span class="block whitespace-nowrap text-xs text-slate-400">
                                    {{$transaction->tracks[$i]->created_at->format('d, M H:i')}}
                                </span>
                            </div>
                            @elseif(isset($transaction->tracks[$i]) && $transaction->tracks[$i]->status ==
                            'in_progress')
                            <div
                                class="shadow-lg mb-1 w-8 h-8 md:w-10 md:h-10 rounded-full bg-white text-white font-semibold border border-orange-700 flex items-center justify-center transition-all duration-500 ease-in-out">
                                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    class="size-4 md:size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </div>
                            <div
                                class="absolute top-11 text-center w-[max-content] block whitespace-nowrap text-xs text-slate-700">
                                <span
                                    class="text-orange-400 font-semibold block text-xs">{{$transaction->tracks[$i]->progres}}</span>
                                <span class="text-orange-300 text-xs">Sedang berlangsung</span>
                            </div>
                            @else
                            <div class="relative flex flex-col items-center">
                                <div
                                    class="shadow-lg mb-1 w-8 h-8 md:w-10 md:h-10 rounded-full bg-gray-200 text-gray-500 font-semibold border border-gray-500 flex items-center justify-center transition-all duration-500 ease-in-out">
                                    {{$i + 1}}
                                </div>
                                <div
                                    class="absolute top-11 text-center w-[max-content] block whitespace-nowrap text-xs font-semibold text-slate-700">
                                    <span class="text-slate-700 font-semibold block text-xs">{{$status[$i]}}</span>
                                    <span></span>
                                </div>
                            </div>
                            @endif
                    </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Ini div detail sepatu -->
        <div class="shadow-sm p-3 bg-white rounded-sm col-span-6 md:col-span-3 max-h-[185px] overflow-auto">
            <div class="flex items-center justify-between text-xs">
                <div class="flex items-center gap-1">
                    <div class="text-cyan-600">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>

                    </div>
                    <p class="uppercase font-semibold text-slate-500">Detail Item Sepatu</p>
                </div>
                <div class="p-2 font-semibold text-cyan-600 bg-cyan-100 rounded-lg">
                    <p>{{$transaction->qty}} Pasang Sepatu</p>
                </div>
            </div>
            <hr class="my-2 border border-gray-100">
            <div>
                @foreach($transaction['details'] as $detail)
                <div class="flex mt-2 gap-2 text-xs">
                    <div>
                        <img class="w-35 rounded-lg" src="{{asset('img/ilustrasi.jpg')}}" alt="ilustrasi">
                    </div>
                    <div class="w-full">
                        <p class="font-semibold mb-1">{{$detail->typeof_shoes}}</p>
                        <p class="text-slate-700 mb-1">
                            <span class="text-slate-300">Warna Utama:</span>
                            Tripple White
                        </p>
                        <div class="rounded-sm p-2 bg-orange-50 border border-orange-200 w-full text-orange-400">
                            <div class="flex items-center gap-1 text-orange-700 mb-1">
                                <div>
                                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                        class="size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg>

                                </div>
                                <p class="font-semibold">Catatan</p>
                            </div>
                            <p>{{$detail->notes}}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

        </div>

        <!-- Ini div status pembayaran -->
        <div class="shadow-sm p-3 bg-white rounded-sm col-span-6 md:col-span-3 max-h-[185px]">
            <div class="flex items-center justify-between text-xs">
                <div class="flex items-center gap-1">
                    <div class="text-cyan-600">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                        </svg>


                    </div>
                    <p class="uppercase font-semibold text-slate-500">Status Pembayaran</p>
                </div>

                @if($transaction->payment_status == 'paid')

                <div class="px-2 py-1 gap-1 flex items-center font-semibold text-emerald-600 bg-emerald-100 rounded-lg">
                    <div>
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <p>Lunas</p>
                </div>
                @else
                <div class="px-2 py-1 gap-1 flex items-center font-semibold text-red-600 bg-red-100 rounded-lg">
                    <div>
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <p>Belum Lunas</p>
                </div>
                @endif

            </div>
            <hr class="my-2 border border-gray-100">
            <div class="text-xs">
                <div class="flex justify-between items-center mb-2">
                    <p class="text-slate-500">Total Tagihan</p>
                    <p class="font-semibold text-red-400">Rp.
                        {{Number::format($transaction->total_amount, locale:'id-Id')}}
                    </p>
                </div>
                <div class="flex justify-between items-center mb-2">
                    <p class="text-slate-500">Jumlah Dibayar</p>
                    <p class="font-semibold text-emerald-600">Rp.
                        {{number_format($transaction->amount_paid, 0, ',', '.')}}
                    </p>
                </div>
                <div class="flex justify-between items-center mb-2">
                    <p class="text-slate-500">Sisa Tagihan</p>
                    <p class="font-semibold text-slate-500">-Rp.
                        {{number_format($transaction->total_amount - $transaction->amount_paid, 0, ',', '.')}}
                    </p>
                </div>
                <div class="flex justify-between items-center">
                    <p class="text-slate-500">Metode Pembayaran</p>
                    <p class="text-cyan-500 font-semibold">{{$transaction->payment_method}}</p>
                </div>
            </div>
        </div>

        <!-- Ini div rincian biaya -->
        <div class="shadow-sm p-3 bg-white rounded-sm col-span-6 md:col-span-3 max-h-[190px] overflow-auto">
            <div class="flex items-center justify-between text-xs">
                <div class="flex items-center gap-1">
                    <div class="text-cyan-600">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                        </svg>


                    </div>
                    <p class="uppercase font-semibold text-slate-500">Rincian Layanan & Biaya</p>
                </div>
            </div>
            <hr class="my-2 border border-gray-100">
            <div>
                <table class="text-xs rounded-sm w-full">
                    <thead class="text-xs text-slate-400 font-semibold">
                        <tr>
                            <th class="uppercase p-2 text-left">Layanan</th>
                            <th class="uppercase p-2 text-center">QTY</th>
                            <th class="uppercase p-2 text-right">Harga Satuan</th>
                            <th class="uppercase p-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaction['details'] as $d)
                        <tr>
                            <td class="p-2 text-left">{{$d->services->name}}</td>
                            <td class="p-2 text-center">{{$d->services->groupBy('id')->count()}}</td>
                            <td class="p-2 text-right">Rp. {{Number::format($d->services->price, locale:'id-ID')}}
                            </td>
                            <td class="p-2 text-right">Rp. {{Number::format($d->price, locale:'id-ID')}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Ini div informasi lengkap pelanggan -->
        <div class="shadow-sm mb-8 md:mb-0 p-3 bg-white rounded-sm col-span-6 md:col-span-3 max-h-[190px]">
            <div class="flex items-center justify-between text-xs">
                <div class="flex items-center gap-1">
                    <div class="text-cyan-600">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                            class="text-cyan-700 size-4 md:size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                        </svg>


                    </div>
                    <p class="uppercase font-semibold text-slate-500">Informasi Pelanggan</p>
                </div>
            </div>
            <hr class="my-2 border border-gray-100">
            <div class="text-xs">
                <div class="mb-2">
                    <p class="font-bold text-slate-700">{{$transaction->customers->name}}</p>
                    <p class="text-slate-500">{{$transaction->customers->no_telp}}</p>
                </div>
                <div class="mb-2">
                    <p class="text-slate-500">Alamat : </p>
                    <p class="text-slate-500 font-semibold">{{$transaction->customers->address}}</p>
                </div>
                <div>
                    <button
                        class="w-full flex items-center justify-center gap-1 text-white font-semibold p-2 bg-emerald-700 rounded-sm">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 0 1-.923 1.785A5.969 5.969 0 0 0 6 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337Z" />
                        </svg>

                        Hubungi Via WhatsApp
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="text-xs fixed h-15 z-20 w-full h-[max-content] left-0 bottom-0 shadow-sm border border-gray-200 bg-white">
    <div class="flex items-center justify-center md:justify-end gap-2 h-full p-4">
        <div>
            <button onclick="printStruk()"
                class="font-semibold rounded-sm px-2 py-1 bg-slate-300 text-slate-600 flex items-center gap-1 hover:bg-slate-400">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                </svg>
                Cetak Nota
            </button>
        </div>
        <div>
            <form action="{{route('transactions.update', $transaction->id)}}" method="POST">
                @csrf
                @method('PUT')
                <button id="btn-update-progres"
                    class="font-semibold rounded-sm px-2 py-1 bg-cyan-700 text-white flex items-center gap-1 hover:bg-cyan-800"
                    type="submit">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    Update Progres
                </button>
            </form>
        </div>
    </div>

</div>

<div id="struk-cetak"
    class="print-area hidden bg-white p-4 rounded-lg shadow-md border border-gray-200 w-[320px] mx-auto font-mono text-xs">

    <!-- Header Struk -->
    <div class="text-center mb-3">
        <h2 class="text-base font-bold uppercase tracking-wider">SHOES CARE</h2>
        <p class="text-[10px] text-gray-600">Jl. Merdeka No. 10, Bandung</p>
        <p class="text-[10px] text-gray-600">WA: 0812-3456-7890</p>
    </div>

    <div class="border-b border-dashed border-gray-400 my-2"></div>

    <!-- Meta Transaksi -->
    <div class="space-y-1 mb-2">
        <div class="flex justify-between">
            <span>No. Nota:</span>
            <span class="font-bold">#{{$transaction->no_invoice}}</span>
        </div>
        <div class="flex justify-between">
            <span>Tgl Masuk:</span>
            <span>{{$transaction->created_at->format('d M, H:i')}}</span>
        </div>
        <div class="flex justify-between">
            <span>Estimasi:</span>
            <span>{{$transaction->created_at->addDays(3)->format('d M, H:i')}}</span>
        </div>
        <div class="flex justify-between">
            <span>Pelanggan:</span>
            <span class="font-bold">{{$transaction->customers->name}}</span>
        </div>
    </div>

    <div class="border-b border-dashed border-gray-400 my-2"></div>

    <!-- Detail Barang -->
    <div class="space-y-2 mb-3">
        @foreach($transaction['details'] as $detail)
        <div>
            <p class="font-bold">{{$detail->typeof_shoes}}</p>
            <div class="flex justify-between text-gray-600 pl-2">
                <span>{{$detail->services->name}}</span>
                <span>Rp {{Number::format($detail->services->price, locale:'id-ID')}}</span>
            </div>
        </div>
        @endforeach
    </div>

    <div class="border-b border-dashed border-gray-400 my-2"></div>

    <!-- Rincian Biaya -->
    <div class="space-y-1">
        <div class="flex justify-between font-bold text-sm">
            <span>TOTAL:</span>
            <span>Rp {{Number::format($transaction->total_amount, locale : 'id-ID')}}</span>
        </div>
        <div class="flex justify-between text-gray-600">
            <span>Status:</span>
            <span class="font-bold uppercase border px-1 border-gray-800">
                @if($transaction->payment_status == 'paid')
                lunas
                @else
                belum lunas
                @endif
            </span>
        </div>
    </div>

    <div class="border-b border-dashed border-gray-400 my-3"></div>

    <!-- Syarat & Catatan -->
    <div class="text-[9px] text-gray-500 text-center leading-tight space-y-1">
        <p>* Pengambilan wajib membawa nota ini.</p>
        <p>* Sepatu yang tidak diambil >30 hari di luar tanggung jawab kami.</p>
        <p class="font-bold text-gray-700 mt-2">-- Terima Kasih --</p>
    </div>

</div>

@endsection
@push('scripts')
<script>
    function printStruk() {

        const struk = document.getElementById('struk-cetak');
        struk.classList.remove('hidden');

        window.print();

        struk.classList.add('hidden');
    }
</script>
@endpush