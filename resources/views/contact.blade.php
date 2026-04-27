@extends('layouts.app')

@section('title', 'Contact Us — Job Portal')

@section('content')

{{-- ── Hero Banner ── --}}
<section class="bg-gray-100 py-16 text-center border-b border-gray-200">
    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 uppercase tracking-widest relative inline-block">
        Contact Us
        <span class="absolute -bottom-4 left-1/2 -translate-x-1/2 w-12 h-1 bg-primary rounded-full"></span>
    </h1>
    <p class="text-gray-500 mt-8 max-w-lg mx-auto px-4">Have questions? We're here to help you find your dream career.</p>
</section>

{{-- ── Contact Form Section ── --}}
<section class="py-20 bg-transparent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            
            {{-- Left Side: Info --}}
            <div class="bg-gray-100 p-10 rounded-3xl shadow-sm border border-gray-100">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Get in Touch</h2>
                <p class="text-gray-600 mb-10">
                    Feel free to contact us anytime. We will get back to you as soon as possible.
                </p>

                <div class="space-y-8">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-primary-light text-primary rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Our Location</h4>
                            <p class="text-gray-500 text-sm mt-1">Avenue Habib Bourguiba, Tunis, Tunisie</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-primary-light text-primary rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Phone Number</h4>
                            <p class="text-gray-500 text-sm mt-1">+216 71 000 000</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-primary-light text-primary rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Email Address</h4>
                            <p class="text-gray-500 text-sm mt-1">contact@ihm.tn</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Side: Form --}}
            <div class="bg-gray-100 p-8 rounded-3xl border border-gray-100 shadow-sm">
                <form action="#" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">First Name</label>
                            <input type="text" placeholder="John" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary transition-colors bg-gray-50">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Last Name</label>
                            <input type="text" placeholder="Doe" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary transition-colors bg-gray-50">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                        <input type="email" placeholder="john@example.com" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary transition-colors bg-gray-50">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Message</label>
                        <textarea rows="5" placeholder="How can we help you?" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary transition-colors bg-gray-50"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-primary text-white font-bold py-4 rounded-xl hover:bg-primary-dark transition-colors shadow-lg shadow-primary/20">
                        Send Message
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

@endsection
