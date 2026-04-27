@extends('layouts.app')

@section('title', 'Application Details — Job Portal')

@section('content')
<div class="flex min-h-screen bg-gray-100">
    @include('recruteur.partials.sidebar')
    <main class="flex-1 p-6 lg:p-8">
        
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Application Details</h1>
                <p class="text-gray-500 text-sm mt-0.5">Review candidate's application for "{{ $candidature->offre->titre }}".</p>
            </div>
            <a href="{{ route('recruteur.candidatures') }}" class="bg-gray-200 text-gray-700 font-bold px-5 py-2 rounded-lg hover:bg-gray-300 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Back to Applications
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left Column: Candidate & Application Info --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Candidate Info --}}
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fas fa-user-circle text-primary"></i> Candidate Information
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Name</p>
                            <p class="font-medium text-gray-900">{{ $candidature->candidat->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Email</p>
                            <p class="font-medium text-gray-900">{{ $candidature->candidat->email }}</p>
                        </div>
                        @if($candidature->candidat->profileCandidat)
                            <div>
                                <p class="text-sm text-gray-500">Speciality</p>
                                <p class="font-medium text-gray-900">{{ $candidature->candidat->profileCandidat->specialite ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Experience</p>
                                <p class="font-medium text-gray-900">{{ $candidature->candidat->profileCandidat->experience ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">LinkedIn</p>
                                <p class="font-medium text-gray-900">
                                    @if($candidature->candidat->profileCandidat->linkedin)
                                        <a href="{{ $candidature->candidat->profileCandidat->linkedin }}" target="_blank" class="text-primary hover:underline">View Profile</a>
                                    @else
                                        N/A
                                    @endif
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Application Info --}}
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fas fa-file-alt text-primary"></i> Application Details
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Job Title</p>
                            <p class="font-medium text-gray-900">{{ $candidature->offre->titre }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Submitted On</p>
                            <p class="font-medium text-gray-900">
                                {{ $candidature->date_soumission ? $candidature->date_soumission->format('d M Y H:i') : 'N/A' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $candidature->badge_classe }}">
                                {{ $candidature->statut_label }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Motivation Letter</p>
                            @if(str_starts_with($candidature->lettre_motivation, 'FILE:'))
                                <a href="{{ asset('storage/' . str_replace('FILE:', '', $candidature->lettre_motivation)) }}" 
                                   target="_blank" class="text-primary hover:underline flex items-center gap-2 mt-2">
                                    <i class="fas fa-file-pdf"></i> View Motivation Letter (File)
                                </a>
                            @else
                                <div class="bg-gray-50 p-4 rounded-xl text-gray-700 text-sm leading-relaxed mt-2">
                                    {{ $candidature->lettre_motivation }}
                                </div>
                            @endif
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Candidate CV</p>
                            @if($candidature->cv_path)
                                <a href="{{ asset('storage/' . $candidature->cv_path) }}" target="_blank" class="text-primary hover:underline flex items-center gap-2">
                                    <i class="fas fa-file-pdf"></i> View CV
                                </a>
                            @else
                                <p class="text-gray-500">No CV provided.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Actions & Status --}}
            <div class="lg:col-span-1 space-y-6">
                {{-- Actions --}}
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Actions</h2>
                    <div class="space-y-3">
                        @if($candidature->estEnAttente())
                            <form action="{{ route('recruteur.candidatures.accept', $candidature) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-green-500 text-white font-bold py-3 rounded-xl hover:bg-green-600 transition-colors">
                                    <i class="fas fa-check-circle mr-2"></i> Accept Application
                                </button>
                            </form>
                            <form action="{{ route('recruteur.candidatures.reject', $candidature) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-red-500 text-white font-bold py-3 rounded-xl hover:bg-red-600 transition-colors">
                                    <i class="fas fa-times-circle mr-2"></i> Reject Application
                                </button>
                            </form>
                            <form action="{{ route('recruteur.candidatures.block', $candidature) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-gray-700 text-white font-bold py-3 rounded-xl hover:bg-gray-800 transition-colors">
                                    <i class="fas fa-ban mr-2"></i> Block Candidate
                                </button>
                            </form>
                        @elseif($candidature->estAcceptee())
                            <button class="w-full bg-green-500 text-white font-bold py-3 rounded-xl cursor-not-allowed opacity-75">
                                <i class="fas fa-check-circle mr-2"></i> Application Accepted
                            </button>
                            <a href="{{ route('recruteur.entretiens.create', $candidature) }}" class="w-full bg-primary text-white font-bold py-3 rounded-xl hover:bg-primary-dark transition-colors text-center block mt-3">
                                <i class="fas fa-calendar-plus mr-2"></i> Schedule Interview
                            </a>
                        @elseif($candidature->estRefusee())
                            <button class="w-full bg-red-500 text-white font-bold py-3 rounded-xl cursor-not-allowed opacity-75">
                                <i class="fas fa-times-circle mr-2"></i> Application Rejected
                            </button>
                        @elseif($candidature->estBloquee())
                            <button class="w-full bg-gray-700 text-white font-bold py-3 rounded-xl cursor-not-allowed opacity-75">
                                <i class="fas fa-ban mr-2"></i> Candidate Blocked
                            </button>
                        @endif
                    </div>
                </div>

                {{-- Interview History --}}
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Interview History</h2>
                    @forelse($candidature->entretiens as $entretien)
                        <div class="mb-4 p-4 border border-gray-100 rounded-xl">
                            <p class="font-medium text-gray-900">
                                Date: {{ $entretien->date_entretien ? $entretien->date_entretien->format('d M Y H:i') : 'N/A' }}
                            </p>
                            <p class="text-sm text-gray-600">Type: {{ $entretien->type ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-600">Location: {{ $entretien->lieu ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-600">Status: {{ $entretien->statut ?? 'N/A' }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">No interviews scheduled yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </main>
</div>
@endsection