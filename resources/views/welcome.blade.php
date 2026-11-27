<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-[#FDFDFC] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
        <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6">
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="inline-block px-5 py-1.5 border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] rounded-sm text-sm leading-normal"
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-block px-5 py-1.5 text-[#1b1b18] border border-transparent hover:border-[#19140035] rounded-sm text-sm leading-normal"
                        >
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-block px-5 py-1.5 border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] rounded-sm text-sm leading-normal">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow">
            <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row">
                <!-- Panel Kiri: Informasi & Tombol Masuk -->
                <div class="text-[13px] leading-[20px] flex-1 p-6 pb-12 lg:p-20 bg-white shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] rounded-es-lg rounded-ee-lg lg:rounded-ss-lg lg:rounded-ee-none flex flex-col justify-center">
                    <h1 class="mb-1 font-semibold text-lg text-[#1b1b18]">LaundryKu</h1>
                    <p class="mb-4 text-[#706f6c]">
                        Sistem pemesanan dan manajemen laundry. Silakan login atau daftar akun untuk mulai memesan layanan.
                    </p>
                    <ul class="flex flex-col mb-4 lg:mb-6">
                        <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] before:top-1/2 before:bottom-0 before:left-[0.4rem] before:absolute">
                            <span class="relative py-1 bg-white">
                                <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border border-[#e3e3e0]">
                                    <span class="rounded-full bg-[#dbdbd7] w-1.5 h-1.5"></span>
                                </span>
                            </span>
                            <span>
                                Pilih layanan Reguler, Ekspress, atau Superkilat setelah masuk
                            </span>
                        </li>
                        <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] before:bottom-1/2 before:top-0 before:left-[0.4rem] before:absolute">
                            <span class="relative py-1 bg-white">
                                <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border border-[#e3e3e0]">
                                    <span class="rounded-full bg-[#dbdbd7] w-1.5 h-1.5"></span>
                                </span>
                            </span>
                            <span>
                                Pantau status cucian (Pending, Diproses, Selesai) secara real-time
                            </span>
                        </li>
                    </ul>
                    <ul class="flex gap-3 text-sm leading-normal">
                        <li>
                            <a href="{{ route('login') }}" class="inline-block hover:bg-black hover:border-black px-5 py-1.5 bg-[#1b1b18] rounded-sm border border-black text-white text-sm leading-normal">
                                Masuk Sekarang
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Panel Kanan: Logo Laravel Asli -->
                <div class="bg-[#fff2f2] relative lg:-ml-px -mb-px lg:mb-0 rounded-t-lg lg:rounded-t-none lg:rounded-r-lg aspect-[335/376] lg:aspect-auto w-full lg:w-[438px] shrink-0 overflow-hidden flex items-center justify-center p-10 shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)]">
                    <svg class="w-full max-w-[260px] text-[#F53003]" viewBox="0 0 438 104" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.2036 -3H0V102.197H49.5189V86.7187H17.2036V-3Z" fill="currentColor"/>
                        <path d="M110.256 41.6337C108.061 38.1275 104.945 35.3731 100.905 33.3681C96.8668 31.3647 92.8016 30.3618 88.7131 30.3618C83.4247 30.3618 78.5885 31.3389 74.201 33.2923C69.8111 35.2456 66.0474 37.928 62.9059 41.3333C59.7643 44.7401 57.3198 48.6726 55.5754 53.1293C53.8287 57.589 52.9572 62.274 52.9572 67.1813C52.9572 72.1925 53.8287 76.8995 55.5754 81.3069C57.3191 85.7173 59.7636 89.6241 62.9059 93.0293C66.0474 96.4361 69.8119 99.1155 74.201 101.069C78.5885 103.022 83.4247 103.999 88.7131 103.999C92.8016 103.999 96.8668 102.997 100.905 100.994C104.945 98.9911 108.061 96.2359 110.256 92.7282V102.195H126.716V32.1642H110.256V41.6337ZM108.76 75.5964C107.762 78.2012 106.341 80.5063 104.497 82.5082C102.651 84.5138 100.431 86.0913 97.8384 87.2435C95.2441 88.3979 92.3519 88.9721 89.1604 88.9721C85.9689 88.9721 83.0767 88.3979 80.4839 87.2435C77.8896 86.0913 75.671 84.5138 73.827 82.5082C71.9814 80.5063 70.5594 78.2012 69.5633 75.5964C68.5649 72.9939 68.0672 70.1886 68.0672 67.1813C68.0672 64.1763 68.5649 61.3718 69.5633 58.7669C70.5594 56.1644 71.9814 53.8593 73.827 51.8551C75.671 49.8525 77.8896 48.2735 80.4839 47.1205C83.0767 45.9691 85.9689 45.3919 89.1604 45.3919C92.3519 45.3919 95.2441 45.9691 97.8384 47.1205C100.431 48.2735 102.651 49.8525 104.497 51.8551C106.341 53.8593 107.762 56.1644 108.76 58.7669C109.757 61.3718 110.256 64.1763 110.256 67.1813C110.256 70.1886 109.757 72.9939 108.76 75.5964Z" fill="currentColor"/>
                        <path d="M136.364 102.195H152.824V58.6502C152.824 53.972 154.093 50.3357 156.631 47.7414C159.168 45.1471 162.826 43.8492 167.605 43.8492C168.799 43.8492 169.923 43.9242 170.977 44.0744C172.03 44.2245 173.153 44.4501 174.349 44.7504V30.3618C173.45 30.2617 172.628 30.1867 171.881 30.1366C171.132 30.0866 170.359 30.0615 169.563 30.0615C165.673 30.0615 162.357 30.7854 159.615 32.2315C156.872 33.6791 154.604 35.8505 152.824 38.7459V32.1642H136.364V102.195Z" fill="currentColor"/>
                        <path d="M235.125 41.6337C232.931 38.1275 229.814 35.3731 225.774 33.3681C221.736 31.3647 217.671 30.3618 213.582 30.3618C208.294 30.3618 203.457 31.3389 199.07 33.2923C194.68 35.2456 190.916 37.928 187.775 41.3333C184.633 44.7401 182.189 48.6726 180.444 53.1293C178.698 57.589 177.826 62.274 177.826 67.1813C177.826 72.1925 178.698 76.8995 180.444 81.3069C182.188 85.7173 184.633 89.6241 187.775 93.0293C190.916 96.4361 194.681 99.1155 199.07 101.069C203.457 103.022 208.294 103.999 213.582 103.999C217.671 103.999 221.736 102.997 225.774 100.994C229.814 98.9911 232.931 96.2359 235.125 92.7282V102.195H251.585V32.1642H235.125V41.6337ZM233.629 75.5964C232.631 78.2012 231.21 80.5063 229.366 82.5082C227.52 84.5138 225.3 86.0913 222.707 87.2435C220.113 88.3979 217.221 88.9721 214.029 88.9721C210.838 88.9721 207.946 88.3979 205.353 87.2435C202.759 86.0913 200.54 84.5138 198.696 82.5082C196.85 80.5063 195.428 78.2012 194.432 75.5964C193.434 72.9939 192.936 70.1886 192.936 67.1813C192.936 64.1763 193.434 61.3718 194.432 58.7669C195.428 56.1644 196.85 53.8593 198.696 51.8551C200.54 49.8525 202.759 48.2735 205.353 47.1205C207.946 45.9691 210.838 45.3919 214.029 45.3919C217.221 45.3919 220.113 45.9691 222.707 47.1205C225.3 48.2735 227.52 49.8525 229.366 51.8551C231.21 53.8593 232.631 56.1644 233.629 58.7669C234.626 61.3718 235.125 64.1763 235.125 67.1813C235.125 70.1886 234.626 72.9939 233.629 75.5964Z" fill="currentColor"/>
                        <path d="M294.072 84.8834L275.349 32.1642H257.691L284.748 102.195H303.396L330.453 32.1642H312.796L294.072 84.8834Z" fill="currentColor"/>
                        <path d="M366.85 30.3618C346.634 30.3618 331.491 46.5197 331.491 67.1813C331.491 89.2073 345.984 103.999 368.347 103.999C381.462 103.999 390.69 98.7829 398.268 89.5892L386.663 80.5256C382.393 85.7749 376.434 89.381 368.198 89.381C356.717 89.381 348.299 81.2804 347.196 70.8226H401.298C401.497 69.2591 401.596 67.8526 401.596 66.602C401.596 46.3119 387.90