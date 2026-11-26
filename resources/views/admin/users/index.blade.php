@extends('layouts.admin')

@section('content')
<div class="px-1 py-2 md:py-4 md:px-8">
    <div class="mb-2 md:mb-4 flex flex-col md:flex-row md:justify-between">
        <div class="">
            <p class="text-xs md:text-base text-slate-500">Menu Utama > Pengguna</p>
            <p class="text-slate-900 text-lg md:text-2xl font-semibold">Kelola Data Pengguna</p>
        </div>
        <div class="flex items-center">
            <input id="search-user" type="search" placeholder="Cari pengguna..." data-path="users"
                class="hidden input-search md:block flex-1 md:flex-0 md:w-[220px] border border-gray-300 rounded-sm py-2 px-2 mx-2">
            <button onclick="showModal('modal-users')"
                class="text-xs md:text-base cursor-pointer bg-cyan-500 rounded-sm text-white p-2 hover:bg-cyan-600">
                Tambah Pengguna
            </button>
        </div>
    </div>

    <div class="rounded-t-lg border border-gray-300 overflow-x-auto">
        <table class="text-xs md:text-base rounded-sm min-w-[700px] w-full text-center">
            <thead class="bg-cyan-700 text-white text-slate-800 font-semibold">
                <tr>
                    <th class="p-3 border-b border-gray-100">NO</th>
                    <th class="p-3 border-b border-gray-100">EMAIL</th>
                    <th class="p-3 border-b border-gray-100">ROLE</th>
                    <th class="p-3 border-b border-gray-100">ACTION</th>
                </tr>
            </thead>
            <tbody class="bg-slate-50">
                @foreach($users as $user)
                <tr>
                    <td class="p-2 border-b border-gray-100">{{$loop->iteration}}</td>
                    <td class="p-2 border-b border-gray-100">{{$user->email}}</td>
                    <td class="p-2 border-b border-gray-100">{{$user->role}}</td>
                    <td class="p-2 border-b border-gray-100">
                        <button onclick="showModal('modal-confirm-delete', '/users/{{$user->id}}')"
                            class="cursor-pointer text-red-500">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-4 md:size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                        </button>
                        <button onclick="showModal('modal-users', '/users/{{$user->id}}', this)"
                            data-email="{{$user->email}}" data-role="{{$user->role}}"
                            class="cursor-pointer text-yellow-500">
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

@include('admin.users.modal')
@include('components.confirm-delete')
@endsection
@push('scripts')
<script>
function renderTable(data) {
    const tobdy = document.querySelector('tbody')
    tobdy.innerHTML = ""

    data.forEach((d, i) => {
        tobdy.innerHTML += `
                <tr>
                    <td class="p-2 border-b border-gray-100">${i+1}</td>
                    <td class="p-2 border-b border-gray-100">${d.email}</td>
                    <td class="p-2 border-b border-gray-100">${d.role}</td>
                    <td class="p-2 border-b border-gray-100">
                        <button onclick="showModal('modal-confirm-delete', '/users/${d.id}')"
                            class="cursor-pointer text-red-500">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-4 md:size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                        </button>
                        <button onclick="showModal('modal-users', '/users/${d.id}', this)"
                            data-email="${d.email}" data-role="${d.role}"
                            class="cursor-pointer text-yellow-500">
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


function renderTableCustomer(data) {
    const tbody = document.querySelector('#search-result')
    tbody.innerHTML = ""

    if (data.length == 0) {
        tbody.innerHTML = `
            <tr>
                    <td colspan="4" class="p-2 border border-gray-200 text-center text-sm text-slate-500">Data Tidak Ditemukan</td>                   
             </tr>    
        `
    }

    data.forEach((d, i) => {
        if (d.user_id == null) {
            tbody.innerHTML += ` 
                         <tr>
                                        <td class="p-2 border border-gray-200">${i + 1}</td>
                                        <td class="p-2 border border-gray-200">${d.name}</td>
                                        <td class="p-2 border border-gray-200">${d.no_telp}</td>
                                        <td class="p-2 border border-gray-200">
                                            <input type="radio" name="selected_customer" value="${d.id}">
                                        </td>
                                    </tr>    
                `
        }
    });
}

addEventOnSearchInput(renderTable, "search-user")
addEventOnSearchInput(renderTableCustomer, "search-customer")
</script>
@endpush