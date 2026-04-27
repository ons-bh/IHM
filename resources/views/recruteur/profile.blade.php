@extends('layouts.app')

@section('title', 'Company Profile — Job Portal')

@section('content')

<div class="flex min-h-screen bg-gray-100">

    {{-- Sidebar (Reuse logic from dashboard) --}}
    @include('recruteur.partials.sidebar')

    {{-- Main Content --}}
    <main class="flex-1 p-8">
        
        <div class="mb-10">
            <h1 class="text-3xl font-extrabold text-gray-900 uppercase tracking-widest relative inline-block">
                Company Profile
                <span class="absolute -bottom-3 left-0 w-12 h-1 bg-primary rounded-full"></span>
            </h1>
            <p class="text-gray-500 text-sm mt-4 font-medium uppercase tracking-wider">Manage your company information and branding.</p>
        </div>

        @if(session('success'))
            <div class="mb-8 bg-emerald-50 border border-emerald-200 text-emerald-700 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-sm">
                <i class="fas fa-check-circle text-lg"></i>
                <span class="font-bold text-sm uppercase tracking-wide">{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('recruteur.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8 max-w-5xl">
            @csrf
            @method('PUT')

            {{-- Basic Info --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 bg-indigo-50 text-primary rounded-xl flex items-center justify-center">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h2 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em]">General Information</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Company Name</label>
                        <input type="text" name="raison_sociale" value="{{ old('raison_sociale', $profile->raison_sociale) }}" 
                               class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-white text-sm font-bold text-gray-700 focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Tax Number (Matricule Fiscal)</label>
                        <input type="text" name="matricule_fiscal" value="{{ old('matricule_fiscal', $profile->matricule_fiscal) }}" 
                               class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-white text-sm font-bold text-gray-700 focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Industry Sector</label>
                        <input type="text" name="secteur_activite" value="{{ old('secteur_activite', $profile->secteur_activite) }}" 
                               placeholder="e.g. Technology" 
                               class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-white text-sm font-bold text-gray-700 focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Company Size (employees)</label>
                        <input type="number" name="taille_entreprise" value="{{ old('taille_entreprise', $profile->taille_entreprise) }}" 
                               placeholder="e.g. 50" 
                               class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-white text-sm font-bold text-gray-700 focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all">
                    </div>
                </div>
            </div>

            {{-- Location & Web --}}
            <div class="bg-gray-100 p-8 rounded-3xl shadow-sm border border-gray-100">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h2 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em]">Location & Online Presence</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Website URL</label>
                        <input type="url" name="site_web" value="{{ old('site_web', $profile->site_web) }}" 
                               placeholder="https://company.com" 
                               class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-white text-sm font-bold text-gray-700 focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">City</label>
                        <input type="text" name="ville" value="{{ old('ville', $profile->ville) }}" 
                               placeholder="e.g. Tunis" 
                               class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-white text-sm font-bold text-gray-700 focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Full Address</label>
                        <input type="text" name="adresse" value="{{ old('adresse', $profile->adresse) }}" 
                               placeholder="Street address..." 
                               class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-white text-sm font-bold text-gray-700 focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all">
                    </div>
                </div>
            </div>

            {{-- Logo & Description --}}
            <div class="bg-gray-100 p-8 rounded-3xl shadow-sm border border-gray-100">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <h2 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em]">Branding</h2>
                </div>

                <div class="space-y-8">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Company Logo</label>
                        <div class="flex items-center gap-8">
                            <div class="w-24 h-24 rounded-3xl overflow-hidden bg-white border border-gray-200 flex items-center justify-center shadow-inner group relative">
                                @if($profile->logo_path)
                                    <img src="{{ asset('storage/' . $profile->logo_path) }}" class="w-full h-full object-contain p-2">
                                @else
                                    <i class="fas fa-building text-gray-200 text-3xl"></i>
                                @endif
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <i class="fas fa-camera text-white"></i>
                                </div>
                            </div>
                            <div class="flex-1">
                                <input type="file" name="logo" 
                                       class="text-xs text-gray-400 font-bold uppercase tracking-widest
                                              file:mr-6 file:py-3 file:px-6 file:rounded-xl file:border-0 
                                              file:text-[10px] file:font-black file:uppercase file:tracking-widest
                                              file:bg-primary/10 file:text-primary hover:file:bg-primary hover:file:text-white transition-all cursor-pointer">
                                <p class="text-[10px] text-gray-400 mt-3 font-medium uppercase tracking-wide italic">JPG, PNG or WEBP. Max 2MB.</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Company Description</label>
                        <textarea name="description_entreprise" rows="6" 
                                  class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-white text-sm font-bold text-gray-700 focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all">{{ old('description_entreprise', $profile->description_entreprise) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" 
                        class="bg-gray-900 text-white font-black text-xs uppercase tracking-[0.2em] px-12 py-5 rounded-2xl hover:bg-black transition-all shadow-xl shadow-black/10 active:scale-95">
                    Update Profile
                </button>
            </div>
        </form>

    </main>
</div>

@endsection
