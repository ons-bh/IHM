@extends('layouts.app')

@section('title', 'My Application — ' . $candidature->offre->titre)

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Application Details</h1>
                <p class="text-gray-500 mt-1">Status: 
                    <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $candidature->badge_classe }}">
                        {{ $candidature->statut_label }}
                    </span>
                </p>
            </div>
            <a href="{{ route('candidat.candidatures') }}" class="bg-white border border-gray-200 text-gray-700 font-bold px-5 py-2 rounded-lg hover:bg-gray-50 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> My Applications
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                {{-- Job Info --}}
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Job Information</h2>
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 bg-primary-light flex items-center justify-center rounded-xl text-primary">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">{{ $candidature->offre->titre }}</h3>
                            <p class="text-sm text-gray-500">{{ $candidature->offre->recruteur->recruteur?->raison_sociale ?? $candidature->offre->recruteur->name }}</p>
                        </div>
                    </div>
                    <a href="{{ route('jobs.show', $candidature->offre) }}" class="text-primary text-sm font-medium hover:underline">View job description →</a>
                </div>

                {{-- Application Content --}}
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">My Submission</h2>
                    
                    <div class="space-y-6">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-2">Motivation Letter</p>
                            @if(str_starts_with($candidature->lettre_motivation, 'FILE:'))
                                <a href="{{ asset('storage/' . str_replace('FILE:', '', $candidature->lettre_motivation)) }}" 
                                   target="_blank" class="text-primary hover:underline flex items-center gap-2">
                                    <i class="fas fa-file-pdf"></i> View Submitted Motivation Letter (File)
                                </a>
                            @else
                                <div class="bg-gray-50 p-4 rounded-xl text-gray-700 text-sm leading-relaxed">
                                    {{ $candidature->lettre_motivation }}
                                </div>
                            @endif
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-2">Submitted CV</p>
                            <a href="{{ asset('storage/' . $candidature->cv_path) }}" target="_blank" class="text-primary hover:underline flex items-center gap-2">
                                <i class="fas fa-file-pdf"></i> View Submitted CV
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1 space-y-6">
                {{-- Status & Timeline --}}
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Timeline</h2>
                    <div class="space-y-4">
                        <div class="flex gap-3">
                            <div class="w-2 h-2 rounded-full bg-green-500 mt-1.5"></div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">Submitted</p>
                                <p class="text-xs text-gray-500">{{ $candidature->date_soumission->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                        {{-- Add more timeline points if needed (e.g. reviewed, interview scheduled) --}}
                    </div>
                </div>

                {{-- Interviews --}}
                @if($candidature->entretiens->count() > 0)
                    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Scheduled Interviews</h2>
                        <div class="space-y-4">
                            @foreach($candidature->entretiens as $entretien)
                                <div class="p-4 bg-primary-light rounded-xl border border-primary/10">
                                    <p class="text-sm font-bold text-primary">{{ $entretien->date_entretien->format('d M Y H:i') }}</p>
                                    <p class="text-xs text-primary/80 mt-1">{{ $entretien->type }}</p>
                                    <a href="{{ route('candidat.entretiens.show', $entretien) }}" class="text-xs font-bold text-primary hover:underline mt-2 block">View details</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
