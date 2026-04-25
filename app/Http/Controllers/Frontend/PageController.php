<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AboutDoctor;
use App\Models\Program;
use App\Models\Inquiry;
use App\Models\PricingPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PageController extends Controller
{
    public function about()
    {
        $about = AboutDoctor::where('is_active', true)->first();
        return view('frontend.about', compact('about'));
    }

    public function programs()
    {
        $programs = Program::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        return view('frontend.programs', compact('programs'));
    }

    public function pricing()
    {
        $packages = PricingPackage::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        return view('frontend.pricing', compact('packages'));
    }

    public function reviews()
    {
        $reviews = \App\Models\Review::active()
            ->latest('time')
            ->paginate(12);
        return view('frontend.reviews', compact('reviews'));
    }

    public function inquiry()
    {
        return view('frontend.inquiry');
    }

    public function submitInquiry(Request $request)
    {
        // Anti-spam: Honeypot check - if filled, it's a bot
        if ($request->filled('website')) {
            // Log the spam attempt silently and redirect
            \Log::warning('Spam inquiry blocked - honeypot triggered', [
                'ip' => $request->ip(),
                'name' => $request->name,
            ]);
            return redirect()->route('inquiry')->with('spam_error', 'Your submission was blocked. Please try again.');
        }

        // Anti-spam: Time validation - form submitted too fast (< 3 seconds)
        $formTime = $request->input('form_time', 0);
        if (time() - $formTime < 3) {
            \Log::warning('Spam inquiry blocked - submitted too fast', [
                'ip' => $request->ip(),
                'time_diff' => time() - $formTime,
            ]);
            return redirect()->route('inquiry')->with('spam_error', 'Please take your time to fill out the form properly.');
        }

        // Anti-spam: reCAPTCHA v3 verification
        if (config('services.recaptcha.secret_key')) {
            $recaptchaToken = $request->input('recaptcha_token');
            
            if (empty($recaptchaToken)) {
                \Log::warning('Spam inquiry blocked - no reCAPTCHA token', [
                    'ip' => $request->ip(),
                ]);
                return redirect()->route('inquiry')->with('spam_error', 'Security verification failed. Please try again.');
            }

            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $recaptchaToken,
                'remoteip' => $request->ip(),
            ]);

            $recaptchaResult = $response->json();

            if (!($recaptchaResult['success'] ?? false) || ($recaptchaResult['score'] ?? 0) < config('services.recaptcha.min_score', 0.5)) {
                \Log::warning('Spam inquiry blocked - reCAPTCHA failed', [
                    'ip' => $request->ip(),
                    'score' => $recaptchaResult['score'] ?? 'N/A',
                    'success' => $recaptchaResult['success'] ?? false,
                ]);
                return redirect()->route('inquiry')->with('spam_error', 'Security verification failed. Please try again.');
            }
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'service' => 'required|string',
            'message' => 'required|string',
        ]);

        Inquiry::create($validated);

        return redirect()->route('inquiry')->with('success', 'Thank you for your inquiry! We will get back to you soon.');
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function submitContact(Request $request)
    {
        // Anti-spam: Honeypot check - if filled, it's a bot
        if ($request->filled('website')) {
            \Log::warning('Spam contact blocked - honeypot triggered', [
                'ip' => $request->ip(),
                'name' => $request->name,
            ]);
            return redirect()->route('contact')->with('spam_error', 'Your submission was blocked. Please try again.');
        }

        // Anti-spam: Time validation - form submitted too fast (< 3 seconds)
        $formTime = $request->input('form_time', 0);
        if (time() - $formTime < 3) {
            \Log::warning('Spam contact blocked - submitted too fast', [
                'ip' => $request->ip(),
                'time_diff' => time() - $formTime,
            ]);
            return redirect()->route('contact')->with('spam_error', 'Please take your time to fill out the form properly.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Save as inquiry with subject as service
        Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'service' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        return redirect()->route('contact')->with('success', 'Thank you for contacting us! We will respond to you shortly.');
    }

    /**
     * Show the start journey page with package selection.
     */
    public function startJourney()
    {
        $packages = PricingPackage::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        return view('frontend.start-journey', compact('packages'));
    }

    /**
     * Handle the start journey form submission.
     */
    public function submitJourney(Request $request)
    {
        // Anti-spam: Honeypot check
        if ($request->filled('website')) {
            \Log::warning('Spam journey blocked - honeypot triggered', [
                'ip' => $request->ip(),
                'name' => $request->name,
            ]);
            return redirect()->route('start-journey')->with('spam_error', 'Your submission was blocked. Please try again.');
        }

        // Anti-spam: Time validation
        $formTime = $request->input('form_time', 0);
        if (time() - $formTime < 3) {
            \Log::warning('Spam journey blocked - submitted too fast', [
                'ip' => $request->ip(),
                'time_diff' => time() - $formTime,
            ]);
            return redirect()->route('start-journey')->with('spam_error', 'Please take your time to fill out the form properly.');
        }

        // Anti-spam: reCAPTCHA v3 verification
        if (config('services.recaptcha.secret_key')) {
            $recaptchaToken = $request->input('recaptcha_token');
            
            if (empty($recaptchaToken)) {
                \Log::warning('Spam journey blocked - no reCAPTCHA token', [
                    'ip' => $request->ip(),
                ]);
                return redirect()->route('start-journey')->with('spam_error', 'Security verification failed. Please try again.');
            }

            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $recaptchaToken,
                'remoteip' => $request->ip(),
            ]);

            $recaptchaResult = $response->json();

            if (!($recaptchaResult['success'] ?? false) || ($recaptchaResult['score'] ?? 0) < config('services.recaptcha.min_score', 0.5)) {
                \Log::warning('Spam journey blocked - reCAPTCHA failed', [
                    'ip' => $request->ip(),
                    'score' => $recaptchaResult['score'] ?? 'N/A',
                    'success' => $recaptchaResult['success'] ?? false,
                ]);
                return redirect()->route('start-journey')->with('spam_error', 'Security verification failed. Please try again.');
            }
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'age' => 'required|integer|min:10|max:100',
            'gender' => 'required|in:male,female,other',
            'current_weight' => 'required|numeric|min:20|max:300',
            'target_weight' => 'required|numeric|min:20|max:300',
            'health_conditions' => 'nullable|array',
            'health_conditions.*' => 'string',
            'pricing_package_id' => 'required|exists:pricing_packages,id',
            'message' => 'nullable|string|max:2000',
        ]);

        // Get package name for service field
        $package = PricingPackage::find($validated['pricing_package_id']);

        Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'service' => 'Weight Loss - ' . ($package->name ?? 'Package Purchase'),
            'pricing_package_id' => $validated['pricing_package_id'],
            'current_weight' => $validated['current_weight'],
            'target_weight' => $validated['target_weight'],
            'age' => $validated['age'],
            'gender' => $validated['gender'],
            'health_conditions' => $validated['health_conditions'] ?? [],
            'source' => 'start-journey',
            'message' => $validated['message'] ?? '',
        ]);

        return redirect()->route('start-journey')->with('success', 'Thank you for starting your weight loss journey with us! We will contact you within 24 hours to discuss your personalized diet plan.');
    }
}
