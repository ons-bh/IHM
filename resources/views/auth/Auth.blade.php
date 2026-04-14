<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Job Portal')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#1B7A6B', dark: '#155e52', light: '#e6f4f1' },
                    },
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                },
            },
        }
    </script>

    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        .auth-bg {
            background: linear-gradient(135deg, #0f2027 0%, #1B7A6B 55%, #203a43 100%);
        }
        .input-field {
            @apply w-full px-4 py-3 border border-gray-200 rounded-xl text-sm text-gray-700
                   placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2
                   focus:ring-primary/10 transition-all;
        }
        .btn-primary {
            @apply w-full bg-primary text-white py-3 rounded-xl font-semibold text-sm
                   hover:bg-primary-dark transition-colors flex items-center justify-center gap-2;
        }
    </style>
</head>
<body class="min-h-screen flex">

{{-- Left panel — decorative --}}
<div class="hidden lg:flex lg:w-1/2 auth-bg items-center justify-center p-12 relative overflow-hidden">
    {{-- Decorative circles --}}
    <div class="absolute -top-20 -left-20 w-80 h-80 bg-white/5 rounded-full"></div>
    <div class="absolute -bottom-10 -right-10 w-60 h-60 bg-white/5 rounded-full"></div>
    <div class="absolute top-1/2 left-1/4 w-4 h-4 bg-primary rounded-full opacity-60"></div>

    <div class="relative z-10 text-white max-w-md">
        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-3 mb-12">
            <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                <i class="fas fa-briefcase text-white"></i>
            </div>
            <span class="font-bold text-xl">Job Portal</span>
        </a>

        <h1 class="text-4xl font-bold leading-tight mb-4">
            Find Your<br>Dream Career
        </h1>
        <p class="text-white/70 text-base leading-relaxed mb-10">
            Connect with top companies and opportunities. Your next great chapter starts here.
        </p>

        {{-- Feature bullets --}}
        <div class="space-y-4">
            @foreach([
                ['icon' => 'fas fa-check-circle', 'text' => 'Browse thousands of active job listings'],
                ['icon' => 'fas fa-check-circle', 'text' => 'Apply with one click using your profile'],
                ['icon' => 'fas fa-check-circle', 'text' => 'Track all your applications in real time'],
            ] as $item)
                <div class="flex items-center gap-3">
                    <i class="{{ $item['icon'] }} text-primary-light text-sm"></i>
                    <span class="text-sm text-white/80">{{ $item['text'] }}</span>
                </div>
            @endforeach
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-3 gap-6 mt-12 pt-8 border-t border-white/10">
            @foreach([['25k+','Jobs'], ['10k+','Candidates'], ['18k+','Companies']] as $s)
                <div>
                    <div class="text-2xl font-bold">{{ $s[0] }}</div>
                    <div class="text-xs text-white/50 mt-0.5">{{ $s[1] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Right panel — form --}}
<div class="flex-1 flex items-center justify-center p-6 lg:p-12 bg-gray-50">
    <div class="w-full max-w-md">
        {{-- Mobile logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2 mb-8 lg:hidden">
            <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                <i class="fas fa-briefcase text-white text-sm"></i>
            </div>
            <span class="font-bold text-gray-900">Job Portal</span>
        </a>

        @yield('auth-content')
    </div>
</div>

@stack('scripts')
</body>
</html>