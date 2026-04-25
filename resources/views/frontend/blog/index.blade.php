@extends('frontend.layout')

@section('title', 'Blog - Health & Nutrition Tips | Dr. Zalak Vaghasia')
@section('meta_description', 'Read expert articles on diet, nutrition, weight loss, PCOD, diabetes management and healthy living by Dr. Zalak Vaghasia, Rajkot\'s trusted dietician.')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-green-50 via-white to-blue-50 py-20 lg:py-28 overflow-hidden">
    <!-- Decorative Background Elements -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-green-100 rounded-full blur-3xl opacity-30 animate-pulse"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-blue-100 rounded-full blur-3xl opacity-30 animate-pulse" style="animation-delay: 1s;"></div>

    <div class="container mx-auto px-4 relative z-10 text-center">
        <span class="inline-block py-1 px-3 rounded-full bg-green-100 text-green-600 text-sm font-semibold mb-4">Health & Wellness</span>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6">Our Latest <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Articles</span></h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">Expert insights on diet, nutrition, and healthy living to help you achieve your wellness goals.</p>
    </div>
</section>

<!-- Blog Posts Grid -->
<section class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4">
        @if($posts->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            @foreach($posts as $post)
            <article class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100 flex flex-col h-full">
                <div class="relative overflow-hidden h-64">
                    @if($post->featured_image)
                    <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-green-400 to-blue-500 flex items-center justify-center transform group-hover:scale-110 transition-transform duration-500">
                        <svg class="w-20 h-20 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                        </svg>
                    </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    @if($post->is_featured)
                    <span class="absolute top-4 right-4 bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">Featured</span>
                    @endif
                </div>
                
                <div class="p-8 flex-1 flex flex-col">
                    <div class="flex items-center gap-3 mb-4 text-sm text-gray-500">
                        <span class="flex items-center gap-1 bg-gray-50 px-2 py-1 rounded-lg">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $post->published_at->format('M d, Y') }}
                        </span>
                        @if($post->author)
                        <span class="flex items-center gap-1 bg-gray-50 px-2 py-1 rounded-lg">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            {{ $post->author->name }}
                        </span>
                        @endif
                    </div>

                    <h2 class="text-xl font-bold mb-3 text-gray-900 group-hover:text-green-600 transition-colors line-clamp-2">
                        <a href="{{ route('blog.show', $post->slug) }}">
                            {{ $post->title }}
                        </a>
                    </h2>

                    <p class="text-gray-600 mb-6 line-clamp-3 flex-1">{{ Str::limit($post->excerpt, 120) }}</p>

                    <a href="{{ route('blog.show', $post->slug) }}" class="inline-flex items-center gap-2 text-green-600 font-bold hover:text-green-700 transition group-hover:translate-x-2 duration-300 mt-auto">
                        Read Article 
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12 flex justify-center">
            {{ $posts->links() }}
        </div>
        @else
        <div class="text-center py-20 bg-gray-50 rounded-3xl border border-gray-100">
            <div class="w-24 h-24 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-6 text-gray-400">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">No posts yet</h3>
            <p class="text-gray-500">Check back soon for health and nutrition articles!</p>
        </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<div class="container mx-auto px-4 pb-20">
    <div class="relative bg-gray-900 rounded-3xl p-12 md:p-20 text-center overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-r from-green-900/90 to-blue-900/90"></div>
            <img src="{{ asset('images/pattern.png') }}" class="w-full h-full object-cover opacity-10" alt="Pattern">
        </div>
        <div class="relative z-10">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Ready to Start Your Health Journey?</h2>
            <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">Book a consultation with Dr. Zalak Vaghasia today and take the first step towards a healthier lifestyle.</p>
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
@endsection
