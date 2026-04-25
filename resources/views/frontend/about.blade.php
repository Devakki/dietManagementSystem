@extends('frontend.layout')

@section('title', ($about?->title ?? 'About Dt. Zalak Vaghasia') . ' - Expert Dietician & Clinical Nutritionist in Rajkot')
@section('meta_description', 'Learn about ' . ($about?->title ?? 'Dt. Zalak Vaghasia') . ', a certified dietician and clinical nutritionist in Rajkot with expertise in weight management, PCOD, diabetes, and personalized nutrition planning.')

@section('content')
@if($about)
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-green-50 via-white to-blue-50 py-20 lg:py-28 overflow-hidden">
    <!-- Decorative Background Elements -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-green-100 rounded-full blur-3xl opacity-30 animate-pulse"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-blue-100 rounded-full blur-3xl opacity-30 animate-pulse" style="animation-delay: 1s;"></div>

    <div class="container mx-auto px-4 relative z-10 text-center">
        <span class="inline-block py-1 px-3 rounded-full bg-green-100 text-green-600 text-sm font-semibold mb-4">Know Your Expert</span>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6">About <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">{{ $about->title }}</span></h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">{{ $about->subtitle }}</p>
    </div>
</section>

<!-- About Content -->
<section class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-16 items-center mb-20">
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-tr from-green-200 to-blue-200 rounded-[2rem] rotate-3 transform"></div>
                    @if($about->image)
                        <img src="{{ Storage::url($about->image) }}" alt="{{ $about->title }}" class="relative rounded-[2rem] shadow-2xl w-full object-cover transform -rotate-3 hover:rotate-0 transition-transform duration-500">
                    @else
                        <div class="relative bg-gray-200 rounded-[2rem] aspect-[4/5] flex items-center justify-center shadow-2xl transform -rotate-3 hover:rotate-0 transition-transform duration-500">
                            <span class="text-gray-400 text-lg">Professional Photo</span>
                        </div>
                    @endif
                    
                    <!-- Stats Cards -->
                    @if($about->years_experience)
                    <div class="absolute -bottom-6 -right-6 bg-white p-6 rounded-2xl shadow-xl border border-green-100 animate-bounce" style="animation-duration: 3s;">
                        <div class="text-3xl font-bold text-green-600">{{ $about->years_experience }}+</div>
                        <div class="text-gray-600 text-sm font-semibold">Years Experience</div>
                    </div>
                    @endif
                </div>
                
                <div class="space-y-8">
                    <div>
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 leading-tight">Transforming Lives Through <br><span class="text-green-600">Evidence-Based Nutrition</span></h2>
                        <div class="text-gray-600 text-lg leading-relaxed space-y-4">
                            {!! nl2br(e($about->description)) !!}
                        </div>
                    </div>

                    @if($siteSetting->total_clients)
                    <div class="flex items-center gap-8 p-6 bg-gray-50 rounded-2xl border border-gray-100">
                        <div>
                            <div class="text-3xl font-bold text-blue-600">{{ $siteSetting->total_clients }}+</div>
                            <div class="text-gray-600 font-medium">Happy Clients</div>
                        </div>
                        <div class="h-12 w-px bg-gray-300"></div>
                        <div class="flex items-center gap-2">
                            <div class="flex text-yellow-400 text-xl">★★★★★</div>
                            <div class="text-gray-700 font-semibold">{{ $siteSetting->rating }} Rating</div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Qualifications -->
            @if($about->qualifications && count($about->qualifications) > 0)
            <div class="mb-20">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Qualifications & Certifications</h2>
                    <p class="text-gray-600">Continuous learning to provide the best care</p>
                </div>
                <div class="grid md:grid-cols-2 gap-8">
                    @foreach($about->qualifications as $qualification)
                    <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow group">
                        <div class="flex items-start gap-6">
                            <div class="bg-green-100 rounded-xl p-4 group-hover:bg-green-600 transition-colors duration-300">
                                <svg class="w-8 h-8 text-green-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-2">{{ $qualification['degree'] ?? '' }}</h4>
                                @if(isset($qualification['institution']))
                                <p class="text-green-600 font-medium mb-2">{{ $qualification['institution'] }}</p>
                                @endif
                                @if(isset($qualification['description']))
                                <p class="text-gray-600">{{ $qualification['description'] }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Expertise Areas -->
            @if($about->expertise && count($about->expertise) > 0)
            <div class="mb-20">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Areas of Expertise</h2>
                    <p class="text-gray-600">Specialized nutrition planning for diverse needs</p>
                </div>
                <div class="grid md:grid-cols-3 gap-8">
                    @foreach($about->expertise as $index => $exp)
                    @php
                        $colors = ['green', 'blue', 'purple', 'yellow', 'red', 'teal'];
                        $color = $colors[$index % count($colors)];
                    @endphp
                    <div class="bg-white rounded-2xl p-8 shadow-lg border border-gray-100 hover:-translate-y-2 transition-transform duration-300">
                        <div class="w-16 h-16 bg-{{ $color }}-100 rounded-2xl flex items-center justify-center text-3xl mb-6">
                            {{ $exp['icon'] ?? '🎯' }}
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 mb-3">{{ $exp['title'] ?? '' }}</h4>
                        @if(isset($exp['description']))
                        <p class="text-gray-600">{{ $exp['description'] }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Mission & Vision -->
            @if($about->mission || $about->vision)
            <div class="grid md:grid-cols-2 gap-8 mb-20">
                @if($about->mission)
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-3xl p-10 relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mr-10 -mt-10 w-40 h-40 bg-green-200 rounded-full blur-2xl opacity-50"></div>
                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                            <span class="p-2 bg-white rounded-lg shadow-sm">🎯</span> Our Mission
                        </h3>
                        <p class="text-gray-700 text-lg leading-relaxed">{{ $about->mission }}</p>
                    </div>
                </div>
                @endif
                @if($about->vision)
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-3xl p-10 relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mr-10 -mt-10 w-40 h-40 bg-blue-200 rounded-full blur-2xl opacity-50"></div>
                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                            <span class="p-2 bg-white rounded-lg shadow-sm">👁️</span> Our Vision
                        </h3>
                        <p class="text-gray-700 text-lg leading-relaxed">{{ $about->vision }}</p>
                    </div>
                </div>
                @endif
            </div>
            @endif

            <!-- CTA Section -->
            <div class="relative bg-gray-900 rounded-3xl p-12 md:p-20 text-center overflow-hidden">
                <div class="absolute inset-0">
                    <div class="absolute inset-0 bg-gradient-to-r from-green-900/90 to-blue-900/90"></div>
                    <img src="{{ asset('images/pattern.png') }}" class="w-full h-full object-cover opacity-10" alt="Pattern">
                </div>
                <div class="relative z-10">
                    <h3 class="text-3xl md:text-4xl font-bold text-white mb-6">Ready to Start Your Health Journey?</h3>
                    <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">Book a consultation today and take the first step towards a healthier you with expert guidance.</p>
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
@else
<section class="py-20">
    <div class="container mx-auto px-4 text-center">
        <p class="text-gray-600">No information available. Please check back later.</p>
    </div>
</section>
@endif
@endsection
