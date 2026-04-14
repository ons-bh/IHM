@extends('layouts.app')

@section('title', 'Interview Details — Job Portal')

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Interview Details</h1>
                <p class="text-gray-500 text-sm mt-0.5">For job: <span class="font-medium text-primary">{{ $entretien->candidature->offre->titre }}</span> with recruiter: <span class="font-medium text-primary">{{ $entretien->candidature->offre->recruteur->name }}</span></p>
            </div>
            <a href="{{ route('candidat.entretiens') }}" class="bg-gray-200 text-gray-700 font-bold px-5 py-2 rounded-lg hover:bg-gray-300 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Back to Interviews
            </a>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 space-y-6">
            <div>
                <p class="text-sm font-medium text-gray-500">Date & Time</p>
                <p class="text-lg font-bold text-gray-900">{{ $entretien->date_entretien->format('d M Y H:i') }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Type</p>
                <p class="text-lg font-bold text-gray-900">{{ $entretien->type }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Location / Link</p>
                <p class="text-lg font-bold text-gray-900">{{ $entretien->lieu }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Status</p>
                <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $entretien->badge_classe }}">
                    {{ $entretien->statut_label }}
                </span>
            </div>
            @if($entretien->notes_recruteur)
                <div>
                    <p class="text-sm font-medium text-gray-500">Recruiter Notes</p>
                    <div class="bg-gray-50 p-4 rounded-xl text-gray-700 text-sm leading-relaxed">
                        {{ $entretien->notes_recruteur }}
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
