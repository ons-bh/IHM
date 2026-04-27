@extends('layouts.app')

@section('title', 'My Profile — Job Portal')

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">My Profile</h1>
            <p class="text-gray-500 mt-1">Complete your profile to attract more recruiters.</p>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('candidat.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            {{-- Basic Information --}}
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fas fa-user-circle text-primary"></i> Basic Information
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                        <input type="text" value="{{ auth()->user()->name }}" disabled class="w-full px-4 py-3 rounded-xl border border-gray-100 bg-gray-50 text-gray-500 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                        <input type="email" value="{{ auth()->user()->email }}" disabled class="w-full px-4 py-3 rounded-xl border border-gray-100 bg-gray-50 text-gray-500 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Specialization</label>
                        <input type="text" name="specialite" value="{{ old('specialite', $profile->specialite ?? '') }}" placeholder="e.g. Full Stack Developer" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Highest Degree</label>
                        <input type="text" name="diplome" value="{{ old('diplome', $profile->diplome ?? '') }}" placeholder="e.g. Master in CS" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Experience Level</label>
                        <select name="experience" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                            <option value="">Select Level</option>
                            @foreach(['Junior','Intermediate','Senior','Lead'] as $level)
                                <option value="{{ $level }}" {{ old('experience', $profile->experience ?? '') === $level ? 'selected' : '' }}>{{ $level }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">City</label>
                        <input type="text" name="ville" value="{{ old('ville', $profile->ville ?? '') }}" placeholder="e.g. Tunis" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                    </div>
                </div>
            </div>

            {{-- Professional Profile --}}
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fas fa-id-card text-primary"></i> Professional Profile
                </h2>

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Skills (comma separated)</label>
                        <input type="text" name="competences" value="{{ old('competences', is_array($profile->competences ?? null) ? implode(', ', $profile->competences) : '') }}" placeholder="PHP, Laravel, Vue.js, MySQL" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">LinkedIn Profile URL</label>
                        <input type="url" name="linkedin" value="{{ old('linkedin', $profile->linkedin ?? '') }}" placeholder="https://linkedin.com/in/..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Bio / Summary</label>
                        <textarea name="bio" rows="4" placeholder="Briefly describe yourself..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary">{{ old('bio', $profile->bio ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Documents --}}
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fas fa-file-alt text-primary"></i> Documents
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Profile Photo</label>
                        @if($profile->photo_path ?? false)
                            <img src="{{ asset('storage/' . $profile->photo_path) }}" class="w-20 h-20 rounded-xl object-cover mb-3 border border-gray-100">
                        @endif
                        <input type="file" name="photo" class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-light file:text-primary hover:file:bg-primary hover:file:text-white transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">CV / Resume (PDF)</label>
                        @if($profile->cv_path ?? false)
                            <div class="mb-3">
                                <a href="{{ asset('storage/' . $profile->cv_path) }}" target="_blank" class="text-xs font-medium text-primary hover:underline flex items-center gap-1">
                                    <i class="fas fa-file-pdf"></i> View Current CV
                                </a>
                            </div>
                        @endif
                        <input type="file" name="cv" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-light file:text-primary hover:file:bg-primary hover:file:text-white transition-all">
                        <p class="text-[10px] text-gray-400 mt-1">Max 20MB (PDF, DOC, DOCX, Image)</p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-primary text-white font-bold px-8 py-3 rounded-xl hover:bg-primary-dark transition-colors shadow-lg shadow-primary/20">
                    Save Changes
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
