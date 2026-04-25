@extends('frontend.layout')

@section('title', 'Programs & Services - Dt. Zalak Vaghasia | Personalized Diet Plans in Rajkot')
@section('meta_description', 'Explore our comprehensive nutrition programs including weight management, PCOD diet, diabetes care, pregnancy nutrition, and sports nutrition by expert dietician in Rajkot.')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-green-50 via-white to-blue-50 py-20 lg:py-28 overflow-hidden">
    <!-- Decorative Background Elements -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-green-100 rounded-full blur-3xl opacity-30 animate-pulse"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-blue-100 rounded-full blur-3xl opacity-30 animate-pulse" style="animation-delay: 1s;"></div>

    <div class="container mx-auto px-4 relative z-10 text-center">
        <span class="inline-block py-1 px-3 rounded-full bg-purple-100 text-purple-600 text-sm font-semibold mb-4">Our Offerings</span>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6">Programs & <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Services</span></h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">Personalized nutrition solutions tailored to your unique health goals and lifestyle.</p>
    </div>
</section>

<!-- Programs Grid -->
<section class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto space-y-16">
            <!-- Weight Management -->
            <div class="group relative bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100">
                <div class="absolute top-0 right-0 w-64 h-64 bg-green-50 rounded-full -mr-32 -mt-32 transition-transform duration-500 group-hover:scale-150"></div>
                <div class="grid md:grid-cols-2 gap-8 relative z-10">
                    <div class="p-8 md:p-12 flex flex-col justify-center">
                        <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center text-4xl mb-6">🏃</div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-4">Weight Management</h3>
                        <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                            Achieve your ideal weight naturally with our scientifically designed programs. We focus on sustainable results through balanced nutrition, lifestyle modifications, and personalized meal plans.
                        </p>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center gap-3 text-gray-700">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Customized diet plans based on body type
                            </li>
                            <li class="flex items-center gap-3 text-gray-700">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Weight loss and weight gain programs
                            </li>
                            <li class="flex items-center gap-3 text-gray-700">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                No starvation, no extreme restrictions
                            </li>
                        </ul>
                        <a href="{{ route('inquiry') }}" class="inline-flex items-center gap-2 text-green-600 font-bold hover:text-green-700 transition group-hover:translate-x-2 duration-300">
                            Get Started <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                    <div class="h-[300px] md:h-full relative overflow-hidden">
                        <img src="{{ asset('images/programs/weight_loss_program_1765087726832.png') }}" alt="Weight Management" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>
                </div>
            </div>

            <!-- PCOD/PCOS Management -->
            <div class="group relative bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100">
                <div class="absolute top-0 left-0 w-64 h-64 bg-purple-50 rounded-full -ml-32 -mt-32 transition-transform duration-500 group-hover:scale-150"></div>
                <div class="grid md:grid-cols-2 gap-8 relative z-10">
                    <div class="h-[300px] md:h-full relative overflow-hidden order-2 md:order-1">
                        <img src="{{ asset('images/programs/pcod_pcos_program_1765087770291.png') }}" alt="PCOD/PCOS Care" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>
                    <div class="p-8 md:p-12 flex flex-col justify-center order-1 md:order-2">
                        <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center text-4xl mb-6">💊</div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-4">PCOD/PCOS Care</h3>
                        <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                            Restore hormonal balance naturally. Our specialized diet plans help manage PCOD/PCOS symptoms, regulate cycles, and improve overall reproductive health without heavy medication.
                        </p>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center gap-3 text-gray-700">
                                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Hormone-balancing meal plans
                            </li>
                            <li class="flex items-center gap-3 text-gray-700">
                                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Insulin resistance management
                            </li>
                            <li class="flex items-center gap-3 text-gray-700">
                                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Sustainable lifestyle modifications
                            </li>
                        </ul>
                        <a href="{{ route('inquiry') }}" class="inline-flex items-center gap-2 text-purple-600 font-bold hover:text-purple-700 transition group-hover:translate-x-2 duration-300">
                            Get Started <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Diabetes Management -->
            <div class="group relative bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100">
                <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50 rounded-full -mr-32 -mt-32 transition-transform duration-500 group-hover:scale-150"></div>
                <div class="grid md:grid-cols-2 gap-8 relative z-10">
                    <div class="p-8 md:p-12 flex flex-col justify-center">
                        <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center text-4xl mb-6">🩸</div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-4">Diabetes Care</h3>
                        <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                            Take control of your blood sugar levels. Our evidence-based nutrition strategies help manage Type 1 and Type 2 diabetes, preventing complications and improving quality of life.
                        </p>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center gap-3 text-gray-700">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Customized diabetic diet plans
                            </li>
                            <li class="flex items-center gap-3 text-gray-700">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Carbohydrate counting guidance
                            </li>
                            <li class="flex items-center gap-3 text-gray-700">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Pre-diabetes prevention programs
                            </li>
                        </ul>
                        <a href="{{ route('inquiry') }}" class="inline-flex items-center gap-2 text-blue-600 font-bold hover:text-blue-700 transition group-hover:translate-x-2 duration-300">
                            Get Started <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                    <div class="h-[300px] md:h-full relative overflow-hidden">
                        <img src="{{ asset('images/programs/diabetes_management_program_1765087754944.png') }}" alt="Diabetes Care" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>
                </div>
            </div>

            <!-- Pregnancy & Child Nutrition -->
            <div class="group relative bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100">
                <div class="absolute top-0 left-0 w-64 h-64 bg-pink-50 rounded-full -ml-32 -mt-32 transition-transform duration-500 group-hover:scale-150"></div>
                <div class="grid md:grid-cols-2 gap-8 relative z-10">
                    <div class="h-[300px] md:h-full relative overflow-hidden order-2 md:order-1">
                        <img src="{{ asset('images/programs/pregnancy_child_program_1765087791252.png') }}" alt="Pregnancy & Child Care" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>
                    <div class="p-8 md:p-12 flex flex-col justify-center order-1 md:order-2">
                        <div class="w-16 h-16 bg-pink-100 rounded-2xl flex items-center justify-center text-4xl mb-6">🤰</div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-4">Pregnancy & Child Care</h3>
                        <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                            Nurturing healthy beginnings. We provide specialized nutrition support for expecting mothers and growing children to ensure optimal health and development at every stage.
                        </p>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center gap-3 text-gray-700">
                                <svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Pre-conception and pregnancy nutrition
                            </li>
                            <li class="flex items-center gap-3 text-gray-700">
                                <svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Post-natal diet and lactation support
                            </li>
                            <li class="flex items-center gap-3 text-gray-700">
                                <svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Children's nutrition and healthy eating
                            </li>
                        </ul>
                        <a href="{{ route('inquiry') }}" class="inline-flex items-center gap-2 text-pink-600 font-bold hover:text-pink-700 transition group-hover:translate-x-2 duration-300">
                            Get Started <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sports Nutrition & Other Services -->
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Sports Nutrition -->
                <div class="group bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden hover:-translate-y-2 transition-transform duration-300">
                    <div class="h-64 overflow-hidden relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent z-10"></div>
                        <img src="{{ asset('images/programs/sports_nutrition_program_1765087740576.png') }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700" alt="Sports Nutrition">
                        <div class="absolute bottom-4 left-6 z-20">
                             <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center text-2xl mb-2">⚡</div>
                        </div>
                    </div>
                    <div class="p-8 pt-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Sports Nutrition</h3>
                        <p class="text-gray-600 mb-6">Tailored nutrition strategies for athletes to optimize performance, enhance recovery, and achieve peak fitness.</p>
                        <a href="{{ route('inquiry') }}" class="text-orange-600 font-bold hover:text-orange-700 inline-flex items-center gap-1">
                            Learn More <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>

                <!-- Clinical Nutrition -->
                <div class="group bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden hover:-translate-y-2 transition-transform duration-300">
                    <div class="h-64 overflow-hidden relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent z-10"></div>
                        <img src="{{ asset('images/programs/clinical_nutrition_program_1765087805528.png') }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700" alt="Clinical Nutrition">
                        <div class="absolute bottom-4 left-6 z-20">
                             <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-2xl mb-2">🩺</div>
                        </div>
                    </div>
                    <div class="p-8 pt-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Clinical Nutrition</h3>
                        <p class="text-gray-600 mb-6">Specialized care for thyroid, cholesterol, heart health, digestive issues, and hypertension management.</p>
                        <a href="{{ route('inquiry') }}" class="text-indigo-600 font-bold hover:text-indigo-700 inline-flex items-center gap-1">
                            Learn More <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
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
            <h3 class="text-3xl md:text-4xl font-bold text-white mb-6">Not Sure Which Program is Right for You?</h3>
            <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">Book a free consultation and let's discuss your health goals. We'll help you choose the perfect plan.</p>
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
