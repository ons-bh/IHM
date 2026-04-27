@extends('auth.Auth')

@section('title', 'Login — Job Portal')

@section('auth-content')

<div class="bg-gray-100 rounded-2xl shadow-sm border border-gray-100 p-8">

    {{-- Header --}}
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900">Welcome back</h2>
        <p class="text-gray-500 text-sm mt-1">Sign in to your account to continue</p>
    </div>

    {{-- Session errors --}}
    @if($errors->any())
        <div class="mb-5 bg-red-50 border border-red-200 rounded-xl px-4 py-3 flex gap-3">
            <i class="fas fa-exclamation-circle text-red-400 mt-0.5 flex-shrink-0"></i>
            <div>
                @foreach($errors->all() as $error)
                    <p class="text-sm text-red-600">{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Session status --}}
    @if(session('status'))
        <div class="mb-5 bg-green-50 border border-green-200 rounded-xl px-4 py-3 flex gap-3">
            <i class="fas fa-check-circle text-green-500 mt-0.5 flex-shrink-0"></i>
            <p class="text-sm text-green-700">{{ session('status') }}</p>
        </div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                Email address
            </label>
            <div class="relative">
                <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="your email address"
                    required
                    autofocus
                    class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm text-gray-700
                           placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2
                           focus:ring-primary/10 transition-all @error('email') border-red-400 @enderror">
            </div>
        </div>

        {{-- Password --}}
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label class="text-sm font-medium text-gray-700">Password</label>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-xs text-primary hover:underline font-medium">
                        Forgot password?
                    </a>
                @endif
            </div>
            <div class="relative">
                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input
                    type="password"
                    id="passwordInput"
                    name="password"
                    placeholder="Enter your password"
                    required
                    class="w-full pl-11 pr-11 py-3 border border-gray-200 rounded-xl text-sm text-gray-700
                           placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2
                           focus:ring-primary/10 transition-all @error('password') border-red-400 @enderror">
                <button type="button" onclick="togglePwd()"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i class="fas fa-eye text-sm" id="eyeIcon"></i>
                </button>
            </div>
        </div>

        {{-- Remember me --}}
        <div class="flex items-center gap-2">
            <input type="checkbox" name="remember" id="remember"
                   class="rounded border-gray-300 text-primary focus:ring-primary w-4 h-4">
            <label for="remember" class="text-sm text-gray-600 cursor-pointer">
                Remember me for 30 days
            </label>
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="w-full bg-primary text-white py-3 rounded-xl font-semibold text-sm
                       hover:bg-primary-dark transition-colors flex items-center justify-center gap-2">
            <i class="fas fa-sign-in-alt"></i>
            Sign In
        </button>
    </form>

    {{-- Divider --}}
    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-100"></div>
        </div>
        <div class="relative flex justify-center">
            <span class="bg-gray-100 px-4 text-xs text-gray-400">Don't have an account?</span>
        </div>
    </div>

    {{-- Register link --}}
    <a href="{{ route('register') }}"
       class="w-full border-2 border-primary text-primary py-3 rounded-xl font-semibold text-sm
              hover:bg-primary-light transition-colors flex items-center justify-center gap-2">
        <i class="fas fa-user-plus"></i>
        Create an Account
    </a>
</div>

{{-- Back to home --}}
<p class="text-center mt-6 text-sm text-gray-400">
    <a href="{{ route('home') }}" class="hover:text-primary transition-colors inline-flex items-center gap-1">
        <i class="fas fa-arrow-left text-xs"></i> Back to Home
    </a>
</p>

@endsection

@push('scripts')
<script>
function togglePwd() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
@endpush