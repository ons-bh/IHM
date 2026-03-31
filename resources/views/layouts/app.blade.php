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
                        // Couleur principale tirée du template Figma
                        primary: {
                            DEFAULT: '#1B7A6B',
                            dark:    '#145e54',
                            light:   '#e8f5f3',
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
            color: #1B7A6B;
            border-bottom: 2px solid #1B7A6B;
            padding-bottom: 2px;
        }

        /* Hero dark gradient background */
        .hero-gradient {
            background: linear-gradient(135deg, #0a1628 0%, #0d2137 40%, #0f2e3a 100%);
        }

        /* Smooth hover on cards */
        .job-card:hover  { box-shadow: 0 4px 20px rgba(27,122,107,0.12); }
        .cat-card:hover  { border-color: #1B7A6B; }
    </style>

    @yield('styles')
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

{{-- ═══════════════════════════════════════ NAVBAR ═══════════════════ --}}
<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 flex-shrink-0">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <i class="fas fa-briefcase text-white text-xs"></i>
                </div>
                <span class="font-bold text-gray-900 text-base">Job Portal</span>
            </a>

            {{-- Liens de navigation --}}
            <ul class="hidden md:flex items-center gap-8">
                <li>
                    <a href="{{ route('home') }}"
                       class="text-sm font-medium transition-colors
                              {{ request()->routeIs('home') ? 'nav-active' : 'text-gray-600 hover:text-primary' }}">
                        Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('jobs.index') }}"
                       class="text-sm font-medium transition-colors
                              {{ request()->routeIs('jobs*') ? 'nav-active' : 'text-gray-600 hover:text-primary' }}">
                        Jobs
                    </a>
                </li>
                <li>
                    <a href="#"
                       class="text-sm font-medium text-gray-600 hover:text-primary transition-colors">
                        About Us
                    </a>
                </li>
                <li>
                    <a href="#"
                       class="text-sm font-medium text-gray-600 hover:text-primary transition-colors">
                        Contact Us
                    </a>
                </li>
            </ul>

            {{-- Boutons auth --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}"
                   class="text-sm font-medium text-gray-600 hover:text-primary transition-colors px-3 py-2">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="text-sm font-semibold bg-primary text-white px-5 py-2 rounded-lg
                          hover:bg-primary-dark transition-colors">
                    Register
                </a>
            </div>

        </div>
    </div>
</nav>
{{-- ══════════════════════════════════════════════════════════════════ --}}

<main>
    @yield('content')
</main>

{{-- ═══════════════════════════════════════ FOOTER ══════════════════ --}}
<footer class="bg-gray-900 text-gray-400 pt-16 pb-8 mt-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 mb-12">

            {{-- Branding --}}
            <div class="lg:col-span-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                        <i class="fas fa-briefcase text-white text-xs"></i>
                    </div>
                    <span class="font-bold text-white text-base">Job</span>
                </a>
                <p class="text-sm leading-relaxed max-w-xs">
                    Quis enim pellentesque viverra tellus eget malesuada facilisis.
                    Congue nibh vivamus aliquet nunc mauris.
                </p>
            </div>

            {{-- Company --}}
            <div>
                <h4 class="text-white font-semibold text-sm mb-4">Company</h4>
                <ul class="space-y-2.5">
                    @foreach(['About Us','Our Team','Partners','For Candidates','For Employers'] as $link)
                        <li>
                            <a href="#" class="text-sm hover:text-primary transition-colors">{{ $link }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Job Categories --}}
            <div>
                <h4 class="text-white font-semibold text-sm mb-4">Job Categories</h4>
                <ul class="space-y-2.5">
                    @foreach(['Telecommunications','Hotels & Tourism','Construction','Education','Financial Services'] as $cat)
                        <li>
                            <a href="{{ route('jobs.index', ['categorie' => $cat]) }}"
                               class="text-sm hover:text-primary transition-colors">{{ $cat }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Newsletter --}}
            <div>
                <h4 class="text-white font-semibold text-sm mb-4">Newsletter</h4>
                <p class="text-sm mb-4">
                    Eu nunc pretium vitae platea. Non netus elementum vulputate.
                </p>
                <div class="flex flex-col gap-2">
                    <input type="email" placeholder="Email Address"
                           class="bg-gray-800 text-white text-sm px-4 py-2.5 rounded-lg
                                  border border-gray-700 focus:outline-none focus:border-primary
                                  placeholder-gray-500">
                    <button class="bg-primary text-white text-sm font-semibold px-4 py-2.5
                                   rounded-lg hover:bg-primary-dark transition-colors">
                        Subscribe now
                    </button>
                </div>
            </div>

        </div>

        {{-- Bottom bar --}}
        <div class="border-t border-gray-800 pt-6 flex flex-col md:flex-row
                    items-center justify-between gap-3">
            <p class="text-xs text-gray-500">
                © Copyright Job Portal. {{ date('Y') }}. Designed by Figma.guru
            </p>
            <div class="flex gap-6">
                <a href="#" class="text-xs text-gray-500 hover:text-primary transition-colors">Privacy Policy</a>
                <a href="#" class="text-xs text-gray-500 hover:text-primary transition-colors">Terms & Conditions</a>
            </div>
        </div>
    </div>
</footer>
{{-- ══════════════════════════════════════════════════════════════════ --}}

@yield('scripts')
</body>
</html>