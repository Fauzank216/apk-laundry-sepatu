@extends('layouts.admin')

@section('content')
<div class="px-1 py-2 md:py-4 md:px-8">
    <div class="mb-2 md:mb-4 flex flex-col md:flex-row md:justify-between">
        <div class="">

        </div>
        <div class="flex items-center"></div>
    </div>
    <div class="flex flex-wrap items-center gap-3 my-4">
        <div class="flex-1 min-w-[220px]"></div>

        <div>
            <input
                class="text-xs md:text-base border border-gray-300 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-sm px-4 py-2 transition-colors"
                type="date" name="startFrom" id="startFrom">
        </div>

        <div>
            <input
                class="text-xs md:text-base border border-gray-300 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-sm px-4 py-2 transition-colors"
                type="date" name="endAt" id="endAt">
        </div>

        <div>
            <button id="btn-aply" type="button"
                class="text-xs md:text-base border border-gray-300 bg-cyan-50 hover:bg-cyan-100 text-gray-700 rounded-sm px-4 py-2 transition-colors">
                Terapkan
            </button>
        </div>

        <div>
            <button type="button"
                class="text-xs md:text-base border border-gray-300 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-sm px-4 py-2 transition-colors">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                </svg>

            </button>
        </div>
    </div>
    <div class="print-area rounded-t-lg border border-gray-300 overflow-x-auto">
        <table class="text-xs rounded-sm min-w-[700px] w-full text-center">
            <thead class="bg-cyan-700 text-white text-slate-800 font-semibold">
                <tr class="border-b border-slate-200 font-semibold uppercase">
                    <th class="px-3 py-2.5">No</th>
                    <th class="px-3 py-2.5">Tanggal</th>
                    <th class="px-3 py-2.5">Kode</th>
                    <th class="px-3 py-2.5">Pelanggan</th>
                    <th class="px-3 py-2.5">Layanan / Item</th>
                    <th class="px-3 py-2.5">Metode</th>
                    <th class="px-3 py-2.5 text-right">Subtotal</th>
                    <th class="px-3 py-2.5 text-right">Diskon</th>
                    <th class="px-3 py-2.5 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="bg-slate-50">
                @foreach($transactions as $transaction)
                <tr>
                    <td class="px-3 py-2.5">{{$loop->iteration}}</td>
                    <td class="whitespace-nowrap px-3 py-2.5">{{$transaction->created_at->format('d, M Y')}}</td>
                    <td class="whitespace-nowrap px-3 py-2.5 font-medium text-slate-900">
                        TRX-{{$transaction->no_invoice}}</td>
                    <td class="px-3 py-2.5">{{$transaction->customers->name}}</td>
                    <td class="px-3 py-2.5">Deep Cleaning (1 psg)</td>
                    <td class="px-3 py-2.5">{{$transaction->payment_method}}</td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-right">Rp {{$transaction->total_amount}}</td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-right">Rp 0</td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-right font-semibold text-slate-900">Rp
                        {{$transaction->total_amount}}
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-slate-300 bg-slate-50 font-bold text-slate-900">
                    <td colspan="6" class="px-3 py-2.5 text-right text-[11px] uppercase text-slate-600">
                        Total Keseluruhan
                    </td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-right">Rp 785.000</td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-right">Rp 85.000</td>
                    <td class="whitespace-nowrap px-3 py-2.5 text-right text-[#0b6b78]">Rp 700.000</td>
                </tr>
            </tfoot>
        </table>
    </div>

</div>
@endsection

@push('scripts')
<script>
    const btnAply = document.getElementById('btn-aply')

    btnAply.addEventListener('click', async function() {
        printArea()
    })

    function printReport() {
        const printArea = document.getElementById('print-area')
        window.print(printArea)
    }
</script>
@endpush