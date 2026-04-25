@extends('frontend.layout')

@section('title', $post->meta_title ?? $post->title . ' - Dr. Zalak Vaghasia Blog')
@section('meta_description', $post->meta_description ?? $post->excerpt)

@section('canonical', route('blog.show', $post->slug))
@section('og_title', $post->meta_title ?? $post->title)
@section('og_description', $post->meta_description ?? $post->excerpt)
@section('og_image', $post->featured_image ? asset('storage/' . $post->featured_image) : asset('images/dr-zalak-og.jpg'))
@section('og_url', route('blog.show', $post->slug))
@section('og_type', 'article')

@section('twitter_title', $post->meta_title ?? $post->title)
@section('twitter_description', $post->meta_description ?? $post->excerpt)
@section('twitter_image', $post->featured_image ? asset('storage/' . $post->featured_image) : asset('images/dr-zalak-og.jpg'))

@section('structured_data')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "{{ $post->title }}",
  "description": "{{ $post->excerpt }}",
  "image": "{{ $post->featured_image ? asset('storage/' . $post->featured_image) : asset('images/dr-zalak-og.jpg') }}",
  "datePublished": "{{ $post->published_at->toIso8601String() }}",
  "dateModified": "{{ $post->updated_at->toIso8601String() }}",
  "author": {
    "@type": "Person",
    "name": "{{ $post->author->name ?? 'Dr. Zalak Vaghasia' }}",
    "url": "{{ route('home') }}",
    "jobTitle": "Dietician & Clinical Nutritionist",
    "worksFor": {
      "@type": "MedicalBusiness",
      "name": "Dr. Zalak Vaghasia Clinic"
    }
  },
  "publisher": {
    "@type": "Organization",
    "name": "Dr. Zalak Vaghasia",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset('images/logo.png') }}"
    }
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ route('blog.show', $post->slug) }}"
  },
  "keywords": "{{ is_array($post->tags) ? implode(', ', $post->tags) : '' }}"
}
</script>
@endsection

@section('content')
<!-- Article Header -->
<article class="bg-white">
    <!-- Hero/Header Image -->
    <div class="relative h-[400px] md:h-[500px] w-full overflow-hidden">
        @if($post->featured_image)
        <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
        @else
        <div class="w-full h-full bg-gradient-to-br from-green-600 to-blue-600"></div>
        <div class="absolute inset-0 bg-black/30"></div>
        @endif
        
        <div class="absolute bottom-0 left-0 w-full p-8 md:p-16 text-white">
            <div class="container mx-auto max-w-4xl">
                @if($post->is_featured)
                <span class="inline-block bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full mb-4 shadow-lg">Featured Article</span>
                @endif
                
                <h1 class="text-3xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">{{ $post->title }}</h1>
                
                <div class="flex flex-wrap items-center gap-6 text-gray-200 text-sm md:text-base">
                    @if($post->author)
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center font-bold text-white">
                            {{ substr($post->author->name, 0, 1) }}
                        </div>
                        <span class="font-semibold text-white">{{ $post->author->name }}</span>
                    </div>
                    @endif

                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>{{ $post->published_at->format('F d, Y') }}</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>{{ ceil(str_word_count(strip_tags($post->content)) / 200) }} min read</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-12 lg:py-16">
        <div class="max-w-4xl mx-auto">
            <!-- Breadcrumb -->
            <nav class="mb-8 flex items-center gap-2 text-sm text-gray-500 overflow-x-auto whitespace-nowrap pb-2">
                <a href="{{ route('home') }}" class="hover:text-green-600 transition">Home</a>
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <a href="{{ route('blog.index') }}" class="hover:text-green-600 transition">Blog</a>
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-gray-900 font-medium truncate">{{ $post->title }}</span>
            </nav>

            <!-- Post Excerpt -->
            @if($post->excerpt)
            <div class="bg-gradient-to-r from-green-50 to-blue-50 border-l-4 border-green-500 p-8 rounded-r-xl mb-10">
                <p class="text-xl text-gray-800 font-medium italic leading-relaxed">{{ $post->excerpt }}</p>
            </div>
            @endif

            <!-- Post Content -->
            <div class="prose prose-lg md:prose-xl max-w-none prose-headings:text-gray-900 prose-headings:font-bold prose-p:text-gray-600 prose-p:leading-relaxed prose-a:text-green-600 prose-a:no-underline hover:prose-a:underline prose-img:rounded-2xl prose-img:shadow-lg prose-strong:text-gray-900 prose-li:text-gray-600">
                {!! $post->content !!}
            </div>

            <!-- Post Tags -->
            @if($post->tags && count($post->tags) > 0)
            <div class="mt-12 pt-8 border-t border-gray-100">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-sm font-bold text-gray-900 uppercase tracking-wider">Tags:</span>
                    @foreach($post->tags as $tag)
                    <span class="bg-gray-100 text-gray-700 px-4 py-2 rounded-full text-sm font-medium hover:bg-green-100 hover:text-green-700 transition cursor-pointer">#{{ $tag }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Author Box -->
            @if($post->author)
            <div class="mt-12 p-8 bg-white rounded-3xl shadow-xl border border-gray-100">
                <div class="flex flex-col md:flex-row items-center md:items-start gap-6 text-center md:text-left">
                    <div class="flex-shrink-0">
                        <div class="w-24 h-24 bg-gradient-to-br from-green-500 to-blue-600 text-white rounded-full flex items-center justify-center text-4xl font-bold shadow-lg">
                            {{ substr($post->author->name, 0, 1) }}
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">About {{ $post->author->name }}</h3>
                        <p class="text-gray-600 mb-4 leading-relaxed">Expert Dietician & Clinical Nutritionist with years of experience in personalized diet planning, weight management, and therapeutic nutrition. Dedicated to helping you achieve your health goals through science-backed nutritional advice.</p>
                        <a href="{{ route('about') }}" class="text-green-600 font-bold hover:text-green-700 inline-flex items-center gap-1">
                            View Profile
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</article>

<!-- Related Posts -->
@if($relatedPosts->count() > 0)
<section class="bg-gray-50 py-20">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-12">
            <h2 class="text-3xl font-bold text-gray-900">Related Articles</h2>
            <a href="{{ route('blog.index') }}" class="hidden md:inline-flex items-center gap-2 text-green-600 font-bold hover:text-green-700 transition">
                View All Articles
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($relatedPosts as $relatedPost)
            <article class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100 flex flex-col h-full">
                <div class="relative overflow-hidden h-48">
                    @if($relatedPost->featured_image)
                    <img src="{{ asset('storage/' . $relatedPost->featured_image) }}" alt="{{ $relatedPost->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-green-400 to-blue-500 flex items-center justify-center transform group-hover:scale-110 transition-transform duration-500">
                        <svg class="w-16 h-16 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                        </svg>
                    </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                
                <div class="p-6 flex-1 flex flex-col">
                    <div class="text-sm text-gray-500 mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        {{ $relatedPost->published_at->format('M d, Y') }}
                    </div>
                    
                    <h3 class="text-xl font-bold mb-3 text-gray-900 group-hover:text-green-600 transition-colors line-clamp-2">
                        <a href="{{ route('blog.show', $relatedPost->slug) }}">
                            {{ $relatedPost->title }}
                        </a>
                    </h3>
                    
                    <p class="text-gray-600 mb-4 line-clamp-2 flex-1">{{ Str::limit($relatedPost->excerpt, 100) }}</p>
                    
                    <a href="{{ route('blog.show', $relatedPost->slug) }}" class="inline-flex items-center gap-1 text-green-600 font-bold hover:text-green-700 transition group-hover:translate-x-2 duration-300 mt-auto">
                        Read Article
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
        
        <div class="mt-8 text-center md:hidden">
            <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-green-600 font-bold hover:text-green-700 transition">
                View All Articles
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<div class="container mx-auto px-4 pb-20">
    <div class="relative bg-gray-900 rounded-3xl p-12 md:p-20 text-center overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-r from-green-900/90 to-blue-900/90"></div>
            <img src="{{ asset('images/pattern.png') }}" class="w-full h-full object-cover opacity-10" alt="Pattern">
        </div>
        <div class="relative z-10">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Need Personalized Diet Advice?</h2>
            <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">Book a consultation with Dr. Zalak Vaghasia for customized nutrition plans tailored to your lifestyle.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:{{ preg_replace('/[^0-9]/', '', $siteSetting->phone_number) }}" class="px-8 py-4 bg-white text-gray-900 rounded-xl font-bold hover:bg-gray-100 transition shadow-lg flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.54 1.06l-1.257 1.13a11.042 11.042 0 005.516 5.516l1.13-1.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    Call: {{ $siteSetting->phone_number }}
                </a>
                <a href="{{ route('inquiry') }}" class="px-8 py-4 bg-transparent border-2 border-white text-white rounded-xl font-bold hover:bg-white hover:text-green-600 transition shadow-lg">
                    Book Appointment
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
