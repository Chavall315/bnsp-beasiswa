<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sistem Pendaftaran Beasiswa Online') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Fade + Blur Transition Style -->
    <style>
        .fade-blur {
            opacity: 0;
            filter: blur(8px);
            transition: opacity 0.35s ease, filter 0.35s ease;
        }

        .fade-in {
            opacity: 1;
            filter: blur(0px);
            transition: opacity 0.35s ease, filter 0.35s ease;
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 bg-gray-100">

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 shadow-sm bg-white/90 backdrop-blur-md">
        <div class="flex justify-center max-w-6xl px-4 py-4 mx-auto">
            <div class="relative flex gap-3 md:gap-4">

                <div class="absolute inset-0 pointer-events-none">
                    <div id="slider" class="absolute h-full transition-all duration-300 ease-out bg-blue-600 rounded-full shadow"></div>
                </div>

                <a href="{{ route('jenis.beasiswa') }}"
                   data-nav="jenis"
                   class="relative z-10 px-4 py-2 transition-colors rounded-full nav-link
                          {{ request()->routeIs('jenis.beasiswa') ? 'text-white' : 'text-gray-700 hover:text-blue-600' }}">
                    Jenis Beasiswa
                </a>

                <a href="{{ route('pendaftaran.create') }}"
                   data-nav="formulir"
                   class="relative z-10 px-4 py-2 transition-colors rounded-full nav-link
                          {{ request()->routeIs('pendaftaran.create') ? 'text-white' : 'text-gray-700 hover:text-blue-600' }}">
                    Formulir Pendaftaran
                </a>

                <a href="{{ route('hasil.pendaftaran') }}"
                   data-nav="hasil"
                   class="relative z-10 px-4 py-2 transition-colors rounded-full nav-link
                          {{ request()->routeIs('hasil.pendaftaran') ? 'text-white' : 'text-gray-700 hover:text-blue-600' }}">
                    Hasil Pendaftaran
                </a>

            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="px-4 py-10 fade-blur" id="main-content">
        <div class="max-w-5xl mx-auto space-y-6">
            @if (session('success'))
                <div class="px-4 py-3 text-sm text-green-800 transition-all bg-green-100 border border-green-200 rounded-lg shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{ $slot }}
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slider = document.getElementById('slider');
            const navLinks = document.querySelectorAll('[data-nav]');
            const navContainer = navLinks[0].parentElement;
            const mainContent = document.getElementById('main-content');

            function updateSliderToActive() {
                const activeLink = Array.from(navLinks).find(link =>
                    link.classList.contains('text-white')
                );
                if (activeLink) {
                    moveSlider(activeLink);
                } else {
                    slider.style.opacity = '0';
                }
            }

            function moveSlider(element) {
                const rect = element.getBoundingClientRect();
                const parentRect = navContainer.getBoundingClientRect();

                slider.style.width = rect.width + 'px';
                slider.style.left = (rect.left - parentRect.left) + 'px';
                slider.style.opacity = '1';
            }

            // Fade-in halaman saat load
            setTimeout(() => {
                mainContent.classList.remove('fade-blur');
                mainContent.classList.add('fade-in');
            }, 50);

            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetUrl = this.href;

                    // Set link aktif sementara
                    navLinks.forEach(l => {
                        l.classList.remove('text-white');
                        l.classList.add('text-gray-700');
                    });
                    this.classList.remove('text-gray-700');
                    this.classList.add('text-white');

                    // Pindahkan slider
                    moveSlider(this);

                    // Tambahkan efek fade-out + blur
                    mainContent.classList.remove('fade-in');
                    mainContent.classList.add('fade-blur');

                    // Pindah halaman setelah animasi
                    setTimeout(() => {
                        window.location.href = targetUrl;
                    }, 350);
                });
            });

            updateSliderToActive();
            window.addEventListener('resize', updateSliderToActive);
        });
    </script>
</body>
</html>
