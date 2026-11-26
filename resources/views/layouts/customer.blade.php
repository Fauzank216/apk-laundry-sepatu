<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <nav class="sticky top-0 z-40 border-b border-slate-100 bg-white/95 backdrop-blur px-4 py-2">
        <div class="flex items-center justify-evenly ">
            <div class="flex gap-2 items-center">
                <div
                    class="w-10 h-10 rounded-lg bg-cyan-700 text-cyan-100 font-bold flex items-center justify-center shrink-0">
                    AL
                </div>
                <p class="font-semibold text-slate-700">APP LAUNDRY</p>
            </div>
            <div>
                <div class="flex gap-2 text-slate-500">
                    <div class="font-semibold bg-white text-cyan-700 px-6 py-2">
                        <a href="#home">Beranda</a>
                    </div>
                    <div class="px-6 py-2">
                        <a href="#promo">Promo</a>
                    </div>
                    <div class="px-6 py-2">
                        <a href="#laundry-services">Layanan</a>
                    </div>
                    <div class="px-6 py-2">
                        <a href="#order-form">Pesan</a>
                    </div>
                    <div class="px-6 py-2">
                        <a href="{{route('transactions.history')}}">Riwayat</a>
                    </div>
                </div>
            </div>
            <div>
                @if(Auth::user())
                <div class="flex items-center justify-center gap-3">
                    <div>
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                            class="size-8 text-slate-500 hover:cursor-pointer hover:text-cyan-700">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                    </div>
                    <div>
                        <a href="{{route('profile')}}">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-8 text-slate-500 hover:cursor-pointer hover:text-cyan-700">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </a>

                    </div>


                    <form action="{{route('auth.logout')}}" method="POST">
                        @csrf
                        <button type="submit"
                            class="text-sm flex w-full items-center gap-4 text-slate-700 block py-2 px-4 hover:text-cyan-600 border border-transparent hover:border-cyan-700 hover:bg-cyan-50 rounded-sm">
                            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                            </svg>
                            Logout
                        </button>
                    </form>

                </div>
                @else
                <button class="py-2 px-6 bg-cyan-700 text-white font-semibold rounded-sm">
                    <a href="/login">Masuk</a>
                </button>
                @endif
            </div>
        </div>
    </nav>
    <main>
        @yield('content')
    </main>
    @stack('scripts')
</body>

</html>