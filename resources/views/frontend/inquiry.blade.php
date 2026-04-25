@extends('frontend.layout')

@section('title', 'Inquiry - Dt. Zalak Vaghasia | Book Your Nutrition Consultation')
@section('meta_description', 'Send an inquiry to Dt. Zalak Vaghasia for personalized diet consultation. Expert dietician in Rajkot for weight management, PCOD, diabetes, and nutrition services.')

@section('content')
<!-- Anti-spam Error Message -->
@if(session('spam_error'))
<div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3 shadow-sm">
    <div class="bg-red-100 p-2 rounded-full">
        <svg class="w-6 h-6 flex-shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
        </svg>
    </div>
    <span class="font-medium">{{ session('spam_error') }}</span>
</div>
@endif

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-green-50 via-white to-blue-50 py-20 lg:py-28 overflow-hidden">
    <!-- Decorative Background Elements -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-green-100 rounded-full blur-3xl opacity-30 animate-pulse"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-blue-100 rounded-full blur-3xl opacity-30 animate-pulse" style="animation-delay: 1s;"></div>

    <div class="container mx-auto px-4 relative z-10 text-center">
        <span class="inline-block py-1 px-3 rounded-full bg-green-100 text-green-600 text-sm font-semibold mb-4">Start Your Journey</span>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6">Book Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Consultation</span></h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">Take the first step towards a healthier you. Fill out the form below and we'll get back to you shortly.</p>
    </div>
</section>

<!-- Inquiry Form Section -->
<section class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <!-- Success Message -->
            @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3 shadow-sm animate-fade-in-down">
                <div class="bg-green-100 p-2 rounded-full">
                    <svg class="w-6 h-6 flex-shrink-0 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            @endif

            <div class="grid lg:grid-cols-3 gap-12">
                <!-- Inquiry Form -->
                <div class="lg:col-span-2 bg-white rounded-3xl shadow-xl border border-gray-100 p-8 md:p-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">Send Your Inquiry</h2>
                    <form action="{{ route('inquiry.submit') }}" method="POST" class="space-y-6" id="inquiryForm">
                        @csrf
                        
                        <!-- Anti-spam: Honeypot field (hidden from humans, bots will fill it) -->
                        <div style="position: absolute; left: -9999px;" aria-hidden="true">
                            <input type="text" name="website" tabindex="-1" autocomplete="off" value="">
                        </div>
                        
                        <!-- Anti-spam: Time validation -->
                        <input type="hidden" name="form_time" value="{{ time() }}">
                        
                        <!-- Google reCAPTCHA v3 token -->
                        <input type="hidden" name="recaptcha_token" id="recaptcha_token">

                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div class="space-y-2">
                                <label for="name" class="block text-sm font-semibold text-gray-700">Full Name *</label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all duration-300 hover:bg-white @error('name') border-red-500 bg-red-50 @enderror"
                                    placeholder="Enter your full name"
                                >
                                @error('name')
                                <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="space-y-2">
                                <label for="phone" class="block text-sm font-semibold text-gray-700">Phone Number *</label>
                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    required
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all duration-300 hover:bg-white @error('phone') border-red-500 bg-red-50 @enderror"
                                    placeholder="{{ $siteSetting->phone_number }}"
                                >
                                @error('phone')
                                <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Email -->
                            <div class="space-y-2">
                                <label for="email" class="block text-sm font-semibold text-gray-700">Email Address *</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all duration-300 hover:bg-white @error('email') border-red-500 bg-red-50 @enderror"
                                    placeholder="your.email@example.com"
                                >
                                @error('email')
                                <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>

                            <!-- Service -->
                            <div class="space-y-2">
                                <label for="service" class="block text-sm font-semibold text-gray-700">Service Interested In *</label>
                                <div class="relative">
                                    <select
                                        id="service"
                                        name="service"
                                        required
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all duration-300 hover:bg-white appearance-none @error('service') border-red-500 bg-red-50 @enderror"
                                    >
                                        <option value="">Select a service</option>
                                        <option value="Weight Management" {{ old('service') == 'Weight Management' ? 'selected' : '' }}>Weight Management</option>
                                        <option value="PCOD/PCOS Management" {{ old('service') == 'PCOD/PCOS Management' ? 'selected' : '' }}>PCOD/PCOS Management</option>
                                        <option value="Diabetes Care" {{ old('service') == 'Diabetes Care' ? 'selected' : '' }}>Diabetes Care</option>
                                        <option value="Pregnancy Nutrition" {{ old('service') == 'Pregnancy Nutrition' ? 'selected' : '' }}>Pregnancy Nutrition</option>
                                        <option value="Child Nutrition" {{ old('service') == 'Child Nutrition' ? 'selected' : '' }}>Child Nutrition</option>
                                        <option value="Sports Nutrition" {{ old('service') == 'Sports Nutrition' ? 'selected' : '' }}>Sports Nutrition</option>
                                        <option value="Thyroid Management" {{ old('service') == 'Thyroid Management' ? 'selected' : '' }}>Thyroid Management</option>
                                        <option value="Other" {{ old('service') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                                @error('service')
                                <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Message -->
                        <div class="space-y-2">
                            <label for="message" class="block text-sm font-semibold text-gray-700">Your Message *</label>
                            <textarea
                                id="message"
                                name="message"
                                rows="4"
                                required
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all duration-300 hover:bg-white resize-none @error('message') border-red-500 bg-red-50 @enderror"
                                placeholder="Tell us about your health goals and any specific concerns..."
                            >{{ old('message') }}</textarea>
                            @error('message')
                            <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            class="w-full bg-gradient-to-r from-green-600 to-blue-600 text-white px-8 py-4 rounded-xl font-bold hover:shadow-lg hover:shadow-green-500/30 transition-all duration-300 transform hover:-translate-y-1"
                        >
                            Send Inquiry
                        </button>
                    </form>
                </div>

                <!-- Contact Details -->
                <div class="space-y-8">
                    <!-- Info Cards -->
                    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 space-y-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Contact Information</h3>
                        
                        <!-- Phone -->
                        <div class="flex items-start gap-4 group">
                            <div class="bg-green-100 rounded-2xl p-4 flex-shrink-0 group-hover:bg-green-600 group-hover:text-white transition-colors duration-300 text-green-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.54 1.06l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1">Call Us</h4>
                                <p class="text-sm text-gray-500 mb-1">Mon-Sat from 10:30am</p>
                                <a href="tel:{{ preg_replace('/[^0-9]/', '', $siteSetting->phone_number) }}" class="text-green-600 hover:text-green-700 text-lg font-bold transition">{{ $siteSetting->phone_number }}</a>
                            </div>
                        </div>

                        <!-- Location -->
                        <div class="flex items-start gap-4 group">
                            <div class="bg-blue-100 rounded-2xl p-4 flex-shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300 text-blue-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1">Visit Us</h4>
                                <p class="text-gray-600 text-sm leading-relaxed">
                                    {!! nl2br(e($siteSetting->address)) !!}
                                </p>
                            </div>
                        </div>

                        <!-- Working Hours -->
                        <div class="flex items-start gap-4 group">
                            <div class="bg-purple-100 rounded-2xl p-4 flex-shrink-0 group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300 text-purple-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1">Working Hours</h4>
                                <p class="text-gray-600 text-sm">{!! nl2br(e($siteSetting->working_hours)) !!}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Rating Card -->
                    <div class="relative bg-gray-900 rounded-3xl p-8 text-center overflow-hidden shadow-xl">
                        <div class="absolute inset-0">
                            <div class="absolute inset-0 bg-gradient-to-br from-green-900/90 to-blue-900/90"></div>
                            <img src="{{ asset('images/pattern.png') }}" class="w-full h-full object-cover opacity-10" alt="Pattern">
                        </div>
                        <div class="relative z-10">
                            <div class="flex justify-center mb-4">
                                <div class="flex text-yellow-400 text-2xl gap-1">★★★★★</div>
                            </div>
                            <h3 class="text-3xl font-bold text-white mb-2">{{ $siteSetting->rating }} Rating</h3>
                            <p class="text-green-100 font-medium">Based on {{ $siteSetting->total_reviews }} Google Reviews</p>
                            <div class="mt-6 pt-6 border-t border-white/10">
                                <p class="text-gray-300 text-sm italic">"Best dietician in Rajkot. Highly recommended for weight loss and health management."</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if(config('services.recaptcha.site_key'))
<script>
    document.getElementById('inquiryForm').addEventListener('submit', function(e) {
        e.preventDefault();
        var form = this;
        
        grecaptcha.ready(function() {
            grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', {action: 'inquiry'}).then(function(token) {
                document.getElementById('recaptcha_token').value = token;
                form.submit();
            });
        });
    });
</script>
@endif
@endsection
