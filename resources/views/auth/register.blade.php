@extends('auth.Auth')
@section('title', 'Create Account — Job Portal')

@section('auth-content')

<div class="bg-gray-100 rounded-2xl shadow-sm border border-gray-100 p-8">

    {{-- Header --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Create your account</h2>
        <p class="text-gray-500 text-sm mt-1">Join thousands of professionals today</p>
    </div>

    {{-- Errors --}}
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

    {{-- Role Tabs --}}
    <div class="flex rounded-xl border border-gray-200 p-1 mb-6" id="roleTabs">
        <button type="button" onclick="selectRole('candidat')"
                id="tab-candidat"
                class="role-tab flex-1 py-2.5 rounded-lg text-sm font-semibold transition-all
                       bg-primary text-white">
            <i class="fas fa-user mr-2"></i>Candidate
        </button>
        <button type="button" onclick="selectRole('recruteur')"
                id="tab-recruteur"
                class="role-tab flex-1 py-2.5 rounded-lg text-sm font-semibold transition-all
                       text-gray-500 hover:text-gray-700">
            <i class="fas fa-building mr-2"></i>Recruiter
        </button>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="role" id="roleInput" value="{{ old('role', 'candidat') }}">

        {{-- Name --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
            <div class="relative">
                <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" name="name" value="{{ old('name') }}"
                       placeholder="your full name"
                       required autofocus
                       class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm text-gray-700
                              placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2
                              focus:ring-primary/10 transition-all @error('name') border-red-400 @enderror">
            </div>
        </div>

        {{-- Email --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
            <div class="relative">
                <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="email" name="email" value="{{ old('email') }}"
                       placeholder="your email address"
                       required
                       class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm text-gray-700
                              placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2
                              focus:ring-primary/10 transition-all @error('email') border-red-400 @enderror">
            </div>
        </div>

        {{-- Recruiter: company name --}}
        <div id="companyField" class="hidden space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Company Name</label>
                <div class="relative">
                    <i class="fas fa-building absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" name="raison_sociale" value="{{ old('raison_sociale') }}"
                           placeholder="Your company name"
                           class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm text-gray-700
                                  placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2
                                  focus:ring-primary/10 transition-all">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tax Registration Number (Matricule Fiscal)</label>
                <div class="relative">
                    <i class="fas fa-id-card absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" name="matricule_fiscal" value="{{ old('matricule_fiscal') }}"
                           placeholder="1234567/A/M/000"
                           class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm text-gray-700
                                  placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2
                                  focus:ring-primary/10 transition-all">
                </div>
            </div>
        </div>

        {{-- Password --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
            <div class="relative">
                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="password" name="password" id="pwd1"
                       placeholder="At least 8 characters"
                       required
                       class="w-full pl-11 pr-11 py-3 border border-gray-200 rounded-xl text-sm text-gray-700
                              placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2
                              focus:ring-primary/10 transition-all @error('password') border-red-400 @enderror">
                <button type="button" onclick="togglePwd('pwd1','eye1')"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i class="fas fa-eye text-sm" id="eye1"></i>
                </button>
            </div>
            {{-- Password strength bar --}}
            <div class="mt-2 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                <div id="strengthBar" class="h-full rounded-full transition-all duration-300 w-0"></div>
            </div>
            <p id="strengthLabel" class="text-xs text-gray-400 mt-1"></p>
        </div>

        {{-- Confirm Password --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm Password</label>
            <div class="relative">
                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="password" name="password_confirmation" id="pwd2"
                       placeholder="Repeat your password"
                       required
                       class="w-full pl-11 pr-11 py-3 border border-gray-200 rounded-xl text-sm text-gray-700
                              placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2
                              focus:ring-primary/10 transition-all">
                <button type="button" onclick="togglePwd('pwd2','eye2')"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i class="fas fa-eye text-sm" id="eye2"></i>
                </button>
            </div>
        </div>

        {{-- Terms --}}
        <div class="flex items-start gap-3">
            <input type="checkbox" name="terms" id="terms" required
                   class="rounded border-gray-300 text-primary focus:ring-primary w-4 h-4 mt-0.5 flex-shrink-0">
            <label for="terms" class="text-sm text-gray-500 cursor-pointer leading-relaxed">
                I agree to the
                <a href="#" class="text-primary hover:underline font-medium">Terms of Service</a>
                and
                <a href="#" class="text-primary hover:underline font-medium">Privacy Policy</a>
            </label>
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="w-full bg-primary text-white py-3 rounded-xl font-semibold text-sm
                       hover:bg-primary-dark transition-colors flex items-center justify-center gap-2 mt-2">
            <i class="fas fa-user-plus"></i>
            Create Account
        </button>
    </form>

    {{-- Login link --}}
    <div class="relative my-5">
        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-100"></div></div>
        <div class="relative flex justify-center">
            <span class="bg-gray-100 px-4 text-xs text-gray-400">Already have an account?</span>
        </div>
    </div>

    <a href="{{ route('login') }}"
       class="w-full border-2 border-gray-200 text-gray-700 py-3 rounded-xl font-semibold text-sm
              hover:border-primary hover:text-primary transition-colors flex items-center justify-center gap-2">
        <i class="fas fa-sign-in-alt"></i>
        Sign In
    </a>
</div>

<p class="text-center mt-6 text-sm text-gray-400">
    <a href="{{ route('home') }}" class="hover:text-primary transition-colors inline-flex items-center gap-1">
        <i class="fas fa-arrow-left text-xs"></i> Back to Home
    </a>
</p>

@endsection

@push('scripts')
<script>
// Role tabs
function selectRole(role) {
    document.getElementById('roleInput').value = role;
    const tabs = document.querySelectorAll('.role-tab');
    tabs.forEach(t => {
        t.classList.remove('bg-primary','text-white');
        t.classList.add('text-gray-500');
    });
    const active = document.getElementById('tab-' + role);
    active.classList.add('bg-primary','text-white');
    active.classList.remove('text-gray-500');

    // Show/hide company field
    document.getElementById('companyField').classList.toggle('hidden', role !== 'recruteur');
}

// On load — restore role from old()
const savedRole = '{{ old("role", "candidat") }}';
selectRole(savedRole);

// Password toggle
function togglePwd(id, icon) {
    const inp = document.getElementById(id);
    const ico = document.getElementById(icon);
    inp.type = inp.type === 'password' ? 'text' : 'password';
    ico.classList.toggle('fa-eye');
    ico.classList.toggle('fa-eye-slash');
}

// Password strength
document.getElementById('pwd1')?.addEventListener('input', function() {
    const val = this.value;
    const bar = document.getElementById('strengthBar');
    const lbl = document.getElementById('strengthLabel');
    let strength = 0;
    if (val.length >= 8) strength++;
    if (/[A-Z]/.test(val)) strength++;
    if (/[0-9]/.test(val)) strength++;
    if (/[^A-Za-z0-9]/.test(val)) strength++;

    const levels = [
        { w: '0', color: '', text: '' },
        { w: '25%', color: 'bg-red-400', text: 'Weak' },
        { w: '50%', color: 'bg-yellow-400', text: 'Fair' },
        { w: '75%', color: 'bg-blue-400', text: 'Good' },
        { w: '100%', color: 'bg-green-500', text: 'Strong' },
    ];
    const l = levels[strength];
    bar.style.width = l.w;
    bar.className = `h-full rounded-full transition-all duration-300 ${l.color}`;
    lbl.textContent = l.text;
    lbl.className = `text-xs mt-1 ${strength <= 1 ? 'text-red-500' : strength === 2 ? 'text-yellow-500' : strength === 3 ? 'text-blue-500' : 'text-green-600'}`;
});
</script>
@endpush