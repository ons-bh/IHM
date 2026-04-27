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
                        primary: { DEFAULT: '#00008B', dark: '#00006B', light: '#E6E6FA' },
                    },
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                },
            },
        }
    </script>

    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        .auth-bg {
            background: url('https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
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
<div class="hidden lg:flex lg:w-1/2 auth-bg relative overflow-hidden">
</div>

{{-- Right panel — form --}}
<div class="flex-1 flex items-center justify-center p-6 lg:p-12 bg-gray-100">
    <div class="w-full max-w-md">
        {{-- Mobile logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2 mb-8 lg:hidden">
            <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                <i class="fas fa-briefcase text-white text-sm"></i>
            </div>
            <span class="font-bold text-gray-900">CareerHub</span>
        </a>

        @yield('auth-content')
    </div>
</div>

@stack('scripts')
</body>
</html>