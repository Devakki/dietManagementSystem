@extends('frontend.layout')

@section('title', 'Start Your Weight Loss Journey - Dt. Zalak Vaghasia | Best Dietician in Rajkot')
@section('meta_description', 'Begin your transformation with a personalized diet plan. Fill in your details and choose the perfect package for your weight loss goals.')

@section('content')
<!-- Anti-spam Error Message -->
@if(session('spam_error'))
<div class="container mx-auto px-4 pt-8">
    <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-sm">
        <div class="bg-red-100 p-2 rounded-full">
            <svg class="w-6 h-6 flex-shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
        </div>
        <span class="font-medium">{{ session('spam_error') }}</span>
    </div>
</div>
@endif

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-green-50 via-white to-blue-50 py-16 lg:py-20 overflow-hidden">
    <!-- Decorative Background Elements -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-green-100 rounded-full blur-3xl opacity-30 animate-pulse"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-blue-100 rounded-full blur-3xl opacity-30 animate-pulse" style="animation-delay: 1s;"></div>

    <div class="container mx-auto px-4 relative z-10 text-center">
        <span class="inline-block py-1 px-3 rounded-full bg-green-100 text-green-600 text-sm font-semibold mb-4">Transform Your Life</span>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6">Start Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-blue-600">Weight Loss Journey</span></h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">Take the first step towards a healthier you. Fill in your details, select a package, and let us create your personalized diet plan.</p>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-12 bg-white border-b">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="grid grid-cols-4 gap-4 text-center">
                <div class="relative">
                    <div class="w-12 h-12 mx-auto bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-xl mb-3">1</div>
                    <p class="text-sm font-semibold text-gray-900">Fill Details</p>
                    <div class="hidden md:block absolute top-6 left-[60%] w-[80%] h-0.5 bg-green-200"></div>
                </div>
                <div class="relative">
                    <div class="w-12 h-12 mx-auto bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-xl mb-3">2</div>
                    <p class="text-sm font-semibold text-gray-900">Choose Package</p>
                    <div class="hidden md:block absolute top-6 left-[60%] w-[80%] h-0.5 bg-green-200"></div>
                </div>
                <div class="relative">
                    <div class="w-12 h-12 mx-auto bg-gray-300 rounded-full flex items-center justify-center text-white font-bold text-xl mb-3">3</div>
                    <p class="text-sm font-semibold text-gray-500">Get Diet Plan</p>
                    <div class="hidden md:block absolute top-6 left-[60%] w-[80%] h-0.5 bg-gray-200"></div>
                </div>
                <div>
                    <div class="w-12 h-12 mx-auto bg-gray-300 rounded-full flex items-center justify-center text-white font-bold text-xl mb-3">4</div>
                    <p class="text-sm font-semibold text-gray-500">Achieve Goals</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Form Section -->
<section class="py-16 lg:py-24 bg-gray-50">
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

            <form action="{{ route('start-journey.submit') }}" method="POST" id="startJourneyForm" class="space-y-12">
                @csrf
                
                <!-- Anti-spam: Honeypot field -->
                <div style="position: absolute; left: -9999px;" aria-hidden="true">
                    <input type="text" name="website" tabindex="-1" autocomplete="off" value="">
                </div>
                
                <!-- Anti-spam: Time validation -->
                <input type="hidden" name="form_time" value="{{ time() }}">
                
                <!-- Google reCAPTCHA v3 token -->
                <input type="hidden" name="recaptcha_token" id="recaptcha_token">

                <!-- Step 1: Personal Details -->
                <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 md:p-12">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold">1</div>
                        <h2 class="text-2xl font-bold text-gray-900">Your Personal Details</h2>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div class="space-y-2">
                            <label for="name" class="block text-sm font-semibold text-gray-700">Full Name *</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all duration-300 hover:bg-white @error('name') border-red-500 bg-red-50 @enderror"
                                placeholder="Enter your full name">
                            @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="space-y-2">
                            <label for="phone" class="block text-sm font-semibold text-gray-700">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all duration-300 hover:bg-white @error('phone') border-red-500 bg-red-50 @enderror"
                                placeholder="Your phone number">
                            @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="space-y-2">
                            <label for="email" class="block text-sm font-semibold text-gray-700">Email Address *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all duration-300 hover:bg-white @error('email') border-red-500 bg-red-50 @enderror"
                                placeholder="your.email@example.com">
                            @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Age -->
                        <div class="space-y-2">
                            <label for="age" class="block text-sm font-semibold text-gray-700">Age *</label>
                            <input type="number" id="age" name="age" value="{{ old('age') }}" required min="10" max="100"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all duration-300 hover:bg-white @error('age') border-red-500 bg-red-50 @enderror"
                                placeholder="Your age">
                            @error('age')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Gender -->
                        <div class="space-y-2">
                            <label for="gender" class="block text-sm font-semibold text-gray-700">Gender *</label>
                            <select id="gender" name="gender" required
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all duration-300 hover:bg-white @error('gender') border-red-500 bg-red-50 @enderror">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('gender')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Current Weight -->
                        <div class="space-y-2">
                            <label for="current_weight" class="block text-sm font-semibold text-gray-700">Current Weight (kg) *</label>
                            <input type="number" step="0.1" id="current_weight" name="current_weight" value="{{ old('current_weight') }}" required min="20" max="300"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all duration-300 hover:bg-white @error('current_weight') border-red-500 bg-red-50 @enderror"
                                placeholder="e.g., 75">
                            @error('current_weight')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Target Weight -->
                        <div class="space-y-2">
                            <label for="target_weight" class="block text-sm font-semibold text-gray-700">Target Weight (kg) *</label>
                            <input type="number" step="0.1" id="target_weight" name="target_weight" value="{{ old('target_weight') }}" required min="20" max="300"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all duration-300 hover:bg-white @error('target_weight') border-red-500 bg-red-50 @enderror"
                                placeholder="e.g., 65">
                            @error('target_weight')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Health Conditions -->
                        <div class="md:col-span-2 space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">Any Health Conditions? (Select all that apply)</label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-3">
                                @php
                                $conditions = [
                                    'diabetes' => 'Diabetes',
                                    'pcod' => 'PCOD/PCOS',
                                    'thyroid' => 'Thyroid',
                                    'hypertension' => 'Hypertension',
                                    'cholesterol' => 'High Cholesterol',
                                    'fatty_liver' => 'Fatty Liver',
                                    'gastric' => 'Gastric Issues',
                                    'none' => 'None of these'
                                ];
                                $oldConditions = old('health_conditions', []);
                                @endphp
                                @foreach($conditions as $value => $label)
                                <label class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-200 hover:border-green-500 cursor-pointer transition">
                                    <input type="checkbox" name="health_conditions[]" value="{{ $value }}" 
                                        {{ in_array($value, $oldConditions) ? 'checked' : '' }}
                                        class="w-5 h-5 text-green-600 rounded focus:ring-green-500">
                                    <span class="text-sm text-gray-700">{{ $label }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Message/Goals -->
                        <div class="md:col-span-2 space-y-2">
                            <label for="message" class="block text-sm font-semibold text-gray-700">Your Goals & Any Special Requirements</label>
                            <textarea id="message" name="message" rows="3"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all duration-300 hover:bg-white resize-none @error('message') border-red-500 bg-red-50 @enderror"
                                placeholder="Tell us about your weight loss goals, dietary preferences, or any special requirements...">{{ old('message') }}</textarea>
                            @error('message')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Step 2: Select Package -->
                <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 md:p-12">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold">2</div>
                        <h2 class="text-2xl font-bold text-gray-900">Choose Your Package</h2>
                    </div>

                    @if($packages->count() > 0)
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($packages as $package)
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="pricing_package_id" value="{{ $package->id }}" 
                                {{ old('pricing_package_id', request('package')) == $package->id ? 'checked' : '' }}
                                {{ $loop->first && !old('pricing_package_id') && !request('package') ? 'checked' : '' }}
                                class="peer sr-only" required>
                            
                            <div class="h-full bg-white rounded-2xl border-2 border-gray-200 p-6 transition-all duration-300 peer-checked:border-green-500 peer-checked:shadow-lg peer-checked:shadow-green-100 hover:border-green-300 {{ $package->is_popular ? 'ring-2 ring-green-200' : '' }}">
                                
                                @if($package->is_popular)
                                <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-1 rounded-full text-xs font-bold shadow-lg">
                                    Most Popular
                                </div>
                                @endif

                                <!-- Selected indicator -->
                                <div class="absolute top-4 right-4 w-6 h-6 rounded-full border-2 border-gray-300 peer-checked:border-green-500 peer-checked:bg-green-500 flex items-center justify-center transition-all">
                                    <svg class="w-4 h-4 text-white opacity-0 peer-checked:opacity-100" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </div>

                                <h3 class="text-xl font-bold text-gray-900 mb-2 {{ $package->is_popular ? 'mt-2' : '' }}">{{ $package->name }}</h3>
                                
                                @if($package->description)
                                <p class="text-gray-600 text-sm mb-4">{{ $package->description }}</p>
                                @endif

                                <div class="mb-4">
                                    <span class="text-3xl font-bold text-gray-900">₹{{ number_format($package->price, 0) }}</span>
                                    @if($package->duration)
                                    <span class="text-gray-500 text-sm">/ {{ $package->duration }}</span>
                                    @endif
                                </div>

                                @if($package->features && count($package->features) > 0)
                                <ul class="space-y-2">
                                    @foreach(array_slice($package->features, 0, 4) as $feature)
                                    <li class="flex items-start gap-2 text-sm text-gray-600">
                                        <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        {{ $feature }}
                                    </li>
                                    @endforeach
                                </ul>
                                @endif
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @error('pricing_package_id')
                    <p class="text-red-500 text-sm mt-4">{{ $message }}</p>
                    @enderror
                    @else
                    <div class="text-center py-8">
                        <p class="text-gray-600">Contact us for custom pricing options.</p>
                    </div>
                    @endif
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                    <button type="submit" class="inline-flex items-center gap-3 px-12 py-5 bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl hover:shadow-green-500/30 transition-all duration-300 transform hover:-translate-y-1">
                        <span>Start My Weight Loss Journey</span>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </button>
                    <p class="text-sm text-gray-500 mt-4">We'll contact you within 24 hours to discuss your personalized diet plan.</p>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Trust Indicators -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold text-green-600 mb-2">{{ $siteSetting->rating }}★</div>
                <div class="text-sm text-gray-600">Google Rating</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-green-600 mb-2">{{ $siteSetting->total_clients }}+</div>
                <div class="text-sm text-gray-600">Happy Clients</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-green-600 mb-2">5+</div>
                <div class="text-sm text-gray-600">Years Experience</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-green-600 mb-2">100%</div>
                <div class="text-sm text-gray-600">Personalized Plans</div>
            </div>
        </div>
    </div>
</section>

@if(config('services.recaptcha.site_key'))
<script>
    document.getElementById('startJourneyForm').addEventListener('submit', function(e) {
        e.preventDefault();
        var form = this;
        
        grecaptcha.ready(function() {
            grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', {action: 'start_journey'}).then(function(token) {
                document.getElementById('recaptcha_token').value = token;
                form.submit();
            });
        });
    });
</script>
@endif

<style>
    input[type="radio"]:checked + div {
        border-color: rgb(34 197 94);
        box-shadow: 0 10px 15px -3px rgb(34 197 94 / 0.1);
    }
    input[type="radio"]:checked + div .absolute.top-4.right-4 {
        border-color: rgb(34 197 94);
        background-color: rgb(34 197 94);
    }
    input[type="radio"]:checked + div .absolute.top-4.right-4 svg {
        opacity: 1;
    }
</style>
@endsection
