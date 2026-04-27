<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Job Portal — Trouvez votre emploi idéal')</title>

    {{-- Tailwind CSS via CDN (on configurera le build pipeline plus tard) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Couleur principale mise à jour (Bleu lisible et professionnel)
                        primary: {
                            DEFAULT: '#00008B',
                            dark:    '#00006B',
                            light:   '#E6E6FA',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                    }
                }
            }
        }
    </script>

    {{-- Inter font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Font Awesome pour les icônes --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; }

        /* Active nav link underline */
        .nav-active {
            color: #00008B;
            border-bottom: 2px solid #00008B;
            padding-bottom: 2px;
        }

        /* Hero dark gradient background */
        .hero-gradient {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        /* Smooth hover on cards */
        .job-card:hover  { box-shadow: 0 4px 20px rgba(0,0,139,0.12); }
        .cat-card:hover  { border-color: #00008B; }
    </style>

    @yield('styles')
</head>
<body class="bg-gray-100 text-gray-800 antialiased">

{{-- ═══════════════════════════════════════ NAVBAR ═══════════════════ --}}
<nav class="bg-gray-100 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 flex-shrink-0">
                <x-application-logo />
            </a>

            {{-- Liens de navigation --}}
            <ul class="hidden md:flex items-center gap-8">
                <li>
                    <a href="{{ route('home') }}"
                       class="text-sm font-bold transition-colors uppercase tracking-widest
                              {{ request()->routeIs('home') ? 'nav-active' : 'text-gray-500 hover:text-primary' }}">
                        Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('jobs.index') }}"
                       class="text-sm font-bold transition-colors uppercase tracking-widest
                              {{ request()->routeIs('jobs*') ? 'nav-active' : 'text-gray-500 hover:text-primary' }}">
                        Jobs
                    </a>
                </li>
                <li>
                    <a href="{{ route('about') }}"
                       class="text-sm font-bold transition-colors uppercase tracking-widest
                              {{ request()->routeIs('about') ? 'nav-active' : 'text-gray-500 hover:text-primary' }}">
                        About Us
                    </a>
                </li>
                <li>
                    <a href="{{ route('contact') }}"
                       class="text-sm font-bold transition-colors uppercase tracking-widest
                              {{ request()->routeIs('contact') ? 'nav-active' : 'text-gray-500 hover:text-primary' }}">
                        Contact Us
                    </a>
                </li>
            </ul>

            {{-- Boutons auth / Profile --}}
            <div class="flex items-center gap-3">
                @auth
                    {{-- User Dropdown / Profile --}}
                    <div class="relative group">
                        <button class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-primary transition-colors py-2">
                            <div class="w-8 h-8 bg-primary-light text-primary rounded-full flex items-center justify-center font-bold">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <span>{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-[10px] text-gray-400 group-hover:rotate-180 transition-transform"></i>
                        </button>
                        
                        {{-- Dropdown Menu --}}
                        <div class="absolute right-0 mt-0 w-48 bg-white border border-gray-100 rounded-xl shadow-lg py-2 invisible group-hover:visible opacity-0 group-hover:opacity-100 transition-all z-50">
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary">
                                    <i class="fas fa-chart-line mr-2"></i> Dashboard
                                </a>
                            @elseif(auth()->user()->isRecruteur())
                                <a href="{{ route('recruteur.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary">
                                    <i class="fas fa-briefcase mr-2"></i> Dashboard
                                </a>
                            @else
                                <a href="{{ route('candidat.profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary">
                                    <i class="fas fa-user-circle mr-2"></i> My Profile
                                </a>
                            @endif
                            
                            <hr class="my-1 border-gray-50">
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="text-sm font-medium text-primary hover:text-primary-dark transition-colors px-3 py-2">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="text-sm font-semibold bg-primary text-white px-6 py-2 rounded-full
                              hover:bg-primary-dark transition-colors shadow-md">
                        Sign Up
                    </a>
                @endauth
            </div>

        </div>
    </div>
</nav>
{{-- ══════════════════════════════════════════════════════════════════ --}}

<main>
    @yield('content')
</main>

{{-- ═══════════════════════ FOOTER ══════════════════ --}}
<footer class="bg-[#f8f9fa] text-gray-600 py-2 mt-20 border-t border-gray-400">
    <div class="max-w-7xl mx-auto px-6">

        <div class="flex flex-col md:flex-row items-center justify-between gap-8 mb-8">

            {{-- Logo --}}
            <x-application-logo />
   {{-- Email centre --}}
            <div class="text-center text-sm md:text-base font-medium">
                <a href="mailto:carrerHub@gmail.tn" 
                   class="text-gray-600 hover:text-primary transition-colors">
                    carrerHub@gmail.tn
                </a>
            </div>
            {{-- Social Icons --}}
            <div class="flex items-center gap-6">
                <a href="#" class="text-gray-500 hover:text-primary transition-colors text-xl">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="text-gray-500 hover:text-primary transition-colors text-xl">
                    <i class="fab fa-facebook"></i>
                </a>
                <a href="#" class="text-gray-500 hover:text-primary transition-colors text-xl">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="text-gray-500 hover:text-primary transition-colors text-xl">
                    <i class="fab fa-linkedin"></i>
                </a>
            </div>

        </div>

    </div>
</footer>
{{-- ══════════════════════════════════════════════════════════════════ --}}

{{-- Scroll to Top Button --}}
<button id="backToTop" 
        onclick="topFunction()"
        class="fixed bottom-8 right-8 z-50 bg-[#555555] text-white w-12 h-12 rounded-full flex items-center justify-center shadow-lg cursor-pointer transition-all duration-300 opacity-0 invisible hover:bg-[#555555] hover:scale-110 active:scale-95 group">
    <i class="fas fa-arrow-up text-lg group-hover:-translate-y-1 transition-transform"></i>
</button>

<script>
    // Get the button
    const mybutton = document.getElementById("backToTop");

    // When the user scrolls down 100px from the top of the document, show the button
    window.onscroll = function() {
        scrollFunction();
    };

    function scrollFunction() {
        if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
            mybutton.classList.remove("opacity-0", "invisible");
            mybutton.classList.add("opacity-100", "visible");
        } else {
            mybutton.classList.add("opacity-0", "invisible");
            mybutton.classList.remove("opacity-100", "visible");
        }
    }

    // When the user clicks on the button, scroll to the top of the document
    function topFunction() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
</script>

@yield('scripts')
</body>
</html>