<!DOCTYPE html>
<html lang="id" data-theme="light"> <!-- Anda bisa mengganti tema default daisyUI di sini -->

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Sistem Kelulusan' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen font-sans antialiased bg-base-200/50 dark:bg-base-200">

    {{-- Navbar (Hanya terlihat di perangkat Mobile jika user login) --}}
    @auth
        <x-nav sticky class="lg:hidden">
            <x-app-brand name="Admin SMK" />
            <x-slot:actions>
                <label for="main-drawer" class="lg:hidden mr-3">
                    <x-icon name="o-bars-3" class="cursor-pointer" />
                </label>
            </x-slot:actions>
        </x-nav>
    @endauth

    {{-- Main Layout --}}
    <x-main with-nav full-width>

        {{-- Sidebar (Hanya tampil jika user login) --}}
        @auth
            <x-slot:sidebar drawer="main-drawer" collapsible class="bg-base-100 lg:bg-inherit border-r border-base-300">
                <x-brand name="Admin SMK" class="p-5 pt-3 mb-4" />

                <x-menu activate-by-route>
                    <x-menu-item title="Data Siswa" icon="o-users" link="{{ route('admin.dashboard') }}" />

                    <x-menu-separator />

                    <!-- Form logout bawaan breeze/laravel -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-menu-item title="Keluar" icon="o-arrow-right-on-rectangle"
                            onclick="event.preventDefault(); this.closest('form').submit();" />
                    </form>
                </x-menu>
            </x-slot:sidebar>
        @endauth

        {{-- Main Content --}}
        <x-slot:content>
            {{ $slot }}
        </x-slot:content>
    </x-main>

</body>

</html>