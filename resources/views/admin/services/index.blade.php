@extends('layouts.admin')

@section('content')
<div class="px-1 py-2 md:py-4 md:px-8">
    <div class="mb-2 md:mb-4 flex flex-col md:flex-row md:justify-between">
        <div class="">
            <p class="text-xs md:text-base text-slate-500">Master Data > Layanan</p>
            <p class="text-lg md:text-2xl text-slate-900  font-semibold">Kelola Data Layanan</p>
        </div>
        <div class="flex items-center">
            <input id="search-service" data-path="services" type="search" placeholder="Cari Layanan..."
                class="hidden input-search md:block flex-1 md:flex-0 md:w-[220px] border border-gray-300 rounded-sm py-2 px-2 mx-2">
            <button onclick="showModal('modal-layanan')"
                class="text-xs md:text-base cursor-pointer bg-cyan-500 rounded-sm text-white p-2 hover:bg-cyan-600">
                Tambah Layanan
            </button>
        </div>
    </div>

    <div class="rounded-t-lg border border-gray-300 overflow-x-auto">
        <table id="table-service" class="text-xs md:text-base rounded-sm min-w-[700px] w-full text-center">
            <thead class="bg-cyan-700 text-white text-slate-800 font-semibold text-sm">
                <tr>
                    <th class="p-3 border-b border-gray-100">NO</th>
                    <th class="p-3 border-b border-gray-100">NAME</th>
                    <th class="p-3 border-b border-gray-100">HARGA</th>
                    <th class="p-3 border-b border-gray-100">THUMBNAIL</th>
                    <th class="p-3 border-b border-gray-100">DESKRIPSI</th>
                    <th class="p-3 border-b border-gray-100">AKSI</th>
                </tr>
            </thead>
            <tbody class="bg-slate-50">
                @foreach($services as $service)
                <tr>
                    <td class="p-1 border-b border-gray-200">{{$loop->iteration}}</td>
                    <td class="p-1 border-b border-gray-200">{{$service->name}}</td>
                    <td class="p-1 border-b border-gray-200">Rp. {{Number::format($service->price, locale:'idn')}}</td>
                    <td class="p-1 border-b border-gray-200">
                        @if($service->thumbnail != null)
                        <div class="flex justify-center">
                            <img class="w-10 rounded-lg" src="{{asset('storage/'. $service->thumbnail)}}"
                                alt="thumbnail">
                        </div>
                        @else
                        Tidak ada
                        @endif
                    </td>
                    <td class="p-1 border-b border-gray-200">
                        <textarea class="w-full max-h-[50px] border border-gray-200 rounded-sm p-2" name="#" id=""
                            readonly>{{$service->description}}</textarea>
                    </td>
                    <td class="p-1 border-b border-gray-200">
                        <button onclick="showModal('modal-confirm-delete', '/services/{{$service->id}}')"
                            class="cursor-pointer text-red-500">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-4 md:size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                        </button>
                        <button onclick="showModal('modal-layanan', '/services/{{$service->id}}', this)"
                            data-id="{{$service->id}}" data-name="{{$service->name}}" data-price="{{$service->price}}"
                            data-description="{{$service->description}}" class="cursor-pointer text-yellow-500">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-4 md:size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>

                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@include('admin.services.modal')

@include('components.confirm-delete')
@endsection
@push('scripts')
<script>
function renderTable(data) {
    const tbody = document.querySelector('tbody')
    tbody.innerHTML = ""

    data.forEach((d, i) => {
        tbody.innerHTML += `
                 <tr>
                    <td class="p-1 border-b border-gray-200">${i + 1}</td>
                    <td class="p-1 border-b border-gray-200">${d.name}</td>
                    <td class="p-1 border-b border-gray-200">Rp. ${d.price}</td>
                    <td class="p-1 border-b border-gray-200">null</td>
                    <td class="p-1 border-b border-gray-200">
                        <textarea class="w-full max-h-[50px] border border-gray-200 rounded-sm p-2" name="#" id=""
                            readonly>${d.description}</textarea>
                    </td>
                    <td class="p-1 border-b border-gray-200">
                        <button onclick="showModal('modal-confirm-delete', '/services/${d.id}')"
                            class="cursor-pointer text-red-500">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-4 md:size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                        </button>
                        <button onclick="showModal('modal-layanan', '/services/${d.id}', this)"
                            data-id="${d.id}" data-name="${d.name}" data-price="${d.price}"
                            data-description="${d.description}" class="cursor-pointer text-yellow-500">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-4 md:size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>

                        </button>
                    </td>
                </tr>
            `
    });
}

addEventOnSearchInput(renderTable, "search-service")
</script>
@endpush