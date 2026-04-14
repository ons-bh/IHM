<aside class="hidden lg:flex flex-col w-64 bg-white border-r border-gray-100 shadow-sm flex-shrink-0">

    {{-- Logo / Entreprise --}}
    <div class="p-5 border-b border-gray-100">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg overflow-hidden bg-primary-light flex items-center
                        justify-center border border-primary/20 flex-shrink-0">
                @if(auth()->user()->recruteur?->logo_path)
                    <img src="{{ asset('storage/' . auth()->user()->recruteur->logo_path) }}"
                         alt="" class="w-full h-full object-cover">
                @else
                    <i class="fas fa-building text-primary text-sm"></i>
                @endif
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-gray-800 truncate">
                    {{ auth()->user()->recruteur?->raison_sociale ?? auth()->user()->name }}
                </p>
                <p class="text-xs text-gray-400">Recruiter</p>
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 p-4 space-y-1">
        @php
        $navItems = [
            ['route' => 'recruteur.dashboard',   'icon' => 'fas fa-tachometer-alt', 'label' => 'Dashboard'],
            ['route' => 'recruteur.offres',       'icon' => 'fas fa-briefcase',      'label' => 'My Jobs'],
            ['route' => 'recruteur.offres.create','icon' => 'fas fa-plus-circle',    'label' => 'Post a Job'],
            ['route' => 'recruteur.candidatures', 'icon' => 'fas fa-users',          'label' => 'Applications'],
            ['route' => 'recruteur.entretiens',   'icon' => 'fas fa-calendar-check', 'label' => 'Interviews'],
            ['route' => 'recruteur.profile',      'icon' => 'fas fa-user-cog',       'label' => 'Company Profile'],
        ];
        @endphp
        @foreach($navItems as $item)
            <a href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors
                      {{ request()->routeIs($item['route'])
                         ? 'bg-primary text-white font-medium'
                         : 'text-gray-600 hover:bg-gray-100 hover:text-primary' }}">
                <i class="{{ $item['icon'] }} w-4 text-center"></i>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="p-4 border-t border-gray-100">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-500
                           hover:bg-red-50 hover:text-red-600 transition-colors w-full">
                <i class="fas fa-sign-out-alt w-4 text-center"></i>
                Logout
            </button>
        </form>
    </div>
</aside>
