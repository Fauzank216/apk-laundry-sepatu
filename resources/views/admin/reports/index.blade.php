@extends('layouts.admin')

@section('content')
<div class="px-1 py-2 md:py-4 md:px-8">
    <div class="mb-2 md:mb-4 flex flex-col md:flex-row md:justify-between">
        <div class="">
            <p class="text-xs md:text-base text-slate-500">Audit > Laporan Keuangan</p>
            <p class="text-lg md:text-2xl text-slate-900  font-semibold">Kelola Keuangan</p>
        </div>
        <div class="flex items-center">
            <input id="filter" type="text"
                class="bg-white input-search md:block flex-1 md:flex-0 md:w-[220px] border border-gray-300 rounded-sm py-2 px-2 mx-2"
                placeholder="Masukan Tahun">
            <button id="aply-btn" class="bg-white p-2 mx-1 rounded-sm border border-gray-300">Terapkan</button>
            <a id="unduh-btn" href="{{route('report.unduh')}}"
                class="bg-red-400 text-white mx-1 p-2 rounded-sm border border-gray-300">Unduh</a>
        </div>
    </div>

    <div class="rounded-t-lg border border-gray-300 overflow-x-auto">
        <table id="table-service" class="text-xs md:text-base rounded-sm min-w-[700px] w-full text-center">
            <thead class="bg-cyan-700 text-white text-slate-800 font-semibold text-sm">
                <tr>
                    <th class="uppercase p-3 border-b border-gray-100">Periode</th>
                    <th class="uppercase p-3 border-b border-gray-100">Total Sepatu</th>
                    <th class="uppercase p-3 border-b border-gray-100">Total Transaksi</th>
                    <th class="uppercase p-3 border-b border-gray-100">Pendapatan</th>
                    <th class="p-3 border-b border-gray-100">AKSI</th>
                </tr>
            </thead>
            <tbody id="report-table" class="bg-slate-50">

                @forelse($transactions as $transaction)
                <tr>
                    <td class="p-1 border-b border-gray-200">{{$months[$transaction->periode]}}, {{$transaction->year}}
                    </td>
                    <td class="p-1 border-b border-gray-200">{{$transaction->total_shoes}} Pasang</td>
                    <td class="p-1 border-b border-gray-200">{{$transaction->total_transaction}}</td>
                    <td class="p-1 border-b border-gray-200">Rp. {{number_format($transaction->income, 0, ',', '.')}}
                    </td>
                    <td class="p-1 border-b border-gray-200">
                        <button class="cursor-pointer text-white bg-red-400 rounded-sm p-1">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>

                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-1 text-center text-sm text-slate-400 border-b border-gray-200">Belum ada
                        data transaksi</td>

                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
let months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober",
    "November", "Desember"
];

function renderTable(data) {
    const tbody = document.getElementById('report-table')
    tbody.innerHTML = ""
    data.forEach(d => {
        tbody.innerHTML += `
                <tr>
                    <td class="p-1 border-b border-gray-200">${months[d.periode]}, ${d.year}</td>
                    <td class="p-1 border-b border-gray-200">${d.total_shoes} Pasang</td>
                    <td class="p-1 border-b border-gray-200">${d.total_transaction}</td>
                    <td class="p-1 border-b border-gray-200">Rp. ${d.income}</td>
                    <td class="p-1 border-b border-gray-200">
                        <button class="cursor-pointer text-white bg-red-400 rounded-sm p-1">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>

                        </button>
                    </td>
                </tr>
            `
    });
}

const aplyBtn = document.getElementById('aply-btn')
const unduhBtn = document.getElementById('unduh-btn')
const inputYear = document.getElementById('filter')

aplyBtn.addEventListener('click', async function() {
    let result = await getData(`report?year=${inputYear.value}`)
    let data = result.data
    renderTable(data)
    unduhBtn.href = `report/unduh?year=${inputYear.value}`
})
</script>
@endpush