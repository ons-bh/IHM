@extends('layouts.app')

@section('title', 'Schedule Interview — Job Portal')

@section('content')
<div class="flex min-h-screen bg-gray-100">
    @include('recruteur.partials.sidebar')
    <main class="flex-1 p-6 lg:p-8">
        
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Schedule Interview</h1>
                <p class="text-gray-500 text-sm mt-0.5">For candidate: <span class="font-medium text-primary">{{ $candidature->candidat->name }}</span> for job: <span class="font-medium text-primary">{{ $candidature->offre->titre }}</span></p>
            </div>
            <a href="{{ route('recruteur.candidatures.show', $candidature) }}" class="bg-gray-200 text-gray-700 font-bold px-5 py-2 rounded-lg hover:bg-gray-300 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Back to Application
            </a>
        </div>

        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center gap-3">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('recruteur.entretiens.store', $candidature) }}" method="POST" class="space-y-8 max-w-4xl">
            @csrf

            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Interview Details</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Interview Date & Time</label>
                        <input type="datetime-local" name="date_heure" value="{{ old('date_heure') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                        @error('date_heure') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Interview Type</label>
                        <select name="type" id="type_select" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                            <option value="visioconference" {{ old('type') == 'visioconference' ? 'selected' : '' }}>Visioconférence</option>
                            <option value="presentiel" {{ old('type') == 'presentiel' ? 'selected' : '' }}>Présentiel</option>
                            <option value="telephonique" {{ old('type') == 'telephonique' ? 'selected' : '' }}>Téléphonique</option>
                        </select>
                        @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div id="lieu_field" class="md:col-span-2 hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Location Address</label>
                        <input type="text" name="lieu" value="{{ old('lieu') }}" placeholder="Enter office address" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                        @error('lieu') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div id="meet_field" class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Meeting Link</label>
                        <input type="url" name="lien_meet" value="{{ old('lien_meet') }}" placeholder="https://meet.google.com/..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                        @error('lien_meet') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Recruiter Notes (Optional)</label>
                        <textarea name="notes" rows="4" placeholder="Any specific instructions or notes for the candidate..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">{{ old('notes') }}</textarea>
                        @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-primary text-white font-bold px-8 py-3 rounded-xl hover:bg-primary-dark transition-colors shadow-lg shadow-primary/20">
                    Plan Interview
                </button>
            </div>
        </form>

    </main>
</div>
@endsection
