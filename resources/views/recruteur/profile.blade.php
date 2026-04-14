@extends('layouts.app')

@section('title', 'Company Profile — Job Portal')

@section('content')

<div class="flex min-h-screen bg-gray-50">

    {{-- Sidebar (Reuse logic from dashboard) --}}
    @include('recruteur.partials.sidebar')

    {{-- Main Content --}}
    <main class="flex-1 p-6 lg:p-8">
        
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Company Profile</h1>
            <p class="text-gray-500 text-sm mt-0.5">Manage your company information and branding.</p>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('recruteur.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8 max-w-4xl">
            @csrf
            @method('PUT')

            {{-- Basic Info --}}
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold text-gray-900 mb-6">General Information</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Company Name</label>
                        <input type="text" name="raison_sociale" value="{{ old('raison_sociale', $profile->raison_sociale) }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tax Number (Matricule Fiscal)</label>
                        <input type="text" name="matricule_fiscal" value="{{ old('matricule_fiscal', $profile->matricule_fiscal) }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Industry Sector</label>
                        <input type="text" name="secteur_activite" value="{{ old('secteur_activite', $profile->secteur_activite) }}" placeholder="e.g. Technology" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Company Size (employees)</label>
                        <input type="number" name="taille_entreprise" value="{{ old('taille_entreprise', $profile->taille_entreprise) }}" placeholder="e.g. 50" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                    </div>
                </div>
            </div>

            {{-- Location & Web --}}
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Location & Online Presence</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Website URL</label>
                        <input type="url" name="site_web" value="{{ old('site_web', $profile->site_web) }}" placeholder="https://company.com" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">City</label>
                        <input type="text" name="ville" value="{{ old('ville', $profile->ville) }}" placeholder="e.g. Tunis" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Address</label>
                        <input type="text" name="adresse" value="{{ old('adresse', $profile->adresse) }}" placeholder="Street address..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                    </div>
                </div>
            </div>

            {{-- Logo & Description --}}
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Branding</h2>

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Company Logo</label>
                        <div class="flex items-center gap-6">
                            <div class="w-20 h-20 rounded-2xl overflow-hidden bg-gray-50 border border-gray-100 flex items-center justify-center">
                                @if($profile->logo_path)
                                    <img src="{{ asset('storage/' . $profile->logo_path) }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fas fa-building text-gray-300 text-2xl"></i>
                                @endif
                            </div>
                            <input type="file" name="logo" class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-light file:text-primary hover:file:bg-primary hover:file:text-white transition-all">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Company Description</label>
                        <textarea name="description_entreprise" rows="6" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">{{ old('description_entreprise', $profile->description_entreprise) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-primary text-white font-bold px-8 py-3 rounded-xl hover:bg-primary-dark transition-colors shadow-lg shadow-primary/20">
                    Update Profile
                </button>
            </div>
        </form>

    </main>
</div>

@endsection
