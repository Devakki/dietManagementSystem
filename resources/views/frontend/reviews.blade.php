@extends('frontend.layout')

@section('title', 'Client Reviews & Testimonials - Dt. Zalak Vaghasia | 5.0★ Rated Dietician')
@section('meta_description', 'Read authentic client reviews and testimonials for Dt. Zalak Vaghasia. ' . $siteSetting->rating . '★ rating based on ' . $siteSetting->total_reviews . '+ Google reviews. See real success stories from satisfied clients in Rajkot.')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-green-50 via-white to-blue-50 py-20 lg:py-28 overflow-hidden">
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-green-100 rounded-full blur-3xl opacity-30 animate-pulse"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-blue-100 rounded-full blur-3xl opacity-30 animate-pulse" style="animation-delay: 1s;"></div>

    <div class="container mx-auto px-4 relative z-10 text-center">
        <div class="flex justify-center mb-6">
            <div class="flex text-yellow-400 text-5xl gap-1">★★★★★</div>
        </div>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-4">Client <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Reviews</span></h1>
        <div class="text-3xl font-bold text-gray-900 mb-2">{{ $siteSetting->rating }} Rating</div>
        <p class="text-xl text-gray-600 mb-8">Based on {{ $siteSetting->total_reviews }}+ Google Reviews</p>
        <a href="https://www.google.com/search?q=Dt+Zalak+Vaghasia+Dietician+Rajkot" target="_blank" class="inline-block bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition shadow-lg">
            Write a Review on Google
        </a>
    </div>
</section>

<!-- Reviews Grid -->
<section class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            @if($reviews->count() > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($reviews as $review)
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-shadow duration-300">
                        <!-- Reviewer Info -->
                        <div class="flex items-center gap-4 mb-4">
                            @if($review->profile_photo_url)
                                <img src="{{ $review->profile_photo_url }}" alt="{{ $review->author_name }}" class="w-14 h-14 rounded-full border-2 border-green-100">
                            @else
                                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center text-white font-bold text-xl border-2 border-green-100">
                                    {{ substr($review->author_name, 0, 1) }}
                                </div>
                            @endif
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-900">{{ $review->author_name }}</h3>
                                <div class="flex items-center gap-2">
                                    <div class="flex text-yellow-400 text-sm">
                                        @for($i = 0; $i < $review->rating; $i++)
                                            ★
                                        @endfor
                                        @for($i = $review->rating; $i < 5; $i++)
                                            <span class="text-gray-300">★</span>
                                        @endfor
                                    </div>
                                    <span class="text-xs text-gray-500">{{ $review->relative_time_description }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Review Text -->
                        <p class="text-gray-700 leading-relaxed mb-4">
                            "{{ $review->text }}"
                        </p>

                        <!-- Google Badge -->
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                            <span>Posted on Google</span>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($reviews->hasPages())
                <div class="mt-12">
                    {{ $reviews->links() }}
                </div>
                @endif
            @else
                <!-- No Reviews -->
                <div class="text-center py-16">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">No Reviews Yet</h3>
                    <p class="text-gray-600 mb-8">Be the first to share your experience!</p>
                    <a href="https://www.google.com/search?q=Dt+Zalak+Vaghasia+Dietician+Rajkot" target="_blank" class="inline-block bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                        Write a Review
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <div class="relative bg-gray-900 rounded-3xl p-12 md:p-20 text-center overflow-hidden">
            <div class="absolute inset-0">
                <div class="absolute inset-0 bg-gradient-to-r from-green-900/90 to-blue-900/90"></div>
                <img src="{{ asset('images/pattern.png') }}" class="w-full h-full object-cover opacity-10" alt="Pattern">
            </div>
            <div class="relative z-10">
                <h3 class="text-3xl md:text-4xl font-bold text-white mb-6">Ready to Start Your Health Journey?</h3>
                <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">Join hundreds of satisfied clients who have transformed their health with personalized nutrition guidance.</p>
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
