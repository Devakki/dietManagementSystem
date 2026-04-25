<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    @if($siteSetting->google_analytics_id)
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $siteSetting->google_analytics_id }}"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', '{{ $siteSetting->google_analytics_id }}');
    </script>
    @endif

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">
    
    <title>@yield('title', 'Dt. Zalak Vaghasia - Best Dietician in Rajkot | Clinical Nutritionist')</title>
    <meta name="description" content="@yield('meta_description', 'Dt. Zalak Vaghasia - Expert Dietician & Clinical Nutritionist in Rajkot. Specializing in weight management, PCOD, diabetes diet, pregnancy nutrition. ' . $siteSetting->rating . ' ★ rated. Book consultation: ' . $siteSetting->phone_number)">

    <!-- Canonical URL -->
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="@yield('og_title', 'Dt. Zalak Vaghasia - Best Dietician in Rajkot')">
    <meta property="og:description" content="@yield('og_description', 'Expert Dietician & Clinical Nutritionist in Rajkot. ' . $siteSetting->rating . '★ rated. Book consultation.')">
    <meta property="og:image" content="@yield('og_image', asset('images/dt-zalak-og.jpg'))">
    <meta property="og:url" content="@yield('og_url', url()->current())">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="en_US">
    <meta property="og:site_name" content="Dt. Zalak Vaghasia">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', 'Dt. Zalak Vaghasia - Best Dietician in Rajkot')">
    <meta name="twitter:description" content="@yield('twitter_description', 'Expert Dietician & Clinical Nutritionist in Rajkot. ' . $siteSetting->rating . '★ rated.')">
    <meta name="twitter:image" content="@yield('twitter_image', asset('images/dt-zalak-og.jpg'))">

    <!-- Additional SEO Meta Tags -->
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="Dt. Zalak Vaghasia">
    <meta name="geo.region" content="IN-GJ">
    <meta name="geo.placename" content="Rajkot">
    <meta name="geo.position" content="22.3039;70.8022">
    <meta name="ICBM" content="22.3039, 70.8022">

    @if($siteSetting->meta_pixel_id)
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '{{ $siteSetting->meta_pixel_id }}');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id={{ $siteSetting->meta_pixel_id }}&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
    @endif

    @yield('structured_data')

    <script src="https://cdn.tailwindcss.com"></script>
    
    @if(config('services.recaptcha.site_key'))
    <!-- Google reCAPTCHA v3 -->
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
    @endif
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <!-- Top Bar -->
        <div class="bg-gradient-to-r from-green-600 to-blue-600 text-white py-2">
            <div class="container mx-auto px-4">
                <div class="flex flex-col sm:flex-row justify-between items-center text-sm gap-2">
                    <div class="flex items-center gap-4">
                        <a href="tel:{{ preg_replace('/[^0-9]/', '', $siteSetting->phone_number) }}" class="flex items-center gap-1 hover:underline">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                            </svg>
                            {{ $siteSetting->phone_number }}
                        </a>
                        <span class="hidden sm:inline">|</span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            {{ $siteSetting->working_hours }}
                        </span>
                    </div>
                    <div class="flex items-center gap-1">
                        <div class="flex text-yellow-400 text-xs">★★★★★</div>
                        <span class="ml-1">{{ $siteSetting->rating }} ({{ $siteSetting->total_reviews }} Reviews)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Navigation -->
        <nav class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="{{ route('home') }}" class="flex flex-col">
                    <span class="text-2xl font-bold text-gray-800">Dt. Zalak Vaghasia</span>
                    <span class="text-sm text-green-600 font-semibold">Dietician & Clinical Nutritionist</span>
                </a>
                <div class="hidden md:flex space-x-6 items-center">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-green-600 font-medium transition">Home</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-green-600 font-medium transition">About</a>
                    <a href="{{ route('programs') }}" class="text-gray-700 hover:text-green-600 font-medium transition">Programs</a>
                    <a href="{{ route('pricing') }}" class="text-gray-700 hover:text-green-600 font-medium transition">Pricing</a>
                    <a href="{{ route('blog.index') }}" class="text-gray-700 hover:text-green-600 font-medium transition">Blog</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-green-600 font-medium transition">Contact</a>
                    <a href="{{ route('start-journey') }}" class="bg-gradient-to-r from-green-600 to-blue-600 text-white px-5 py-2.5 rounded-xl font-semibold hover:shadow-lg hover:shadow-green-500/30 transition-all duration-300 transform hover:-translate-y-0.5">Start Journey</a>
                </div>
                <div class="md:hidden">
                    <a href="{{ route('start-journey') }}" class="bg-gradient-to-r from-green-600 to-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">Start Journey</a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white">
        <div class="container mx-auto px-4 py-12">
            <div class="grid md:grid-cols-3 gap-8">
                <!-- About Section -->
                <div>
                    <h3 class="text-xl font-bold mb-4">Dt. Zalak Vaghasia</h3>
                    <p class="text-gray-300 mb-4">Expert Dietician & Clinical Nutritionist providing personalized nutrition solutions in Rajkot, Gujarat.</p>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="flex text-yellow-400">★★★★★</div>
                        <span class="text-sm text-gray-300">{{ $siteSetting->rating }} ({{ $siteSetting->total_reviews }} Reviews)</span>
                    </div>
                    <a href="tel:{{ preg_replace('/[^0-9]/', '', $siteSetting->phone_number) }}" class="inline-block bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition font-semibold">
                        Call: {{ $siteSetting->phone_number }}
                    </a>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-white transition">About</a></li>
                        <li><a href="{{ route('programs') }}" class="text-gray-300 hover:text-white transition">Programs</a></li>
                        <li><a href="{{ route('pricing') }}" class="text-gray-300 hover:text-white transition">Pricing</a></li>
                        <li><a href="{{ route('blog.index') }}" class="text-gray-300 hover:text-white transition">Blog</a></li>
                        <li><a href="{{ route('start-journey') }}" class="text-gray-300 hover:text-white transition">Start Journey</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-white transition">Contact</a></li>
                    </ul>
                </div>

                <!-- Specializations -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Specializations</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li>Weight Management</li>
                        <li>Therapeutic Diet Planning</li>
                        <li>PCOD/PCOS Management</li>
                        <li>Diabetes & Lifestyle Disorders</li>
                        <li>Pregnancy & Child Nutrition</li>
                        <li>Sports Nutrition</li>
                    </ul>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Dt. Zalak Vaghasia - Dietician & Clinical Nutritionist. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Button -->
    @include('components.whatsapp-button')
</body>
</html>
