@extends('frontend.layout')

@section('title', 'Contact Us - Dt. Zalak Vaghasia | Best Dietician in Rajkot')
@section('meta_description', 'Contact Dt. Zalak Vaghasia - Expert dietician and clinical nutritionist in Rajkot. Call ' . $siteSetting->phone_number . ' or visit our clinic for personalized nutrition consultation.')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-green-50 via-white to-blue-50 py-20 lg:py-28 overflow-hidden">
    <!-- Decorative Background Elements -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-green-100 rounded-full blur-3xl opacity-30 animate-pulse"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-blue-100 rounded-full blur-3xl opacity-30 animate-pulse" style="animation-delay: 1s;"></div>

    <div class="container mx-auto px-4 relative z-10 text-center">
        <span class="inline-block py-1 px-3 rounded-full bg-blue-100 text-blue-600 text-sm font-semibold mb-4">Get in Touch</span>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6">Contact <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Us</span></h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">We're here to help you on your journey to better health. Reach out to us for appointments and inquiries.</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            <!-- Contact Information Cards -->
            <div class="grid md:grid-cols-3 gap-8 mb-20">
                <!-- Phone -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 text-center hover:-translate-y-2 transition-transform duration-300 group">
                    <div class="w-16 h-16 mx-auto bg-green-100 rounded-2xl flex items-center justify-center text-green-600 mb-6 group-hover:bg-green-600 group-hover:text-white transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.54 1.06l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Call Us</h3>
                    <p class="text-gray-600 mb-4">Speak directly with our team</p>
                    <a href="tel:{{ preg_replace('/[^0-9]/', '', $siteSetting->phone_number) }}" class="text-2xl font-bold text-green-600 hover:text-green-700 transition">{{ $siteSetting->phone_number }}</a>
                </div>

                <!-- Location -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 text-center hover:-translate-y-2 transition-transform duration-300 group">
                    <div class="w-16 h-16 mx-auto bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600 mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Visit Our Clinic</h3>
                    <p class="text-gray-600 mb-4">{!! nl2br(e($siteSetting->address)) !!}</p>
                </div>

                <!-- Working Hours -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 text-center hover:-translate-y-2 transition-transform duration-300 group">
                    <div class="w-16 h-16 mx-auto bg-purple-100 rounded-2xl flex items-center justify-center text-purple-600 mb-6 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Working Hours</h3>
                    <p class="text-gray-600 mb-4">{!! nl2br(e($siteSetting->working_hours)) !!}</p>
                </div>
            </div>

            <!-- Google Maps -->
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden mb-20 border border-gray-100">
                <div class="p-8 bg-gray-50 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Find Us on Map</h2>
                        <p class="text-gray-600">Easy to reach location in the heart of Rajkot</p>
                    </div>
                    <a href="https://maps.google.com/?q=Endocare+Kansagara+Hospital+Rajkot" target="_blank" class="px-6 py-3 bg-white border border-gray-200 rounded-xl font-semibold text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Get Directions
                    </a>
                </div>
                <div class="relative h-[500px] w-full">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3691.643846848815!2d70.7881208!3d22.2914772!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3959cb2de420fb1b%3A0x32afdef07cd0ac0e!2sDietician%20Zalak%20Vaghasia!5e0!3m2!1sen!2sin!4v1764527094088!5m2!1sen!2sin"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        class="w-full h-full grayscale hover:grayscale-0 transition-all duration-500">
                    </iframe>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="relative bg-gray-900 rounded-3xl p-12 md:p-20 text-center overflow-hidden">
                <div class="absolute inset-0">
                    <div class="absolute inset-0 bg-gradient-to-r from-green-900/90 to-blue-900/90"></div>
                    <img src="{{ asset('images/pattern.png') }}" class="w-full h-full object-cover opacity-10" alt="Pattern">
                </div>
                <div class="relative z-10">
                    <div class="flex justify-center mb-6">
                        <div class="flex text-yellow-400 text-3xl gap-1">★★★★★</div>
                    </div>
                    <h3 class="text-3xl md:text-4xl font-bold text-white mb-4">{{ $siteSetting->rating }} Rating - {{ $siteSetting->total_reviews }} Reviews</h3>
                    <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">Trusted by clients across Rajkot for personalized nutrition care and proven results.</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="tel:{{ preg_replace('/[^0-9]/', '', $siteSetting->phone_number) }}" class="px-8 py-4 bg-white text-gray-900 rounded-xl font-bold hover:bg-gray-100 transition shadow-lg flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.54 1.06l-1.257 1.13a11.042 11.042 0 005.516 5.516l1.13-1.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            Call: {{ $siteSetting->phone_number }}
                        </a>
                        <a href="{{ route('inquiry') }}" class="px-8 py-4 bg-green-600 text-white rounded-xl font-bold hover:bg-green-700 transition shadow-lg shadow-green-900/50">
                            Book Appointment
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
