<div id="modal-pelanggan"
    class="modal hidden fixed inset-0 z-[999] flex items-center justify-center bg-slate-900/30 p-4">

    <div class="w-full max-w-[560px] overflow-hidden rounded-md border border-gray-300 bg-white shadow-xl">

        <div class="flex items-center justify-between border-b border-gray-200 px-3 py-2 md:px-6 md:py-4">
            <div>
                <h2 class="text-xs md:text-xl font-semibold text-slate-800">
                    Tambah Pelanggan
                </h2>
            </div>

            <button onclick="showModal('modal-pelanggan')" type="button"
                class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full text-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                aria-label="Tutup">
                &times;
            </button>
        </div>

        <div class="px-3 py-2 md:px-6 md:py-5">
            <form action="{{route('customers.store')}}" method="POST" id="crud-form">
                @csrf
                @method('POST')
                <div class="mb-4">
                    <label class="mb-2 block text-xs md:text-base font-medium text-slate-700" for="name">
                        Nama <span class="text-red-500">*</span>
                    </label>

                    <input id="name" name="name" type="text" placeholder="Masukkan nama Anda" autocomplete="off"
                        class="form-control w-full rounded-md border border-slate-300 px-4 py-2.5 text-xs md:text-base text-slate-700 placeholder-slate-400 outline-none transition focus:border-cyan-500 focus:ring-2 focus:ring-cyan-100">
                </div>

                <div class="mb-5">
                    <label class="mb-2 block text-xs md:text-base font-medium text-slate-700" for="no_telp">
                        No. Telepon <span class="text-red-500">*</span>
                    </label>

                    <input id="no_telp" name="no_telp" type="tel" placeholder="Masukkan nomor telepon"
                        autocomplete="off"
                        class="form-control w-full rounded-md border border-slate-300 px-4 py-2.5 text-xs md:text-base text-slate-700 placeholder-slate-400 outline-none transition focus:border-cyan-500 focus:ring-2 focus:ring-cyan-100">
                </div>


                <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-4">

                    <button onclick="showModal('modal-pelanggan')" type="button"
                        class="cursor-pointer rounded-md border border-slate-300 bg-white px-5 py-2.5 text-xs md:text-base font-semibold text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </button>

                    <button type="submit"
                        class="rounded-md bg-cyan-700 px-5 py-2.5 text-xs md:text-base font-semibold text-white transition hover:bg-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-300">
                        Simpan
                    </button>

                </div>

            </form>
        </div>
    </div>
</div>