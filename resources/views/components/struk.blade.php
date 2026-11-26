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
            <span id="no_invoice" class="font-bold"></span>
        </div>
        <div class="flex justify-between">
            <span>Tgl Masuk:</span>
            <span id="created_at"></span>
        </div>
        <div class="flex justify-between">
            <span>Estimasi:</span>
            <span id="estimasi"></span>
        </div>
        <div class="flex justify-between">
            <span>Pelanggan:</span>
            <span id="customer" class="font-bold"></span>
        </div>
    </div>

    <div class="border-b border-dashed border-gray-400 my-2"></div>

    <!-- Detail Barang -->
    <div class="space-y-2 mb-3" id="detail">

        <div>
            <p class="font-bold"></p>
            <div class="flex justify-between text-gray-600 pl-2">
                <span></span>
                <span></span>
            </div>
        </div>
    </div>

    <div class="border-b border-dashed border-gray-400 my-2"></div>

    <!-- Rincian Biaya -->
    <div class="space-y-1">
        <div class="flex justify-between font-bold text-sm">
            <span>TOTAL:</span>
            <span id="total"></span>
        </div>
        <div class="flex justify-between text-gray-600">
            <span>Status:</span>
            <span id="status" class="font-bold uppercase border px-1 border-gray-800"></span>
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
@push('scripts')
<script>
function printStruk(data = null) {
    const struk = document.getElementById('struk-cetak');

    const jsonData = JSON.parse(data)

    console.log(jsonData)

    document.getElementById("no_invoice").textContent = `#${jsonData.no_invoice}`
    document.getElementById("created_at").textContent = `${jsonData.created_at}`
    document.getElementById("estimasi").textContent = `02-02-2026`
    document.getElementById("customer").textContent = `${jsonData.customers.name}`
    document.getElementById("total").textContent = `Rp. ${jsonData.total_amount}`
    document.getElementById("status").textContent = `${jsonData.status == "paid" ? "lunas" : "Belum Lunas"}`
    document.getElementById("detail").innerHTML = ""
    jsonData.details.forEach(d => {
        document.getElementById("detail").innerHTML += `
                <div>
                     <p class="font-bold">${d.typeof_shoes}</p>
                    <div class="flex justify-between text-gray-600 pl-2">
                        <span>${d.services.name}</span>
                        <span>Rp ${d.services.price}</span>
                    </div>
                 </div>
            `
    });

    struk.classList.remove('hidden');

    window.print();

    struk.classList.add('hidden');
}
</script>
@endpush