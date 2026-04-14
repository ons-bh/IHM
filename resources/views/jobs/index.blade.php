@extends('layouts.app')

@section('title', 'Browse Jobs — Job Portal')

@section('content')

{{-- ══════════════════════════ HERO BANNER ══════════════════════════════ --}}
<section class="bg-gray-900 py-12 text-center">
    <h1 class="text-3xl md:text-4xl font-bold text-white">Jobs</h1>
    <p class="text-gray-400 text-sm mt-2">
        <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
        <span class="mx-2">›</span>
        <span class="text-gray-300">Jobs</span>
    </p>
</section>

{{-- ══════════════════════════ MAIN CONTENT ══════════════════════════════ --}}
<section class="py-10 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6">

            {{-- ─────────────────── SIDEBAR FILTRES ─────────────────── --}}
            <aside class="w-full lg:w-72 flex-shrink-0">
                <form action="{{ route('jobs.index') }}" method="GET" id="filterForm">

                    {{-- Recherche par titre --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 mb-4">
                        <h3 class="text-sm font-semibold text-gray-800 mb-3">Search by Job Title</h3>
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                            <input type="text" name="q" value="{{ request('q') }}"
                                   placeholder="Job title or company"
                                   class="w-full pl-8 pr-3 py-2 text-sm border border-gray-200 rounded-lg
                                          text-gray-700 placeholder-gray-400 focus:outline-none
                                          focus:border-primary transition-colors">
                        </div>
                    </div>

                    {{-- Localisation --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 mb-4">
                        <h3 class="text-sm font-semibold text-gray-800 mb-3">Location</h3>
                        <select name="ville"
                                class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2
                                       text-gray-600 focus:outline-none focus:border-primary transition-colors"
                                onchange="document.getElementById('filterForm').submit()">
                            <option value="">All Cities</option>
                            @foreach(['Tunis','Sfax','Sousse','Bizerte','Nabeul','Monastir','Gabès'] as $ville)
                                <option value="{{ $ville }}"
                                        {{ request('ville') === $ville ? 'selected' : '' }}>
                                    {{ $ville }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Catégorie --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 mb-4">
                        <h3 class="text-sm font-semibold text-gray-800 mb-3">Category</h3>
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            @foreach($categories as $cat)
                                <label class="flex items-center justify-between cursor-pointer group">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" name="categorie[]" value="{{ $cat->id }}"
                                               {{ in_array($cat->id, (array) request('categorie', [])) ? 'checked' : '' }}
                                               class="rounded text-primary focus:ring-primary"
                                               onchange="document.getElementById('filterForm').submit()">
                                        <span class="text-sm text-gray-600 group-hover:text-primary transition-colors">
                                            {{ $cat->nom }}
                                        </span>
                                    </div>
                                    <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">
                                        {{ $cat->offres_count }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Type de contrat --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 mb-4">
                        <h3 class="text-sm font-semibold text-gray-800 mb-3">Job Type</h3>
                        <div class="space-y-2">
                            @foreach([
                                'CDI'        => 'Full Time',
                                'CDD'        => 'Part Time',
                                'Stage'      => 'Internship',
                                'Freelance'  => 'Freelance',
                                'Alternance' => 'Alternance',
                            ] as $value => $label)
                                <label class="flex items-center justify-between cursor-pointer group">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" name="type_contrat[]" value="{{ $value }}"
                                               {{ in_array($value, (array) request('type_contrat', [])) ? 'checked' : '' }}
                                               class="rounded text-primary focus:ring-primary"
                                               onchange="document.getElementById('filterForm').submit()">
                                        <span class="text-sm text-gray-600 group-hover:text-primary transition-colors">
                                            {{ $label }}
                                        </span>
                                    </div>
                                    <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">
                                        {{ $typeContratCounts[$value] ?? 0 }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Niveau d'expérience --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 mb-4">
                        <h3 class="text-sm font-semibold text-gray-800 mb-3">Experience Level</h3>
                        <div class="space-y-2">
                            @foreach([
                                'sans_experience' => 'No experience',
                                'junior'          => 'Junior (1-2 yrs)',
                                'intermediaire'   => 'Intermediate (3-5 yrs)',
                                'senior'          => 'Senior (5+ yrs)',
                            ] as $value => $label)
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="checkbox" name="experience[]" value="{{ $value }}"
                                           {{ in_array($value, (array) request('experience', [])) ? 'checked' : '' }}
                                           class="rounded text-primary focus:ring-primary"
                                           onchange="document.getElementById('filterForm').submit()">
                                    <span class="text-sm text-gray-600 group-hover:text-primary transition-colors">
                                        {{ $label }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Date de publication --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 mb-4">
                        <h3 class="text-sm font-semibold text-gray-800 mb-3">Date Posted</h3>
                        <div class="space-y-2">
                            @foreach([
                                ''    => 'All',
                                '1'   => 'Last Hour',
                                '24'  => 'Last 24 Hours',
                                '168' => 'Last 7 Days',
                                '720' => 'Last 30 Days',
                            ] as $value => $label)
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" name="date_filtre" value="{{ $value }}"
                                           {{ request('date_filtre', '') === $value ? 'checked' : '' }}
                                           class="text-primary focus:ring-primary"
                                           onchange="document.getElementById('filterForm').submit()">
                                    <span class="text-sm text-gray-600 group-hover:text-primary transition-colors">
                                        {{ $label }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Salaire --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 mb-4">
                        <h3 class="text-sm font-semibold text-gray-800 mb-3">Salary</h3>
                        <input type="range" name="salaire_max" min="0" max="10000"
                               step="100" value="{{ request('salaire_max', 10000) }}"
                               class="w-full accent-primary"
                               oninput="document.getElementById('salaryDisplay').textContent = 'Salary: ' + this.value + ' - 9999'"
                               onchange="document.getElementById('filterForm').submit()">
                        <p id="salaryDisplay" class="text-xs text-gray-500 mt-2">
                            Salary: {{ request('salaire_max', 50) }} - 9999
                        </p>
                    </div>

                    {{-- Tags --}}
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 mb-4">
                        <h3 class="text-sm font-semibold text-gray-800 mb-3">Tags</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['engineering','design','idea','marketing','management','wifi','construction'] as $tag)
                                <button type="button"
                                        onclick="toggleTag(this, '{{ $tag }}')"
                                        class="tag-btn text-xs px-3 py-1 rounded-full border border-gray-200
                                               text-gray-500 hover:border-primary hover:text-primary transition-colors
                                               {{ request('tag') === $tag ? 'bg-primary text-white border-primary' : '' }}">
                                    {{ $tag }}
                                </button>
                            @endforeach
                            <input type="hidden" name="tag" id="tagInput" value="{{ request('tag') }}">
                        </div>
                    </div>

                    {{-- CTA hiring --}}
                    <div class="bg-primary rounded-xl p-5 text-white text-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-20"
                             style="background: radial-gradient(circle at 80% 20%, white 0%, transparent 60%)"></div>
                        <p class="font-bold text-base mb-1 relative z-10">WE ARE HIRING</p>
                        <p class="text-xs opacity-80 mb-3 relative z-10">Apply Today!</p>
                        @guest
                            <a href="{{ route('register') }}"
                               class="relative z-10 inline-block bg-white text-primary text-xs font-semibold
                                      px-5 py-2 rounded-lg hover:bg-gray-100 transition-colors">
                                Apply Now
                            </a>
                        @endguest
                    </div>

                    {{-- Reset --}}
                    @if(request()->hasAny(['q','ville','categorie','type_contrat','experience','date_filtre','tag']))
                        <a href="{{ route('jobs.index') }}"
                           class="block text-center mt-3 text-xs text-gray-400 hover:text-red-500 transition-colors">
                            <i class="fas fa-times mr-1"></i>Clear all filters
                        </a>
                    @endif

                </form>
            </aside>

            {{-- ─────────────────── LISTE DES OFFRES ─────────────────── --}}
            <main class="flex-1 min-w-0">

                {{-- Barre info + tri --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between
                            bg-white rounded-xl px-5 py-3 border border-gray-100 shadow-sm mb-5 gap-3">
                    <p class="text-sm text-gray-600">
                        Showing
                        <span class="font-semibold text-gray-800">{{ $offres->firstItem() }}–{{ $offres->lastItem() }}</span>
                        of
                        <span class="font-semibold text-gray-800">{{ $offres->total() }}</span>
                        results
                    </p>
                    <form action="{{ route('jobs.index') }}" method="GET" class="flex items-center gap-2">
                        {{-- Conserver les autres filtres --}}
                        @foreach(request()->except('sort') as $key => $val)
                            @if(is_array($val))
                                @foreach($val as $v)
                                    <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                            @endif
                        @endforeach
                        <label class="text-sm text-gray-500">Sort by:</label>
                        <select name="sort" onchange="this.form.submit()"
                                class="text-sm border border-gray-200 rounded-lg px-3 py-1.5
                                       text-gray-600 focus:outline-none focus:border-primary">
                            <option value="latest"  {{ request('sort','latest') === 'latest'  ? 'selected' : '' }}>Latest</option>
                            <option value="oldest"  {{ request('sort') === 'oldest'  ? 'selected' : '' }}>Oldest</option>
                            <option value="salaire" {{ request('sort') === 'salaire' ? 'selected' : '' }}>Salary</option>
                        </select>
                    </form>
                </div>

                {{-- Offres --}}
                <div class="space-y-3">
                    @forelse($offres as $offre)
                        <div class="job-card bg-white border border-gray-100 rounded-xl p-5
                                    flex flex-col sm:flex-row sm:items-center gap-4
                                    hover:shadow-md transition-shadow">

                            {{-- Logo --}}
                            <div class="flex-shrink-0">
                                <div class="w-14 h-14 rounded-xl overflow-hidden bg-gray-100
                                            flex items-center justify-center border border-gray-100">
                                    @if($offre->recruteur?->recruteur?->logo_path)
                                        <img src="{{ asset('storage/' . $offre->recruteur->recruteur->logo_path) }}"
                                             alt="{{ $offre->recruteur->recruteur->raison_sociale }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-primary-light flex items-center justify-center">
                                            <i class="fas fa-building text-primary text-base"></i>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Infos --}}
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-gray-400 mb-1">{{ $offre->publiee_depuis }}</p>
                                <h3 class="font-semibold text-gray-900 text-base leading-tight mb-0.5">
                                    {{ $offre->titre }}
                                </h3>
                                <p class="text-sm text-gray-500 mb-3">
                                    {{ $offre->recruteur?->recruteur?->raison_sociale ?? $offre->recruteur?->name }}
                                    @if($offre->recruteur?->recruteur?->ville)
                                        · {{ $offre->recruteur->recruteur->ville }}
                                    @endif
                                </p>

                                <div class="flex flex-wrap gap-2">
                                    {{-- Catégorie --}}
                                    @if($offre->categorie)
                                        <span class="inline-flex items-center gap-1 text-xs px-3 py-1
                                                     bg-blue-50 text-blue-600 rounded-full">
                                            <i class="fas fa-tag text-[10px]"></i>
                                            {{ $offre->categorie->nom }}
                                        </span>
                                    @endif
                                    {{-- Type de contrat --}}
                                    <span class="inline-flex items-center gap-1 text-xs px-3 py-1
                                                 bg-green-50 text-green-600 rounded-full">
                                        <i class="fas fa-file-alt text-[10px]"></i>
                                        {{ $offre->type_contrat }}
                                    </span>
                                    {{-- Salaire --}}
                                    <span class="inline-flex items-center gap-1 text-xs px-3 py-1
                                                 bg-yellow-50 text-yellow-600 rounded-full">
                                        <i class="fas fa-money-bill-wave text-[10px]"></i>
                                        {{ $offre->salaire_formate }}
                                    </span>
                                    {{-- Localisation --}}
                                    @if($offre->localisation)
                                        <span class="inline-flex items-center gap-1 text-xs px-3 py-1
                                                     bg-gray-100 text-gray-500 rounded-full">
                                            <i class="fas fa-map-marker-alt text-[10px]"></i>
                                            {{ $offre->localisation }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex flex-row sm:flex-col items-center gap-2 flex-shrink-0">
                                <button class="w-9 h-9 rounded-lg border border-gray-200 flex items-center
                                               justify-center text-gray-400 hover:border-primary hover:text-primary
                                               transition-colors" title="Save">
                                    <i class="far fa-bookmark text-sm"></i>
                                </button>
                                <a href="{{ route('jobs.show', $offre) }}"
                                   class="bg-primary text-white text-xs font-semibold px-5 py-2 rounded-lg
                                          hover:bg-primary-dark transition-colors whitespace-nowrap">
                                    Job Details
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-xl border border-gray-100 p-16 text-center">
                            <i class="fas fa-search text-4xl text-gray-200 mb-4"></i>
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">No jobs found</h3>
                            <p class="text-gray-400 text-sm">Try adjusting your filters or search terms.</p>
                            <a href="{{ route('jobs.index') }}"
                               class="inline-block mt-4 text-primary text-sm font-medium hover:underline">
                                Clear filters
                            </a>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($offres->hasPages())
                    <div class="mt-8 flex items-center justify-between">
                        <div class="text-sm text-gray-500">
                            Page {{ $offres->currentPage() }} of {{ $offres->lastPage() }}
                        </div>
                        <div class="flex items-center gap-1">
                            {{-- Previous --}}
                            @if($offres->onFirstPage())
                                <span class="px-3 py-1.5 text-sm text-gray-300 border border-gray-100 rounded-lg cursor-not-allowed">
                                    Prev
                                </span>
                            @else
                                <a href="{{ $offres->previousPageUrl() }}"
                                   class="px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg
                                          hover:border-primary hover:text-primary transition-colors">
                                    Prev
                                </a>
                            @endif

                            {{-- Pages --}}
                            @foreach($offres->getUrlRange(1, $offres->lastPage()) as $page => $url)
                                <a href="{{ $url }}"
                                   class="px-3 py-1.5 text-sm rounded-lg transition-colors
                                          {{ $page === $offres->currentPage()
                                             ? 'bg-primary text-white'
                                             : 'text-gray-600 border border-gray-200 hover:border-primary hover:text-primary' }}">
                                    {{ $page }}
                                </a>
                            @endforeach

                            {{-- Next --}}
                            @if($offres->hasMorePages())
                                <a href="{{ $offres->nextPageUrl() }}"
                                   class="px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg
                                          hover:border-primary hover:text-primary transition-colors">
                                    Next
                                </a>
                            @else
                                <span class="px-3 py-1.5 text-sm text-gray-300 border border-gray-100 rounded-lg cursor-not-allowed">
                                    Next
                                </span>
                            @endif
                        </div>
                    </div>
                @endif

            </main>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
function toggleTag(btn, tag) {
    const input = document.getElementById('tagInput');
    if (input.value === tag) {
        input.value = '';
        btn.classList.remove('bg-primary', 'text-white', 'border-primary');
        btn.classList.add('text-gray-500', 'border-gray-200');
    } else {
        // Déselectionner l'ancien
        document.querySelectorAll('.tag-btn').forEach(b => {
            b.classList.remove('bg-primary', 'text-white', 'border-primary');
            b.classList.add('text-gray-500', 'border-gray-200');
        });
        input.value = tag;
        btn.classList.add('bg-primary', 'text-white', 'border-primary');
        btn.classList.remove('text-gray-500', 'border-gray-200');
    }
    document.getElementById('filterForm').submit();
}
</script>
@endpush