<div id="modal-transaction-success"
    class="modal hidden  fixed inset-0 z-[999] flex items-center justify-center bg-slate-900/40 p-4">
    <div
        class="w-full animate-modal max-w-sm max-h-[90vh] overflow-y-auto bg-white rounded-xl p-5 sm:p-6 space-y-4 sm:space-y-5 border border-slate-100 my-auto">

        <div class="text-center pt-1 space-y-1.5">
            <div
                class="inline-flex items-center justify-center w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-emerald-50 text-emerald-500 mb-3 ring-8 ring-emerald-50/50">
                <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="none" stroke="currentColor" stroke-width="2.5"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                </svg>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">Pesanan Berhasil!</h1>
            <p class="text-xs sm:text-sm text-slate-500">Pesanan kamu sudah kami terima dan siap dirawat.</p>
        </div>

        <div
            class="flex items-center justify-between bg-slate-50 p-3.5 sm:p-4 rounded-2xl border border-dashed border-slate-400 text-xs">
            <div>
                <span class="text-slate-400 block font-medium text-[10px] sm:text-xs">NO. INVOICE</span>
                <span class="font-bold text-slate-700 text-xs sm:text-sm" id="transaction-invoice"></span>
            </div>
            <div class="text-right">
                <span class="text-slate-400 block font-medium text-[10px] sm:text-xs">TANGGAL</span>
                <span class="font-semibold text-slate-700 text-xs sm:text-sm" id="transaction-date"></span>
            </div>
        </div>

        <div class="space-y-1.5">
            <div class="grid grid-cols-2 gap-2.5 mb-2">
                <button
                    class="w-full py-3 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-sm font-semibold text-xs transition flex items-center justify-center gap-1.5 active:scale-95">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span>Unduh Struk</span>
                </button>
                <button
                    class="w-full py-3 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-sm font-semibold text-xs transition flex items-center justify-center gap-1.5 active:scale-95">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7.217 10.907a2.25 2.25 0 100 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186l9.566-5.314m-9.566 7.5l9.566 5.314" />
                    </svg>
                    <span>Bagikan</span>
                </button>
            </div>

            <button onclick="showModal('modal-transaction-success')"
                class="w-full py-3.5 px-4 bg-cyan-700 hover:bg-cyan-800 text-white rounded-sm font-bold text-xs tracking-wide shadow-lg shadow-cyan-600/20 transition active:scale-95">
                Selesai
            </button>
        </div>

    </div>
</div>