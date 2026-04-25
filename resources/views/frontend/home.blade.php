@extends('frontend.layout')

@section('title', ($about?->title ?? 'Dt. Zalak Vaghasia') . ' - Best Dietician in Rajkot | Weight Loss & Diet Expert')
@section('meta_description', ($about?->title ?? 'Dt. Zalak Vaghasia') . ' - Top-rated Dietician in Rajkot with ' . ($siteSetting->rating ?? '5.0') . '★ rating. Expert in weight loss, PCOD, diabetes, pregnancy nutrition. Book appointment: ' . $siteSetting->phone_number . '.')

@section('content')
<!-- Hero Carousel Section -->
<div class="relative bg-gradient-to-br from-green-50 via-white to-blue-50 overflow-hidden">
    <!-- Decorative Background Elements -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-green-100 rounded-full blur-3xl opacity-30 animate-pulse"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-blue-100 rounded-full blur-3xl opacity-30 animate-pulse" style="animation-delay: 1s;"></div>

    <div class="relative z-10" id="heroCarousel">
        @if($programs && $programs->count() > 0)
            @foreach($programs->take(3) as $index => $program)
            <!-- Slide {{ $index + 1 }}: {{ $program->title }} -->
            <div class="carousel-slide {{ $index === 0 ? 'active' : '' }} min-h-[600px] lg:min-h-[700px] flex items-center py-20">
                <div class="container mx-auto px-4">
                    <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
                        <div class="lg:w-1/2 space-y-8 text-center lg:text-left">
                            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-{{ $program->color }}-100 text-{{ $program->color }}-700 text-sm font-semibold tracking-wide uppercase shadow-sm">
                                <span class="w-2 h-2 rounded-full bg-{{ $program->color }}-500 animate-pulse"></span>
                                {{ $program->title }}
                            </div>
                            <h1 class="text-5xl lg:text-7xl font-bold text-gray-900 leading-tight">
                                {!! nl2br(e($program->short_description ?? $program->title)) !!}
                            </h1>
                            <p class="text-xl text-gray-600 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                                {{ Str::limit(strip_tags($program->description), 200) }}
                            </p>
                            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                                <a href="{{ route('inquiry') }}" class="group relative px-8 py-4 bg-gradient-to-r from-{{ $program->color }}-600 to-{{ $program->color === 'red' ? 'orange' : ($program->color === 'purple' ? 'pink' : 'cyan') }}-600 text-white rounded-xl font-bold shadow-lg hover:shadow-{{ $program->color }}-500/30 transition-all duration-300 hover:-translate-y-1">
                                    Get Started Now
                                </a>
                                <a href="{{ route('programs') }}" class="px-8 py-4 bg-white text-gray-700 border-2 border-gray-200 rounded-xl font-bold hover:border-{{ $program->color }}-600 hover:text-{{ $program->color }}-600 transition-all duration-300">
                                    View Programs
                                </a>
                            </div>
                            @if($program->features && is_array($program->features))
                            <div class="flex items-center justify-center lg:justify-start gap-4 text-sm text-gray-600 flex-wrap">
                                @foreach(array_slice($program->features, 0, 2) as $feature)
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    <span>{{ $feature }}</span>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                        <div class="lg:w-1/2 relative">
                            @if($program->image)
                                <div class="relative rounded-3xl overflow-hidden shadow-2xl">
                                    <img src="{{ Storage::url($program->image) }}" alt="{{ $program->title }}" class="w-full h-auto object-cover">
                                </div>
                            @else
                                <div class="text-9xl opacity-20 text-{{ $program->color }}-500">{{ $program->icon ?? '🎯' }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <!-- Fallback slide if no programs -->
            <div class="carousel-slide active min-h-[600px] lg:min-h-[700px] flex items-center py-20">
                <div class="container mx-auto px-4">
                    <div class="text-center">
                        <h1 class="text-5xl lg:text-7xl font-bold text-gray-900 mb-6">
                            Transform Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Health</span>
                        </h1>
                        <p class="text-xl text-gray-600 mb-8">Personalized nutrition solutions for your unique health goals</p>
                        <a href="{{ route('inquiry') }}" class="inline-block px-8 py-4 bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-xl font-bold shadow-lg">
                            Get Started
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Carousel Controls -->
        @if($programs && $programs->count() > 1)
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20 flex items-center gap-4">
            <button onclick="previousSlide()" class="bg-white/90 hover:bg-white p-3 rounded-full shadow-lg transition">
                <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <div class="flex gap-2">
                @foreach($programs->take(3) as $index => $program)
                <button onclick="goToSlide({{ $index }})" class="carousel-dot w-3 h-3 rounded-full bg-white/50 hover:bg-white transition {{ $index === 0 ? 'active' : '' }}"></button>
                @endforeach
            </div>
            <button onclick="nextSlide()" class="bg-white/90 hover:bg-white p-3 rounded-full shadow-lg transition">
                <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
        @endif
    </div>
</div>

<!-- Carousel JavaScript -->
<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.carousel-slide');
const dots = document.querySelectorAll('.carousel-dot');
let autoSlideInterval;

function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.classList.remove('active');
        dots[i].classList.remove('active');
        if (i === index) {
            slide.classList.add('active');
            dots[i].classList.add('active');
        }
    });
    currentSlide = index;
}

function nextSlide() {
    const next = (currentSlide + 1) % slides.length;
    showSlide(next);
    resetAutoSlide();
}

function previousSlide() {
    const prev = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(prev);
    resetAutoSlide();
}

function goToSlide(index) {
    showSlide(index);
    resetAutoSlide();
}

function startAutoSlide() {
    autoSlideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
}

function resetAutoSlide() {
    clearInterval(autoSlideInterval);
    startAutoSlide();
}

// Start auto-sliding when page loads
document.addEventListener('DOMContentLoaded', function() {
    showSlide(0);
    startAutoSlide();
});
</script>

<style>
.carousel-slide {
    display: none;
    animation: fadeIn 0.5s ease-in-out;
}

.carousel-slide.active {
    display: flex;
}

.carousel-dot.active {
    background-color: white;
    width: 2rem;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateX(20px); }
    to { opacity: 1; transform: translateX(0); }
}

@keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.animate-shimmer {
    animation: shimmer 2s infinite;
}
</style>

<!-- Three-Column Service Highlight Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">We Specialize In</h2>
            <p class="text-xl text-gray-600">Personalized nutrition solutions for your unique health goals</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            @if($programs && $programs->count() > 0)
                @foreach($programs->take(3) as $index => $program)
                <!-- {{ $program->title }} Card -->
                <div class="group relative bg-gradient-to-br from-{{ $program->color }}-50 to-{{ $program->color === 'red' ? 'orange' : ($program->color === 'purple' ? 'pink' : 'cyan') }}-50 rounded-3xl p-8 hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border {{ $index === 1 ? 'border-2 border-' . $program->color . '-200' : 'border-' . $program->color . '-100' }} overflow-hidden">
                    @if($index === 1)
                    <div class="absolute -top-4 -right-4 bg-gradient-to-br from-{{ $program->color }}-400 to-{{ $program->color === 'blue' ? 'cyan' : $program->color }}-400 text-white px-6 py-2 rounded-bl-2xl font-bold text-sm shadow-lg">
                        ⭐ Popular
                    </div>
                    @endif
                    <div class="absolute top-0 right-0 w-32 h-32 bg-{{ $program->color }}-200 rounded-full -mr-16 -mt-16 opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="relative z-10 {{ $index === 1 ? 'mt-4' : '' }}">
                        @if($program->image)
                            <div class="w-16 h-16 rounded-2xl overflow-hidden mb-6 group-hover:scale-110 transition-transform shadow-lg">
                                <img src="{{ Storage::url($program->image) }}" alt="{{ $program->title }}" class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="w-16 h-16 bg-gradient-to-br from-{{ $program->color }}-500 to-{{ $program->color === 'red' ? 'orange' : ($program->color === 'purple' ? 'pink' : 'cyan') }}-500 rounded-2xl flex items-center justify-center text-white text-3xl mb-6 group-hover:scale-110 transition-transform">
                                {{ $program->icon ?? '🎯' }}
                            </div>
                        @endif
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ $program->title }}</h3>
                        <p class="text-gray-700 mb-6 leading-relaxed">
                            {{ Str::limit(strip_tags($program->description), 120) }}
                        </p>
                        @if($program->features && is_array($program->features))
                        <ul class="space-y-2 mb-6">
                            @foreach(array_slice($program->features, 0, 3) as $feature)
                            <li class="flex items-center gap-2 text-sm text-gray-700">
                                <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                {{ $feature }}
                            </li>
                            @endforeach
                        </ul>
                        @endif
                        <a href="{{ route('inquiry') }}" class="block w-full text-center bg-gradient-to-r from-{{ $program->color }}-600 to-{{ $program->color === 'red' ? 'orange' : ($program->color === 'purple' ? 'pink' : 'cyan') }}-600 text-white py-3 rounded-xl font-bold hover:shadow-lg transition">
                            Get Started
                        </a>
                    </div>
                </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

<!-- About Doctor Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-white relative overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-green-100 rounded-full blur-3xl opacity-20 -ml-48 -mt-48"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-100 rounded-full blur-3xl opacity-20 -mr-48 -mb-48"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            <!-- Left: Doctor Image -->
            <div class="lg:w-1/2">
                <div class="relative max-w-md mx-auto">
                    <!-- Main Image Container -->
                    <div class="relative">
                        <!-- Decorative Background Shape -->
                        <div class="absolute inset-0 bg-gradient-to-br from-green-400 to-blue-400 rounded-[3rem] rotate-6 transform opacity-20"></div>
                        
                        <!-- Image -->
                        <div class="relative bg-white rounded-[3rem] overflow-hidden shadow-2xl border-8 border-white">
                            @if($about && $about->image)
                                <img src="{{ Storage::url($about->image) }}" 
                                     alt="{{ $about->title }}" 
                                     class="w-full h-auto object-cover">
                            @else
                                <div class="aspect-[3/4] bg-gradient-to-br from-green-100 to-blue-100 flex items-center justify-center">
                                    <div class="text-center text-gray-400">
                                        <svg class="w-24 h-24 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        <p class="text-lg font-semibold">Dr. Zalak Vaghasia</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Floating Stats Badge -->
                        <div class="absolute -bottom-6 -right-6 bg-white rounded-2xl shadow-2xl p-6 border-4 border-green-100">
                            <div class="text-center">
                                <div class="text-4xl font-bold text-green-600 mb-1">{{ $about->years_of_experience ?? '5' }}+</div>
                                <div class="text-sm text-gray-600 font-semibold">Years Experience</div>
                            </div>
                        </div>

                        <!-- Clients Badge -->
                        <div class="absolute -top-6 -left-6 bg-white rounded-2xl shadow-2xl p-6 border-4 border-blue-100">
                            <div class="text-center">
                                <div class="text-4xl font-bold text-blue-600 mb-1">{{ $about->clients_served ?? '500' }}+</div>
                                <div class="text-sm text-gray-600 font-semibold">Happy Clients</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: About Content -->
            <div class="lg:w-1/2 space-y-6">
                <div>
                    <span class="inline-block px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm font-bold mb-4">
                        About Me
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                        {{ $about->title ?? 'Dt. Zalak Vaghasia' }}
                    </h2>
                    <p class="text-xl text-green-600 font-semibold mb-6">
                        {{ $about->subtitle ?? 'Dietician & Clinical Nutritionist' }}
                    </p>
                </div>

                @if($about && $about->description)
                    <div class="text-gray-700 leading-relaxed prose prose-lg max-w-none">
                        {!! Str::limit($about->description, 400) !!}
                    </div>
                @else
                    <p class="text-gray-700 leading-relaxed text-lg">
                        Expert Clinical Nutritionist dedicated to transforming lives through personalized nutrition plans. Specializing in weight management, diabetes care, PCOD/PCOS, sports nutrition, and therapeutic diets.
                    </p>
                @endif

                <!-- Qualifications -->
                @if($about && $about->qualifications && count($about->qualifications) > 0)
                <div class="space-y-3">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                        Qualifications
                    </h3>
                    <div class="space-y-2">
                        @foreach($about->qualifications as $qualification)
                            <div class="flex items-start gap-3 bg-white p-4 rounded-xl border border-gray-100">
                                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <p class="font-bold text-gray-900">{{ $qualification['degree'] }}</p>
                                    @if(isset($qualification['institution']))
                                        <p class="text-sm text-gray-600">{{ $qualification['institution'] }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Stats Row -->
                <div class="grid grid-cols-3 gap-4 pt-6">
                    <div class="text-center p-4 bg-white rounded-xl shadow-md border border-gray-100">
                        <div class="flex text-yellow-400 text-lg justify-center mb-2">★★★★★</div>
                        <div class="text-2xl font-bold text-gray-900">{{ $siteSetting->rating }}</div>
                        <div class="text-xs text-gray-600">Rating</div>
                    </div>
                    <div class="text-center p-4 bg-white rounded-xl shadow-md border border-gray-100">
                        <div class="text-3xl mb-2">👥</div>
                        <div class="text-2xl font-bold text-gray-900">{{ $siteSetting->total_clients }}+</div>
                        <div class="text-xs text-gray-600">Clients</div>
                    </div>
                    <div class="text-center p-4 bg-white rounded-xl shadow-md border border-gray-100">
                        <div class="text-3xl mb-2">📝</div>
                        <div class="text-2xl font-bold text-gray-900">{{ $siteSetting->total_reviews }}+</div>
                        <div class="text-xs text-gray-600">Reviews</div>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <a href="{{ route('about') }}" class="px-8 py-4 bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 text-center">
                        Learn More About Me
                    </a>
                    <a href="{{ route('inquiry') }}" class="px-8 py-4 bg-white text-gray-700 border-2 border-gray-200 rounded-xl font-bold hover:border-green-600 hover:text-green-600 transition-all duration-300 text-center">
                        Book Consultation
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="bg-white py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Our Services</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-lg shadow-md hover:shadow-xl transition">
                <div class="text-4xl mb-4">🥗</div>
                <h3 class="text-xl font-bold mb-3 text-gray-800">Weight Management</h3>
                <p class="text-gray-700">Personalized diet plans for healthy weight loss or weight gain with sustainable lifestyle changes.</p>
            </div>
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-lg shadow-md hover:shadow-xl transition">
                <div class="text-4xl mb-4">💪</div>
                <h3 class="text-xl font-bold mb-3 text-gray-800">Therapeutic Diet</h3>
                <p class="text-gray-700">Specialized nutrition plans for diabetes, PCOD, thyroid, heart disease, and other medical conditions.</p>
            </div>
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-lg shadow-md hover:shadow-xl transition">
                <div class="text-4xl mb-4">👶</div>
                <h3 class="text-xl font-bold mb-3 text-gray-800">Mother & Child Nutrition</h3>
                <p class="text-gray-700">Expert guidance for pregnancy, lactation, and child nutrition for optimal growth and development.</p>
            </div>
            <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 p-6 rounded-lg shadow-md hover:shadow-xl transition">
                <div class="text-4xl mb-4">🏃</div>
                <h3 class="text-xl font-bold mb-3 text-gray-800">Sports Nutrition</h3>
                <p class="text-gray-700">Tailored meal plans for athletes and fitness enthusiasts to enhance performance and recovery.</p>
            </div>
            <div class="bg-gradient-to-br from-red-50 to-red-100 p-6 rounded-lg shadow-md hover:shadow-xl transition">
                <div class="text-4xl mb-4">🍎</div>
                <h3 class="text-xl font-bold mb-3 text-gray-800">Lifestyle Disorders</h3>
                <p class="text-gray-700">Dietary interventions for hypertension, cholesterol, fatty liver, and metabolic syndrome.</p>
            </div>
            <div class="bg-gradient-to-br from-teal-50 to-teal-100 p-6 rounded-lg shadow-md hover:shadow-xl transition">
                <div class="text-4xl mb-4">📋</div>
                <h3 class="text-xl font-bold mb-3 text-gray-800">Diet Consultation</h3>
                <p class="text-gray-700">Comprehensive nutritional assessment and customized meal planning based on your unique needs.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="bg-gradient-to-r from-green-50 to-blue-50 py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-4 text-gray-800">What Our Clients Say</h2>
        <div class="text-center mb-12">
            <div class="flex items-center justify-center gap-2 mb-2">
                <div class="flex text-yellow-400 text-2xl">
                    <span>★★★★★</span>
                </div>
                <span class="text-gray-700 font-semibold text-lg">{{ $siteSetting->rating }} Rating</span>
            </div>
            <p class="text-gray-600">Based on Google Reviews</p>
        </div>
        
        @if(isset($reviews) && $reviews->count() > 0)
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($reviews->take(3) as $review)
                <div class="bg-white p-6 rounded-lg shadow-md h-full flex flex-col">
                    <div class="flex items-center gap-3 mb-4">
                        @if($review->profile_photo_url)
                            <img src="{{ $review->profile_photo_url }}" alt="{{ $review->author_name }}" class="w-10 h-10 rounded-full">
                        @else
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold">
                                {{ substr($review->author_name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <p class="font-semibold text-gray-800">{{ $review->author_name }}</p>
                            <div class="flex text-yellow-400 text-sm">
                                @for($i = 0; $i < $review->rating; $i++)
                                    ★
                                @endfor
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-700 mb-4 italic flex-grow">"{{ Str::limit($review->text, 150) }}"</p>
                    <p class="text-sm text-gray-500">{{ $review->relative_time_description }}</p>
                </div>
                @endforeach
            </div>
        @else
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex text-yellow-400 mb-3">★★★★★</div>
                    <p class="text-gray-700 mb-4 italic">"Dt. Zalak helped me lose 15kg in 4 months with a sustainable diet plan. Her guidance and support were exceptional throughout the journey."</p>
                    <p class="text-gray-800 font-semibold">- Priya Patel</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex text-yellow-400 mb-3">★★★★★</div>
                    <p class="text-gray-700 mb-4 italic">"Best dietician in Rajkot! She created a perfect PCOD diet plan for me. My symptoms have improved significantly in just 3 months."</p>
                    <p class="text-gray-800 font-semibold">- Sneha Shah</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex text-yellow-400 mb-3">★★★★★</div>
                    <p class="text-gray-700 mb-4 italic">"Very knowledgeable and caring. My diabetes is now under control thanks to her customized meal plans and regular follow-ups."</p>
                    <p class="text-gray-800 font-semibold">- Rajesh Mehta</p>
                </div>
            </div>
        @endif

        <div class="text-center mt-8">
            <a href="https://www.google.com/search?q=Dt+Zalak+Vaghasia+Dietician+Rajkot" target="_blank" class="text-blue-600 hover:underline font-semibold">
                Read all reviews on Google →
            </a>
        </div>
    </div>
</section>

<!-- Pricing Packages Section -->
@if(isset($packages) && $packages->count() > 0)
<section class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <span class="inline-block py-1 px-3 rounded-full bg-green-100 text-green-600 text-sm font-semibold mb-4">Start Your Journey</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Choose Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Weight Loss Package</span></h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Select the perfect package for your health goals. No hidden fees, just results.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
            @foreach($packages->take(3) as $package)
            <div class="relative bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden border {{ $package->is_popular ? 'border-green-500 border-2' : 'border-gray-100' }} group hover:-translate-y-2">
                @if($package->is_popular)
                <div class="absolute top-0 right-0 bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-2 rounded-bl-2xl font-bold text-sm shadow-lg">
                    ⭐ Most Popular
                </div>
                @endif

                <div class="p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-3 {{ $package->is_popular ? 'mt-6' : '' }}">{{ $package->name }}</h3>
                    
                    @if($package->description)
                    <p class="text-gray-600 mb-6">{{ $package->description }}</p>
                    @endif

                    <div class="mb-6">
                        <div class="flex items-baseline gap-2">
                            <span class="text-4xl font-bold text-gray-900">₹{{ number_format($package->price, 0) }}</span>
                            @if($package->duration)
                            <span class="text-gray-500">/ {{ $package->duration }}</span>
                            @endif
                        </div>
                    </div>

                    @if($package->features && count($package->features) > 0)
                    <ul class="space-y-3 mb-8">
                        @foreach(array_slice($package->features, 0, 4) as $feature)
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">{{ $feature }}</span>
                        </li>
                        @endforeach
                    </ul>
                    @endif

                    <a href="{{ route('start-journey', ['package' => $package->id]) }}" class="block w-full text-center px-6 py-4 {{ $package->is_popular ? 'bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800' : 'bg-gray-900 hover:bg-gray-800' }} text-white rounded-xl font-bold transition-all duration-300 shadow-lg hover:shadow-xl transform group-hover:scale-105">
                        Start My Journey
                    </a>
                </div>

                <div class="absolute bottom-0 right-0 w-32 h-32 bg-gradient-to-br {{ $package->is_popular ? 'from-green-100 to-green-200' : 'from-gray-100 to-gray-200' }} rounded-full -mr-16 -mb-16 opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('start-journey') }}" class="inline-flex items-center gap-3 px-10 py-5 bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl hover:shadow-green-500/30 transition-all duration-300 transform hover:-translate-y-1">
                <span>Start Your Weight Loss Journey</span>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Blog Posts Section -->
@if($featuredPosts->count() > 0 || $latestPosts->count() > 0)
<section class="bg-white py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-3">Latest Health & Nutrition Tips</h2>
            <p class="text-gray-600">Stay informed with expert advice on diet, nutrition, and healthy living</p>
        </div>

        @if($featuredPosts->count() > 0)
        <div class="mb-12">
            <h3 class="text-2xl font-bold mb-6 text-gray-800">Featured Articles</h3>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($featuredPosts->take(3) as $post)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition border border-gray-100">
                    @if($post->featured_image)
                    <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                    @else
                    <div class="w-full h-48 bg-gradient-to-br from-green-400 to-green-600"></div>
                    @endif
                    <div class="p-6">
                        <h4 class="text-xl font-bold mb-2">
                            <a href="{{ route('blog.show', $post->slug) }}" class="hover:text-green-600 transition">
                                {{ $post->title }}
                            </a>
                        </h4>
                        <p class="text-gray-600 mb-4">{{ Str::limit($post->excerpt, 100) }}</p>
                        <a href="{{ route('blog.show', $post->slug) }}" class="text-green-600 font-semibold hover:text-green-700 inline-flex items-center gap-1">
                            Read More
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="text-center mt-8">
            <a href="{{ route('blog.index') }}" class="inline-block bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition shadow-lg">
                View All Articles
            </a>
        </div>
    </div>
</section>
@endif

<!-- Contact/Appointment Section -->
<section id="contact" class="bg-white py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Book Your Consultation</h2>
            <div class="grid md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4 text-gray-800">Contact Information</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-green-600 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-gray-800">Phone</p>
                                <a href="tel:{{ preg_replace('/[^0-9]/', '', $siteSetting->phone_number) }}" class="text-blue-600 hover:underline">{{ $siteSetting->phone_number }}</a>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-green-600 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-gray-800">Address</p>
                                <p class="text-gray-700">{!! nl2br(e($siteSetting->address)) !!}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-green-600 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-gray-800">Clinic Hours</p>
                                <p class="text-gray-700">{!! nl2br(e($siteSetting->working_hours)) !!}</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6">
                        <a href="https://maps.google.com/?q=Endocare+Kansagara+Hospital+Rajkot" target="_blank" class="inline-block bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition">
                            Get Directions on Google Maps
                        </a>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-green-50 to-blue-50 p-8 rounded-lg">
                    <h3 class="text-xl font-bold mb-4 text-gray-800">Why Choose Dt. Zalak?</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-green-600 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">Certified Clinical Nutritionist</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-green-600 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">Personalized Diet Plans</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-green-600 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">Regular Follow-ups & Support</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-green-600 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">Science-backed Nutrition Strategies</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-green-600 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">{{ $siteSetting->rating }} Star Rating ({{ $siteSetting->total_reviews }} Reviews)</span>
                        </li>
                    </ul>
                    <div class="mt-6">
                        <a href="tel:{{ preg_replace('/[^0-9]/', '', $siteSetting->phone_number) }}" class="block w-full bg-green-600 text-white text-center px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                            Call Now to Book
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
