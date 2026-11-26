<div id="modal-users" class="modal hidden fixed inset-0 z-[999] flex items-center justify-center bg-slate-900/30 p-4">

    <div class="w-full max-w-[560px] overflow-hidden rounded-md border border-gray-300 bg-white shadow-xl">

        <div class="flex items-center justify-between border-b border-gray-200 px-3 py-2 md:px-6 md:py-4">
            <div>
                <h2 class="text-xs md:text-xl font-semibold text-slate-800">
                    Tambah Pengguna
                </h2>
            </div>

            <button onclick="showModal('modal-users')" type="button"
                class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full text-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                aria-label="Tutup">
                &times;
            </button>
        </div>

        <div class="px-3 py-2 md:px-6 md:py-5">
            <form action="{{route('users.store')}}" method="POST" id="crud-form">
                @csrf
                @method('POST')
                <div class="mb-4">
                    <label class="mb-2 block text-xs md:text-base font-medium text-slate-700" for="email">
                        Email <span class="text-red-500">*</span>
                    </label>

                    <input id="email" name="email" type="email" placeholder="Masukkan email" autocomplete="off"
                        class="form-control w-full rounded-md border border-slate-300 px-4 py-2.5 text-xs md:text-base text-slate-700 placeholder-slate-400 outline-none transition focus:border-cyan-500 focus:ring-2 focus:ring-cyan-100">
                    <p class="text-red-300 text-sm mt-1"></p>
                </div>

                <div class="mb-4">
                    <label class="mb-2 block text-xs md:text-base font-medium text-slate-700" for="role">
                        Role <span class="text-red-500">*</span>
                    </label>

                    <select class="form-control text-xs md:text-base w-full border border-gray-400 rounded-sm p-2"
                        name="role">
                        <option value="#">Pilih role</option>
                        <option value="staff">staff</option>
                        <option value="customer">customer</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="mb-2 block text-xs md:text-base font-medium text-slate-700" for="password">
                        Password <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <input id="password" name="password" type="password" placeholder="Masukkan password"
                            autocomplete="new-password"
                            class="w-full rounded-md border border-slate-300 px-4 py-2.5 pr-12 text-xs md:text-base text-slate-700 placeholder-slate-400 outline-none transition focus:border-cyan-500 focus:ring-2 focus:ring-cyan-100">

                        <button type="button"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                            aria-label="Tampilkan password">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </button>
                    </div>
                    <p class="text-red-300 text-sm mt-1"></p>
                </div>


                <div class="mb-4">
                    <label class="mb-2 block text-xs md:text-base font-medium text-slate-700" for="email">
                        Tautkan <span class="text-red-500">*</span>
                    </label>

                    <input id="search-customer" data-path="customers" name="search-customer" type="search"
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

                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-4">

                    <button onclick="showModal('modal-users')" type="button"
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