@extends('layouts.app')

@section('title', 'Find Your Dream Job Today — Job Portal')

@section('content')

{{-- ══════════════════════════ 1. HERO ══════════════════════════════ --}}
<section class="hero-gradient text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center">

        <h1 class="text-4xl md:text-5xl lg:text-[3.5rem] font-bold leading-tight mb-4">
            Find Your Dream Job Today!
        </h1>
        <p class="text-gray-300 text-base md:text-lg mb-10 max-w-xl mx-auto">
            Connecting Talent with Opportunity: Your Gateway to Career Success
        </p>

        {{-- Barre de recherche --}}
        <form action="{{ route('jobs.index') }}" method="GET"
              class="bg-white rounded-xl p-2 flex flex-col md:flex-row gap-2
                     max-w-4xl mx-auto shadow-2xl">

            {{-- Mot-clé --}}
            <div class="flex flex-1 items-center gap-3 px-4 py-2">
                <i class="fas fa-search text-gray-400 flex-shrink-0"></i>
                <input type="text" name="q"
                       value="{{ request('q') }}"
                       placeholder="Job Title or Company"
                       class="flex-1 text-gray-700 text-sm outline-none
                              placeholder-gray-400 bg-transparent min-w-0">
            </div>

            <div class="hidden md:block w-px bg-gray-100 my-2"></div>

            {{-- Localisation --}}
            <div class="flex flex-1 items-center gap-3 px-4 py-2">
                <i class="fas fa-map-marker-alt text-gray-400 flex-shrink-0"></i>
                <select name="ville"
                        class="flex-1 text-sm text-gray-500 outline-none bg-transparent">
                    <option value="">Select Location</option>
                    @foreach(['Tunis','Sfax','Sousse','Bizerte','Nabeul','Monastir','Gabès'] as $ville)
                        <option value="{{ $ville }}"
                                {{ request('ville') === $ville ? 'selected' : '' }}>
                            {{ $ville }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="hidden md:block w-px bg-gray-100 my-2"></div>

            {{-- Type de contrat --}}
            <div class="flex flex-1 items-center gap-3 px-4 py-2">
                <i class="fas fa-file-contract text-gray-400 flex-shrink-0"></i>
                <select name="type_contrat"
                        class="flex-1 text-sm text-gray-500 outline-none bg-transparent">
                    <option value="">Select Contract</option>
                    @foreach(['CDI','CDD','Stage','Freelance','Alternance'] as $type)
                        <option value="{{ $type }}"
                                {{ request('type_contrat') === $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Bouton recherche --}}
            <button type="submit"
                    class="bg-primary text-white px-8 py-3 rounded-lg text-sm font-semibold
                           hover:bg-primary-dark transition-colors
                           flex items-center justify-center gap-2 flex-shrink-0">
                <i class="fas fa-search"></i>
                Search Job
            </button>
        </form>

        {{-- Stats --}}
        <div class="flex flex-wrap justify-center gap-10 mt-12">
            @foreach([
                ['icon' => 'fas fa-briefcase',  'value' => $stats['offres'],      'label' => 'Jobs'],
                ['icon' => 'fas fa-user-tie',    'value' => $stats['candidats'],   'label' => 'Candidates'],
                ['icon' => 'fas fa-building',    'value' => $stats['entreprises'], 'label' => 'Companies'],
            ] as $stat)
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="{{ $stat['icon'] }} text-white text-xs"></i>
                    </div>
                    <div class="text-left">
                        <div class="text-xl font-bold">
                            {{ number_format($stat['value']) }}
                        </div>
                        <div class="text-xs text-gray-400">{{ $stat['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

{{-- ══════════════════════ 2. BANDE PARTENAIRES ═══════════════════════ --}}
<section class="bg-white py-6 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-wrap items-center justify-center gap-10 md:gap-16">
            @foreach(['Spotify','Slack','Adobe','Asana','Linear'] as $brand)
                <span class="text-gray-400 font-bold text-base tracking-wide
                             hover:text-primary transition-colors cursor-default">
                    {{ $brand }}
                </span>
            @endforeach
        </div>
    </div>
</section>

{{-- ══════════════════════ 3. OFFRES RÉCENTES ═════════════════════════ --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- En-tête de section --}}
        <div class="flex items-start justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Recent Jobs Available</h2>
                <p class="text-gray-500 text-sm mt-1">
                    As job seekers guide you forward toward your next career milestone.
                </p>
            </div>
            <a href="{{ route('jobs.index') }}"
               class="text-primary text-sm font-medium hover:underline
                      flex items-center gap-1 flex-shrink-0 mt-1">
                View all <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        {{-- Liste des offres --}}
        <div class="space-y-3">
            @forelse($offres as $offre)
                <div class="job-card bg-white border border-gray-100 rounded-xl p-5
                            flex flex-col sm:flex-row sm:items-center gap-4 transition-shadow">

                    {{-- Logo entreprise --}}
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-gray-100
                                    flex items-center justify-center border border-gray-100">
                            @if($offre->recruteur?->recruteur?->logo_path)
                                <img src="{{ asset('storage/' . $offre->recruteur->recruteur->logo_path) }}"
                                     alt="{{ $offre->recruteur->recruteur->raison_sociale }}"
                                     class="w-full h-full object-cover">
                            @else
                                {{-- Icône colorée par défaut --}}
                                <div class="w-full h-full bg-primary-light flex items-center justify-center">
                                    <i class="fas fa-building text-primary text-sm"></i>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Infos de l'offre --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                {{-- Temps depuis publication --}}
                                <p class="text-xs text-gray-400 mb-1">
                                    {{ $offre->publiee_depuis }}
                                </p>
                                <h3 class="font-semibold text-gray-900 text-base leading-tight">
                                    {{ $offre->titre }}
                                </h3>
                                <p class="text-gray-500 text-sm mt-0.5">
                                    {{ $offre->recruteur?->recruteur?->raison_sociale ?? 'Entreprise' }}
                                </p>
                            </div>
                            {{-- Bookmark --}}
                            <button class="text-gray-300 hover:text-primary transition-colors flex-shrink-0 mt-1">
                                <i class="far fa-bookmark text-lg"></i>
                            </button>
                        </div>

                        {{-- Tags --}}
                        <div class="flex flex-wrap gap-2 mt-3">
                            @if($offre->categorie)
                                <span class="inline-flex items-center gap-1.5 text-xs text-gray-500
                                             bg-gray-50 rounded-full px-3 py-1 border border-gray-100">
                                    <i class="fas fa-th-large text-[9px]"></i>
                                    {{ $offre->categorie->nom }}
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1.5 text-xs text-gray-500
                                         bg-gray-50 rounded-full px-3 py-1 border border-gray-100">
                                <i class="far fa-clock text-[9px]"></i>
                                {{ $offre->type_contrat }}
                            </span>
                            @if($offre->salaire_min || $offre->salaire_max)
                                <span class="inline-flex items-center gap-1.5 text-xs text-gray-500
                                             bg-gray-50 rounded-full px-3 py-1 border border-gray-100">
                                    <i class="fas fa-money-bill-wave text-[9px]"></i>
                                    {{ $offre->salaire_formate }}
                                </span>
                            @endif
                            @if($offre->localisation)
                                <span class="inline-flex items-center gap-1.5 text-xs text-gray-500
                                             bg-gray-50 rounded-full px-3 py-1 border border-gray-100">
                                    <i class="fas fa-map-marker-alt text-[9px]"></i>
                                    {{ $offre->localisation }}
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Bouton CTA --}}
                    <div class="flex-shrink-0">
                        <a href="{{ route('jobs.show', $offre) }}"
                           class="inline-block bg-primary text-white text-sm font-semibold
                                  px-5 py-2.5 rounded-lg hover:bg-primary-dark
                                  transition-colors whitespace-nowrap">
                            Job Details
                        </a>
                    </div>

                </div>
            @empty
                {{-- Skeleton — DB vide ou aucune offre active --}}
                @for($i = 0; $i < 5; $i++)
                    <div class="border border-gray-100 rounded-xl p-5 flex gap-4 animate-pulse">
                        <div class="w-12 h-12 bg-gray-200 rounded-xl flex-shrink-0"></div>
                        <div class="flex-1 space-y-3">
                            <div class="h-3 bg-gray-200 rounded w-1/4"></div>
                            <div class="h-4 bg-gray-200 rounded w-1/3"></div>
                            <div class="h-3 bg-gray-100 rounded w-1/5"></div>
                            <div class="flex gap-2 mt-2">
                                <div class="h-6 bg-gray-100 rounded-full w-20"></div>
                                <div class="h-6 bg-gray-100 rounded-full w-16"></div>
                                <div class="h-6 bg-gray-100 rounded-full w-28"></div>
                            </div>
                        </div>
                        <div class="w-24 h-10 bg-gray-200 rounded-lg flex-shrink-0 self-center"></div>
                    </div>
                @endfor
            @endforelse
        </div>

    </div>
</section>

{{-- ══════════════════════ 4. BROWSE BY CATEGORY ══════════════════════ --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-10">
            <h2 class="text-2xl font-bold text-gray-900">Browse by Category</h2>
            <p class="text-gray-500 text-sm mt-2 max-w-lg mx-auto">
                Find the job that fits your skills and interests in your desired industry.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @forelse($categories as $categorie)
                <a href="{{ route('jobs.index', ['categorie' => $categorie->id]) }}"
                   class="cat-card bg-white rounded-xl p-6 text-center border border-gray-100
                          hover:shadow-md transition-all group">
                    {{-- Icône --}}
                    <div class="w-12 h-12 bg-primary-light rounded-xl flex items-center
                                justify-center mx-auto mb-3 group-hover:bg-primary transition-colors">
                        <i class="{{ $categorie->icone ?? 'fas fa-briefcase' }}
                                  text-primary group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="font-semibold text-gray-800 text-sm mb-1">
                        {{ $categorie->nom }}
                    </h3>
                    <span class="text-xs text-gray-400">
                        {{ $categorie->offres_count }}
                        job{{ $categorie->offres_count !== 1 ? 's' : '' }}
                    </span>
                </a>
            @empty
                {{-- Fallback avec les données du Figma --}}
                @foreach([
                    ['nom' => 'Agriculture',        'icone' => 'fas fa-seedling'],
                    ['nom' => 'Production Métal',   'icone' => 'fas fa-industry'],
                    ['nom' => 'Commerce',            'icone' => 'fas fa-store'],
                    ['nom' => 'Construction',        'icone' => 'fas fa-hard-hat'],
                    ['nom' => 'Hôtels & Tourisme',   'icone' => 'fas fa-hotel'],
                    ['nom' => 'Éducation',           'icone' => 'fas fa-graduation-cap'],
                    ['nom' => 'Services Financiers', 'icone' => 'fas fa-chart-line'],
                    ['nom' => 'Transport',           'icone' => 'fas fa-truck'],
                ] as $cat)
                    <div class="bg-white rounded-xl p-6 text-center border border-gray-100">
                        <div class="w-12 h-12 bg-primary-light rounded-xl flex items-center
                                    justify-center mx-auto mb-3">
                            <i class="{{ $cat['icone'] }} text-primary"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800 text-sm mb-1">{{ $cat['nom'] }}</h3>
                        <span class="text-xs text-gray-400">Bientôt disponible</span>
                    </div>
                @endforeach
            @endforelse
        </div>

    </div>
</section>

{{-- ══════════════════════ 5. SECTION ENTREPRISE ══════════════════════ --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            {{-- Image --}}
            <div class="rounded-2xl overflow-hidden bg-gray-200 h-72 lg:h-80">
                <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400
                            flex items-center justify-center">
                    <i class="fas fa-city text-white text-7xl opacity-40"></i>
                </div>
            </div>

            {{-- Texte + stats --}}
            <div>
                <h2 class="text-3xl font-bold text-gray-900 leading-snug mb-4">
                    Good Life Begins With<br>A Good Company
                </h2>
                <p class="text-gray-500 text-sm leading-relaxed mb-8">
                    Aliquam ac diam vitae ipsum orci aliquam. Orci varius natoque penatibus
                    et magnis dis parturient montes, nascetur ridiculus mus.
                    Morbi et magna magna. Integer volutpat luctus nunc.
                </p>

                {{-- Statistiques --}}
                <div class="grid grid-cols-3 gap-6 mb-8 py-6 border-y border-gray-100">
                    @foreach([
                        ['value' => '12k+', 'label' => 'Clients worldwide'],
                        ['value' => '20k+', 'label' => 'Active resume'],
                        ['value' => '18k+', 'label' => 'Companies'],
                    ] as $stat)
                        <div>
                            <div class="text-2xl font-bold text-primary">{{ $stat['value'] }}</div>
                            <div class="text-xs text-gray-400 mt-1">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>

                {{-- Boutons --}}
                <div class="flex gap-4">
                    <a href="{{ route('jobs.index') }}"
                       class="bg-primary text-white px-6 py-3 rounded-lg text-sm
                              font-semibold hover:bg-primary-dark transition-colors">
                        Search Job
                    </a>
                    <a href="#"
                       class="border border-gray-300 text-gray-700 px-6 py-3 rounded-lg
                              text-sm font-semibold hover:border-primary hover:text-primary
                              transition-colors">
                        Learn More
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ═══════════════════════ 6. BANDEAU CTA SOMBRE ════════════════════ --}}
<section class="py-20 bg-gray-900 relative overflow-hidden">
    {{-- Overlay décoratif --}}
    <div class="absolute inset-0 opacity-10">
        <div class="absolute right-0 top-0 w-1/2 h-full
                    bg-gradient-to-l from-primary to-transparent"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-lg">
            <h2 class="text-3xl md:text-4xl font-bold text-white leading-tight mb-4">
                Create A Better<br>Future For Yourself
            </h2>
            <p class="text-gray-400 text-sm leading-relaxed mb-8">
                Take control of your career. Find jobs that match your skills and ambitions.
                Join thousands of candidates who found their dream job on our platform.
            </p>
            <a href="{{ route('jobs.index') }}"
               class="inline-block bg-primary text-white px-8 py-3 rounded-lg
                      text-sm font-semibold hover:bg-primary-dark transition-colors">
                Learn More
            </a>
        </div>
    </div>
</section>

{{-- ══════════════════════ 7. TÉMOIGNAGES ════════════════════════════ --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-10">
            <h2 class="text-2xl font-bold text-gray-900">Testimonials from Our Customers</h2>
            <p class="text-gray-500 text-sm mt-2">
                See what our satisfied users say about their experience.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                [
                    'title' => 'Amazing services',
                    'text'  => 'Amet consectetur adipiscing elit sed do eiusmod. Enim facilisis vitae diam sit etiam adipiscing cursus tincidunt.',
                    'name'  => 'Maria Kha',
                    'role'  => 'Happy Client',
                ],
                [
                    'title' => 'Everything simple',
                    'text'  => 'Amet facilisi pellentesque adipiscing vitae. Velit laoreet eget diam volutpat lorem est mauris odio.',
                    'name'  => 'Krista Nestor',
                    'role'  => 'Happy Client',
                ],
                [
                    'title' => 'Awesome, thank you!',
                    'text'  => 'Metus sit amet tellus ultrices posuere consequat. Tristique nascetur sapien amet facilisis pellentesque.',
                    'name'  => 'Dan Coleman',
                    'role'  => 'Happy Client',
                ],
            ] as $t)
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-100 relative">
                    {{-- Étoiles --}}
                    <div class="flex gap-0.5 mb-4">
                        @for($i = 0; $i < 5; $i++)
                            <i class="fas fa-star text-yellow-400 text-sm"></i>
                        @endfor
                    </div>
                    <h4 class="font-semibold text-gray-800 text-sm mb-2">{{ $t['title'] }}</h4>
                    <p class="text-gray-500 text-xs leading-relaxed mb-5">{{ $t['text'] }}</p>

                    {{-- Auteur --}}
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-primary rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-white text-xs font-bold">
                                {{ strtoupper(substr($t['name'], 0, 1)) }}
                            </span>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-gray-800">{{ $t['name'] }}</div>
                            <div class="text-xs text-gray-400">{{ $t['role'] }}</div>
                        </div>
                    </div>

                    {{-- Guillemet décoratif --}}
                    <div class="absolute bottom-4 right-5 text-5xl text-primary opacity-10
                                font-serif leading-none select-none">"</div>
                </div>
            @endforeach
        </div>

    </div>
</section>

{{-- ══════════════════════ 8. NEWS & BLOG ════════════════════════════ --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex items-start justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">News and Blog</h2>
                <p class="text-gray-500 text-sm mt-1">
                    Please follow and stay up to date on what we have to share.
                </p>
            </div>
            <a href="#" class="text-primary text-sm font-medium hover:underline
                               flex items-center gap-1 mt-1 flex-shrink-0">
                View all <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach([
                [
                    'tag'   => 'Retail',
                    'date'  => '14 March 2024',
                    'title' => 'Revitalizing Workplace Morale: Innovative Tactics For Boosting Employee Engagement in 2024',
                    'color' => 'bg-blue-500',
                ],
                [
                    'tag'   => 'Blog',
                    'date'  => '14 March 2024',
                    'title' => 'How To Avoid The Top Six Most Common Job Interview Mistakes',
                    'color' => 'bg-primary',
                ],
            ] as $article)
                <article class="bg-white rounded-xl overflow-hidden border border-gray-100
                                hover:shadow-md transition-shadow group">
                    {{-- Thumbnail --}}
                    <div class="h-44 bg-gradient-to-br from-gray-200 to-gray-300 relative">
                        <span class="absolute top-3 left-3 {{ $article['color'] }} text-white
                                     text-xs font-semibold px-3 py-1 rounded-full">
                            {{ $article['tag'] }}
                        </span>
                    </div>
                    {{-- Contenu --}}
                    <div class="p-5">
                        <p class="text-gray-400 text-xs mb-2">
                            <i class="far fa-calendar-alt mr-1"></i>{{ $article['date'] }}
                        </p>
                        <h3 class="font-semibold text-gray-800 text-sm leading-snug mb-3
                                   group-hover:text-primary transition-colors line-clamp-2">
                            {{ $article['title'] }}
                        </h3>
                        <a href="#"
                           class="text-primary text-xs font-semibold hover:underline
                                  inline-flex items-center gap-1">
                            Read More <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

    </div>
</section>

@endsection