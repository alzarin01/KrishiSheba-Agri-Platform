<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use App\Models\Category;
use App\Models\Article;
use App\Models\MarketPrice;
use App\Models\Supply;
use App\Models\User;
use App\Models\AiDiagnosis;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCrops = Product::where('status', 'approved')
            ->with(['farmer', 'category'])
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::withCount(['products' => function($q) {
            $q->where('status', 'approved');
        }])->get();

        $latestArticles = Article::where('is_published', true)
            ->with('author')
            ->latest()
            ->take(3)
            ->get();

        $marketPrices = MarketPrice::latest('price_date')
            ->take(6)
            ->get();

        $featuredSupplies = Supply::where('is_active', true)
            ->latest()
            ->take(4)
            ->get();

        $stats = [
            'total_farmers' => User::where('role', 'farmer')->count(),
            'total_buyers' => User::where('role', 'buyer')->count(),
            'total_crops' => Product::where('status', 'approved')->count(),
            'total_experts' => User::where('role', 'expert')->count(),
        ];

        return view('home', compact('featuredCrops', 'categories', 'latestArticles', 'marketPrices', 'featuredSupplies', 'stats'));
    }

    public function setLocale($locale)
    {
        if (in_array($locale, ['en', 'bn'])) {
            session(['locale' => $locale]);
        }
        return redirect()->back();
    }

    public function weather(Request $request)
    {
        $selectedDistrict = $request->get('district', 'Bogura');

        // Bangladesh district agricultural weather profiles
        $districts = [
            'Bogura' => [
                'temp' => 29, 'condition_en' => 'Partly Cloudy', 'condition_bn' => 'আংশিক মেঘলা',
                'humidity' => 68, 'rainfall' => '15%', 'wind' => '12 km/h',
                'advisory_en' => 'Favorable weather for potato sowing and vegetable weeding. Morning dew may promote fungal growth, inspect foliage.',
                'advisory_bn' => 'আলু রোপণ ও রবি সবজি নিড়ানোর জন্য অনুকূল আবহাওয়া। ভোরের কুয়াশায় ছত্রাক সংক্রমণের ঝুঁকি রয়েছে, নিয়মিত পরিদর্শন করুন।',
                'icon' => 'fa-cloud-sun'
            ],
            'Dinajpur' => [
                'temp' => 28, 'condition_en' => 'Sunny', 'condition_bn' => 'রৌদ্রোজ্জ্বল',
                'humidity' => 60, 'rainfall' => '5%', 'wind' => '10 km/h',
                'advisory_en' => 'Ideal time for drying paddy grains. Maintain light irrigation in wheat and mustard fields.',
                'advisory_bn' => 'ধান শুকানো ও মাড়াইয়ের উপযুক্ত সময়। গম ও সরিষার জমিতে পরিমিত সেচ প্রদান করুন।',
                'icon' => 'fa-sun'
            ],
            'Rajshahi' => [
                'temp' => 31, 'condition_en' => 'Clear Sky', 'condition_bn' => 'পরিষ্কার আকাশ',
                'humidity' => 55, 'rainfall' => '0%', 'wind' => '14 km/h',
                'advisory_en' => 'Pruning and organic fertilization recommended for mango orchards.',
                'advisory_bn' => 'আম বাগানে সুষম জৈব সার প্রয়োগ ও হালকা ডালপালা ছাঁটাইয়ের উপযুক্ত সময়।',
                'icon' => 'fa-sun'
            ],
            'Rangpur' => [
                'temp' => 27, 'condition_en' => 'Light Breeze', 'condition_bn' => 'মৃদু হাওয়া',
                'humidity' => 70, 'rainfall' => '10%', 'wind' => '9 km/h',
                'advisory_en' => 'Prepare seedbeds for Boro rice seedling nursery.',
                'advisory_bn' => 'বোরো ধানের চারা তৈরির জন্য বীজতলা প্রস্তুতির কাজ শুরু করতে পারেন।',
                'icon' => 'fa-wind'
            ],
            'Dhaka' => [
                'temp' => 30, 'condition_en' => 'Hazy Sunshine', 'condition_bn' => 'কুয়াশাচ্ছন্ন রোদ',
                'humidity' => 65, 'rainfall' => '10%', 'wind' => '11 km/h',
                'advisory_en' => 'Urban rooftop farms should apply liquid organic compost and maintain soil moisture.',
                'advisory_bn' => 'ছাদবাগান ও নার্সারিতে তরল জৈব সার ও প্রয়োজনীয় আর্দ্রতা বজায় রাখুন।',
                'icon' => 'fa-smog'
            ],
            'Cumilla' => [
                'temp' => 29, 'condition_en' => 'Scattered Clouds', 'condition_bn' => 'বিক্ষিপ্ত মেঘ',
                'humidity' => 74, 'rainfall' => '25%', 'wind' => '13 km/h',
                'advisory_en' => 'Light rain expected. Ensure proper drainage channels in winter vegetable plots.',
                'advisory_bn' => 'হালকা বৃষ্টির সম্ভাবনা আছে। শীতকালীন সবজির জমিতে পানি নিষ্কাশন ব্যবস্থা নিশ্চিত করুন।',
                'icon' => 'fa-cloud-rain'
            ],
            'Sylhet' => [
                'temp' => 26, 'condition_en' => 'Overcast with Drizzle', 'condition_bn' => 'গুঁড়ি গুঁড়ি বৃষ্টি',
                'humidity' => 82, 'rainfall' => '40%', 'wind' => '15 km/h',
                'advisory_en' => 'Tea gardens require drainage maintenance. Delay pesticide sprays until rain stops.',
                'advisory_bn' => 'চা বাগানে পানি নিষ্কাশন তদারকি করুন। বৃষ্টি থামার আগে কোনো বালাইনাশক স্প্রে করবেন না।',
                'icon' => 'fa-cloud-showers-heavy'
            ],
            'Jashore' => [
                'temp' => 30, 'condition_en' => 'Pleasant Sunshine', 'condition_bn' => 'মনোরম রোদ',
                'humidity' => 62, 'rainfall' => '5%', 'wind' => '10 km/h',
                'advisory_en' => 'Commercial flower and vegetable harvesting can proceed safely.',
                'advisory_bn' => 'বাণিজ্যিক ফুল চাষ ও শীতকালীন শাকসবজি বাজারজাত করার চমৎকার সময়।',
                'icon' => 'fa-sun'
            ],
            'Mymensingh' => [
                'temp' => 28, 'condition_en' => 'Mild Foggy Morning', 'condition_bn' => 'হালকা কুয়াশা',
                'humidity' => 72, 'rainfall' => '10%', 'wind' => '8 km/h',
                'advisory_en' => 'Aman rice harvesting at peak. Keep harvested bundles elevated from damp soil.',
                'advisory_bn' => 'আমন ধান কাটার ধুম চলছে। ভেজা মাটিতে ধান ফেলে রাখবেন না, মাচায় রাখুন।',
                'icon' => 'fa-cloud-sun'
            ],
            'Barishal' => [
                'temp' => 29, 'condition_en' => 'Coastal Humid', 'condition_bn' => 'উপকূলীয় আর্দ্র',
                'humidity' => 78, 'rainfall' => '20%', 'wind' => '16 km/h',
                'advisory_en' => 'Check betel leaf (Paan) boroj for leaf rot disease caused by high humidity.',
                'advisory_bn' => 'পান বরজে পাতা পচা রোগের লক্ষণ পর্যবেক্ষণ করুন এবং আক্রান্ত পাতা দ্রুত সরিয়ে ফেলুন।',
                'icon' => 'fa-water'
            ],
        ];

        $weatherData = $districts[$selectedDistrict] ?? $districts['Bogura'];

        return view('weather', compact('districts', 'selectedDistrict', 'weatherData'));
    }

    public function marketPrices(Request $request)
    {
        $query = MarketPrice::query();

        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('crop_name_en', 'like', "%{$search}%")
                  ->orWhere('crop_name_bn', 'like', "%{$search}%")
                  ->orWhere('market_name_en', 'like', "%{$search}%")
                  ->orWhere('market_name_bn', 'like', "%{$search}%");
            });
        }

        $marketPrices = $query->latest('price_date')->paginate(15);
        $districts = MarketPrice::select('district')->distinct()->pluck('district');

        return view('market-prices', compact('marketPrices', 'districts'));
    }

    public function aiScanner()
    {
        $recentScans = auth()->check() 
            ? AiDiagnosis::where('user_id', auth()->id())->latest()->take(5)->get()
            : collect([]);

        return view('ai-scanner', compact('recentScans'));
    }

    public function processAiScan(Request $request)
    {
        $request->validate([
            'leaf_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'crop_type' => 'nullable|string|max:50',
        ], [
            'leaf_image.required' => app()->getLocale() === 'bn'
                ? 'দয়া করে পাতার একটি ছবি আপলোড করুন।'
                : 'Please upload a leaf image for diagnosis.',
            'leaf_image.image' => app()->getLocale() === 'bn'
                ? 'আপলোড করা ফাইলটি অবশ্যই একটি বৈধ ছবি হতে হবে।'
                : 'The uploaded file must be a valid image.',
            'leaf_image.mimes' => app()->getLocale() === 'bn'
                ? 'ছবির ফরম্যাট JPEG, PNG, JPG বা WEBP হতে হবে।'
                : 'Supported formats: JPEG, PNG, JPG, WEBP.',
            'leaf_image.max' => app()->getLocale() === 'bn'
                ? 'ছবির আকার ৫ মেগাবাইটের বেশি হতে পারবে না।'
                : 'Image size must not exceed 5MB.',
        ]);

        $cropHint = $request->input('crop_type', 'auto');
        $uploadedFile = $request->file('leaf_image');

        Storage::disk('public')->makeDirectory('ai_scans');
        $imagePath = $uploadedFile->store('ai_scans', 'public');
        $fullPath = Storage::disk('public')->path($imagePath);

        $aiBaseUrl = rtrim((string) config('services.ai_service.url', 'http://127.0.0.1:8001'), '/');
        $timeout = (int) config('services.ai_service.timeout', 20);

        try {
            $response = Http::timeout($timeout)
                ->acceptJson()
                ->attach(
                    'file',
                    fopen($fullPath, 'rb'),
                    $uploadedFile->getClientOriginalName() ?: 'leaf.jpg'
                )
                ->post("{$aiBaseUrl}/predict", [
                    'crop_hint' => $cropHint,
                ]);
        } catch (ConnectionException $e) {
            Storage::disk('public')->delete($imagePath);
            Log::error('AI CNN service connection failed: ' . $e->getMessage());

            return back()->withInput()->with('error', app()->getLocale() === 'bn'
                ? 'এআই রোগ নির্ণয় সার্ভিস (FastAPI TensorFlow CNN) বর্তমানে সংযুক্ত নয়। অনুগ্রহ করে এআই সার্ভিস চালু করুন অথবা সরাসরি কৃষি বিশেষজ্ঞের পরামর্শ নিন।'
                : 'The AI CNN disease detection service is currently unavailable. Please ensure the FastAPI TensorFlow service is running or consult an agricultural expert.');
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($imagePath);
            Log::error('AI CNN request error: ' . $e->getMessage());

            return back()->withInput()->with('error', app()->getLocale() === 'bn'
                ? 'ছবি বিশ্লেষণের সময় একটি ত্রুটি ঘটেছে। আবার চেষ্টা করুন।'
                : 'An unexpected error occurred while contacting the AI diagnosis service.');
        }

        if ($response->status() === 400 || $response->status() === 422) {
            Storage::disk('public')->delete($imagePath);
            $detail = $response->json('detail') ?: 'Invalid or unsupported leaf image.';
            return back()->withInput()->with('error', $detail);
        }

        if (!$response->successful()) {
            Storage::disk('public')->delete($imagePath);
            $detail = $response->json('detail') ?: 'AI model prediction failed.';
            Log::error('AI CNN service HTTP error ' . $response->status() . ': ' . $detail);

            return back()->withInput()->with('error', app()->getLocale() === 'bn'
                ? "এআই মডেল থেকে ফলাফল পাওয়া যায়নি: {$detail}"
                : "AI model prediction error: {$detail}");
        }

        $data = $response->json();
        if (!is_array($data) || !isset($data['disease_name_en'], $data['confidence'])) {
            Storage::disk('public')->delete($imagePath);
            return back()->withInput()->with('error', app()->getLocale() === 'bn'
                ? 'এআই সার্ভিস থেকে অপ্রত্যাশিত তথ্য পাওয়া গেছে।'
                : 'Received an unexpected response format from the AI service.');
        }

        $detectedCrop = $data['detected_crop'] ?? ($cropHint ?: 'unknown');

        $diagnosis = AiDiagnosis::create([
            'user_id' => auth()->id(),
            'crop_type' => $detectedCrop,
            'disease_name_en' => $data['disease_name_en'],
            'disease_name_bn' => $data['disease_name_bn'] ?? $data['disease_name_en'],
            'confidence' => (int) round((float) $data['confidence']),
            'image_path' => $imagePath,
            'symptoms' => $data['symptoms'] ?? null,
            'treatment_organic' => $data['treatment_organic'] ?? null,
            'treatment_chemical' => $data['treatment_chemical'] ?? null,
        ]);

        $isUncertain = (bool) ($data['is_uncertain'] ?? false);
        $flashMsg = $isUncertain
            ? (app()->getLocale() === 'bn'
                ? 'এআই বিশ্লেষণ সম্পন্ন হয়েছে, তবে ছবিটি স্পষ্ট বা নিশ্চিত নয়। নিচের নির্দেশনা দেখুন।'
                : 'AI analysis complete, but the prediction has low confidence. Please review the guidance below.')
            : (app()->getLocale() === 'bn'
                ? 'এআই CNN বিশ্লেষণ সফলভাবে সম্পন্ন হয়েছে! ফলাফল নিচে দেখুন।'
                : 'TensorFlow CNN diagnosis complete! Detailed results are displayed below.');

        return redirect()->route('ai.scanner')
            ->with('scanResult', $diagnosis)
            ->with('scanMeta', [
                'status' => $data['status'] ?? 'confident',
                'is_uncertain' => $isUncertain,
                'is_healthy' => (bool) ($data['is_healthy'] ?? false),
                'predicted_class' => $data['predicted_class'] ?? null,
                'raw_confidence' => $data['raw_confidence'] ?? $data['confidence'],
                'top_predictions' => $data['top_predictions'] ?? [],
            ])
            ->with($isUncertain ? 'warning' : 'success', $flashMsg);
    }
}
