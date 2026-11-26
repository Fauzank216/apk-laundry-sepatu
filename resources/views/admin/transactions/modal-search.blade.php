<div id="modal-search-customer"
    class="modal hidden fixed inset-0 z-[999] flex items-center justify-center bg-slate-900/30 p-4">
    <div
        class="w-full animate-modal max-w-[560px] overflow-hidden rounded-md border border-gray-300 bg-white shadow-xl">

        <div class="flex items-center  justify-between border-b border-gray-200 px-3 py-2 md:px-6 md:py-4">
            <div>
                <h2 class="text-xs md:text-xl font-semibold text-slate-800">
                    Cari Pelanggan
                </h2>
            </div>

            <button onclick="showModal('modal-search-customer')" type="button"
                class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full text-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                aria-label="Tutup">
                &times;
            </button>

        </div>

        <div class="px-3 py-2 md:px-6 md:py-3">
            <div class="">
                <div class="text-red-500"></div>
                <div>
                    <input id="search-customer" name="search-customer" type="search"
                        placeholder="Masukkan identitas pelanggan..." autocomplete="off"
                        class="text-xs md:text-base form-control w-full rounded-md border border-slate-300 px-4 py-2.5 text-xs md:text-base text-slate-700 placeholder-slate-400 outline-none transition focus:border-cyan-500 focus:ring-2 focus:ring-cyan-100">
                    <div class="mt-2 w-full shadow-sm bg-white">
                        <table class="text-xs md:text-base w-full text-center border border-gray-200">
                            <thead>
                                <tr>
                                    <th class="p-2 border border-gray-200">#</th>
                                    <th class="p-2 border border-gray-200">Nama</th>
                                    <th class="p-2 border border-gray-200">No telp</th>
                                    <th class="p-2 border border-gray-200">Pilih</th>
                                </tr>
                            </thead>
                            <tbody id="search-result">
                                <!-- <tr>
                                    <td class="p-2 border border-gray-200">1</td>
                                    <td class="p-2 border border-gray-200">Fauzan</td>
                                    <td class="p-2 border border-gray-200">08978887338</td>
                                    <td class="p-2 border border-gray-200">
                                        <input type="checkbox">
                                    </td>
                                </tr> -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="mt-2 flex items-center justify-end gap-3 border-t border-gray-200 pt-4">

                <button onclick="showModal('modal-search-customer')" type="button"
                    class="cursor-pointer rounded-md border border-slate-300 bg-white px-5 py-2.5 text-xs md:text-base font-semibold text-slate-600 transition hover:bg-slate-50">
                    Batal
                </button>
                <button id="btn-search" type="button"
                    class="rounded-md bg-cyan-700 px-5 py-2.5 text-xs md:text-base font-semibold text-white transition hover:bg-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-300">
                    Ok
                </button>
            </div>

        </div>
    </div>

</div>