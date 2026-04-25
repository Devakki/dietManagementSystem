@extends('frontend.layout')

@section('title', 'Pricing & Packages - Dt. Zalak Vaghasia | Affordable Diet Plans in Rajkot')
@section('meta_description', 'View our affordable pricing packages for personalized diet plans and nutrition consultation in Rajkot. Choose the perfect package for your health goals.')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-green-50 via-white to-blue-50 py-20 lg:py-28 overflow-hidden">
    <!-- Decorative Background Elements -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-green-100 rounded-full blur-3xl opacity-30 animate-pulse"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-blue-100 rounded-full blur-3xl opacity-30 animate-pulse" style="animation-delay: 1s;"></div>

    <div class="container mx-auto px-4 relative z-10 text-center">
        <span class="inline-block py-1 px-3 rounded-full bg-green-100 text-green-600 text-sm font-semibold mb-4">Our Packages</span>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6">Transparent <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Pricing</span></h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">Choose the perfect package for your health journey. No hidden fees, no surprises.</p>
    </div>
</section>

<!-- Pricing Packages Section -->
<section class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            @if($packages->count() > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($packages as $package)
                    <div class="relative bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden border {{ $package->is_popular ? 'border-green-500 border-2' : 'border-gray-100' }} group hover:-translate-y-2">
                        <!-- Popular Badge -->
                        @if($package->is_popular)
                        <div class="absolute top-0 right-0 bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-2 rounded-bl-2xl font-bold text-sm shadow-lg">
                            ⭐ Most Popular
                        </div>
                        @endif

                        <div class="p-8">
                            <!-- Package Name -->
                            <h3 class="text-2xl font-bold text-gray-900 mb-3 {{ $package->is_popular ? 'mt-8' : '' }}">{{ $package->name }}</h3>
                            
                            <!-- Description -->
                            @if($package->description)
                            <p class="text-gray-600 mb-6">{{ $package->description }}</p>
                            @endif

                            <!-- Price -->
                            <div class="mb-6">
                                @if($package->has_discount)
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-lg text-gray-400 line-through">₹{{ number_format($package->original_price, 0) }}</span>
                                    <span class="bg-red-100 text-red-600 text-sm font-bold px-2 py-1 rounded">₹{{ number_format($package->discount, 0) }} OFF</span>
                                </div>
                                @endif
                                <div class="flex items-baseline gap-2">
                                    <span class="text-5xl font-bold text-gray-900">₹{{ number_format($package->price, 0) }}</span>
                                    @if($package->duration)
                                    <span class="text-gray-500">/ {{ $package->duration }}</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Features -->
                            @if($package->features && count($package->features) > 0)
                            <ul class="space-y-4 mb-8">
                                @foreach($package->features as $feature)
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-gray-700">{{ $feature }}</span>
                                </li>
                                @endforeach
                            </ul>
                            @endif

                            <!-- CTA Button -->
                            <a href="{{ route('inquiry') }}" class="block w-full text-center px-6 py-4 {{ $package->is_popular ? 'bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800' : 'bg-gray-900 hover:bg-gray-800' }} text-white rounded-xl font-bold transition-all duration-300 shadow-lg hover:shadow-xl transform group-hover:scale-105">
                                Get Started
                            </a>
                        </div>

                        <!-- Decorative Element -->
                        <div class="absolute bottom-0 right-0 w-32 h-32 bg-gradient-to-br {{ $package->is_popular ? 'from-green-100 to-green-200' : 'from-gray-100 to-gray-200' }} rounded-full -mr-16 -mb-16 opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
                    </div>
                    @endforeach
                </div>
            @else
                <!-- No Packages Available -->
                <div class="text-center py-16">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Pricing Coming Soon</h3>
                    <p class="text-gray-600 mb-8">We're currently updating our pricing packages. Please contact us for personalized quotes.</p>
                    <a href="{{ route('contact') }}" class="inline-block bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                        Contact Us
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-3xl font-bold text-center mb-12 text-gray-900">Frequently Asked Questions</h2>
            <div class="space-y-4">
                <details class="bg-white rounded-lg shadow-md group">
                    <summary class="px-6 py-4 cursor-pointer font-semibold text-gray-900 flex justify-between items-center">
                        What's included in the consultation?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 pb-4 text-gray-600">
                        Each consultation includes a comprehensive nutritional assessment, personalized diet plan, lifestyle recommendations, and follow-up support.
                    </div>
                </details>

                <details class="bg-white rounded-lg shadow-md group">
                    <summary class="px-6 py-4 cursor-pointer font-semibold text-gray-900 flex justify-between items-center">
                        Do I need to buy supplements?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 pb-4 text-gray-600">
                        No, our diet plans focus on natural, whole foods. Supplements are only recommended if medically necessary.
                    </div>
                </details>

                <details class="bg-white rounded-lg shadow-md group">
                    <summary class="px-6 py-4 cursor-pointer font-semibold text-gray-900 flex justify-between items-center">
                        How long until I see results?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 pb-4 text-gray-600">
                        Most clients start seeing results within 2-4 weeks. However, sustainable results require commitment and consistency.
                    </div>
                </details>

                <details class="bg-white rounded-lg shadow-md group">
                    <summary class="px-6 py-4 cursor-pointer font-semibold text-gray-900 flex justify-between items-center">
                        Can I cancel or reschedule?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 pb-4 text-gray-600">
                        Yes, you can reschedule appointments with 24 hours notice. Cancellation policies vary by package.
                    </div>
                </details>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="relative bg-gray-900 rounded-3xl p-12 md:p-20 text-center overflow-hidden">
            <div class="absolute inset-0">
                <div class="absolute inset-0 bg-gradient-to-r from-green-900/90 to-blue-900/90"></div>
                <img src="{{ asset('images/pattern.png') }}" class="w-full h-full object-cover opacity-10" alt="Pattern">
            </div>
            <div class="relative z-10">
                <h3 class="text-3xl md:text-4xl font-bold text-white mb-6">Ready to Transform Your Health?</h3>
                <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">Book your consultation today and take the first step towards a healthier you.</p>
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
</section>
@endsection
