<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Article;
use App\Models\MarketPrice;
use App\Models\Supply;
use App\Models\User;
use App\Models\AiDiagnosis;
use App\Services\LeafDoctor;
use App\Services\WeatherService;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCrops = Product::where('status', 'approved')
            ->with(['farmer', 'category'])
            ->latest()
            ->take(12)
            ->get();

        $categories = Category::withCount(['products' => function($q) {
            $q->where('status', 'approved');
        }])->get();

        $latestArticles = Article::where('is_published', true)
            ->with('author')
            ->latest()
            ->take(3)
            ->get();

        $marketPrices = MarketPrice::latestPerMarket()
            ->latest('price_date')
            ->take(8)
            ->get();

        $featuredSupplies = Supply::where('is_active', true)
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'total_farmers' => User::where('role', 'farmer')->count(),
            'total_buyers' => User::where('role', 'buyer')->count(),
            'total_crops' => Product::where('status', 'approved')->count(),
            'total_experts' => User::where('role', 'expert')->count(),
            'selling_farmers' => Product::where('status', 'approved')->distinct()->count('farmer_id'),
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

    public function weather(Request $request, WeatherService $service)
    {
        $districts = config('districts');
        $selectedDistrict = WeatherService::resolveDistrict($request->get('district', auth()->user()?->district));
        $weather = $service->forecast($selectedDistrict);

        return view('weather', compact('districts', 'selectedDistrict', 'weather'));
    }

    public function storeWeather(Request $request, WeatherService $service)
    {
        $daily = ['weather_code', 'temperature_2m_max', 'temperature_2m_min', 'precipitation_probability_max', 'precipitation_sum', 'wind_speed_10m_max'];
        $rules = [
            'district' => ['required', \Illuminate\Validation\Rule::in(array_keys(config('districts')))],
            'forecast.daily.time' => 'required|array|size:7',
            'forecast.daily.time.*' => 'required|date_format:Y-m-d',
        ];
        foreach (['temperature_2m', 'relative_humidity_2m', 'weather_code', 'wind_speed_10m'] as $field) {
            $rules["forecast.current.{$field}"] = 'required|numeric|between:-100,500';
        }
        foreach ($daily as $field) {
            $rules["forecast.daily.{$field}"] = 'required|array|size:7';
            $rules["forecast.daily.{$field}.*"] = 'nullable|numeric|between:-100,2000';
        }
        $data = $request->validate($rules);
        $service->keepForVisitor($data['district'], $data['forecast']);

        return response()->noContent();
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
                $q->whereLike('crop_name_en', "%{$search}%")
                  ->orWhereLike('crop_name_bn', "%{$search}%")
                  ->orWhereLike('market_name_en', "%{$search}%")
                  ->orWhereLike('market_name_bn', "%{$search}%");
            });
        }

        $marketPrices = $query->latestPerMarket()->orderBy('crop_name_en')->paginate(15)->withQueryString();
        $districts = MarketPrice::select('district')->distinct()->pluck('district');

        $latestDate = MarketPrice::max('price_date');

        // Average of the newest prices, one row per crop and district.
        $averages = MarketPrice::latestPerMarket()
            ->selectRaw('crop_name_en, min(crop_name_bn) as crop_name_bn, district, unit, avg(wholesale_price) as wholesale, avg(retail_price) as retail, count(*) as markets')
            ->when($request->filled('district'), fn ($q) => $q->where('district', $request->district))
            ->groupBy('crop_name_en', 'district', 'unit')
            ->orderBy('district')
            ->get();

        // 30-day trend of one crop, averaged over the selected markets.
        $crops = MarketPrice::select('crop_name_en')->selectRaw('min(crop_name_bn) as crop_name_bn')
            ->when($request->filled('district'), fn ($q) => $q->where('district', $request->district))
            ->groupBy('crop_name_en')->orderBy('crop_name_en')->get();
        $chartCrop = $crops->firstWhere('crop_name_en', $request->get('crop')) ?? $crops->first();
        $history = !$chartCrop ? collect() : MarketPrice::where('crop_name_en', $chartCrop->crop_name_en)
            ->when($request->filled('district'), fn ($q) => $q->where('district', $request->district))
            ->where('price_date', '>=', now()->subDays(30)->startOfDay())
            ->orderBy('price_date')
            ->get()
            ->groupBy(fn ($p) => $p->price_date->format('Y-m-d'))
            ->map(fn ($rows, $date) => [
                'date' => $date,
                'wholesale' => round((float) $rows->avg('wholesale_price'), 2),
                'retail' => round((float) $rows->avg('retail_price'), 2),
                'unit' => $rows->first()->unit,
            ])
            ->values();

        return view('market-prices', compact('marketPrices', 'districts', 'latestDate', 'averages', 'crops', 'chartCrop', 'history'));
    }

    public function aiScanner()
    {
        $recentScans = auth()->check() 
            ? AiDiagnosis::where('user_id', auth()->id())->latest()->take(5)->get()
            : collect([]);

        return view('ai-scanner', compact('recentScans'));
    }

    public function processAiScan(Request $request, LeafDoctor $doctor)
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
        $locale = app()->getLocale() === 'bn' ? 'bn' : 'en';
        $file = $request->file('leaf_image');
        $path = $file->getRealPath();

        $online = $doctor->online($path, $cropHint, $locale);
        if (($online['status'] ?? null) === 'not_plant') {
            return back()->withInput()->with('error', __('ছবিতে গাছের কোনো পাতা, ফল বা ডাল পাওয়া যায়নি। আক্রান্ত অংশের কাছ থেকে তোলা ছবি দিন।'));
        }

        // The CNN knows 13 crops. For any other plant it would only guess, so it is not asked.
        $crop = isset(LeafDoctor::CROPS[$cropHint]) ? $cropHint : LeafDoctor::cropKey($online['crop_en'] ?? '');
        $cnn = $online && !$crop ? null : $doctor->cnn($path, $file->getClientOriginalName() ?: 'leaf.jpg', $crop);
        if (!$online && !$cnn) {
            return back()->withInput()->with('error', __('রোগ নির্ণয় এখন করা যাচ্ছে না। একটু পরে আবার চেষ্টা করুন অথবা কৃষি বিশেষজ্ঞকে জিজ্ঞেস করুন।'));
        }

        $imagePath = $file->store('ai_scans', 'public');

        // The online model answers when it can; the CNN is shown beside it, or answers alone.
        $diagnosis = AiDiagnosis::create(['user_id' => auth()->id(), 'image_path' => $imagePath] + ($online ? [
            'engine' => 'online',
            'certainty' => $online['certainty'],
            'crop_type' => $locale === 'bn' ? $online['crop_bn'] : $online['crop_en'],
            'disease_name_en' => $online['disease_en'],
            'disease_name_bn' => $online['disease_bn'],
            'confidence' => 0,
            'symptoms' => $online['symptoms'],
            'treatment_organic' => $online['organic'],
            'treatment_chemical' => $online['chemical'],
        ] : [
            'engine' => 'cnn',
            'crop_type' => $cnn[$locale === 'bn' ? 'detected_crop_bn' : 'detected_crop'],
            'disease_name_en' => $cnn['disease_name_en'],
            'disease_name_bn' => $cnn['disease_name_bn'] ?? $cnn['disease_name_en'],
            'confidence' => (int) round((float) $cnn['confidence']),
            'symptoms' => $cnn[$locale === 'bn' ? 'symptoms_bn' : 'symptoms'],
            'treatment_organic' => $cnn[$locale === 'bn' ? 'treatment_organic_bn' : 'treatment_organic'],
            'treatment_chemical' => $cnn[$locale === 'bn' ? 'treatment_chemical_bn' : 'treatment_chemical'],
        ]));

        $isUncertain = $online
            ? $online['status'] === 'uncertain' || $online['certainty'] === 'low'
            : $cnn['is_uncertain'] || $cropHint === 'other';

        return redirect()->route('ai.scanner')
            ->with('scanResult', $diagnosis)
            ->with('scanMeta', [
                'is_uncertain' => $isUncertain,
                'online_busy' => !$online && LeafDoctor::onlineEnabled(),
                'is_healthy' => $online ? $online['status'] === 'healthy' : (bool) ($cnn['is_healthy'] ?? false),
                'cause' => $online['cause'] ?? $cnn['cause'] ?? null,
                'alternatives' => $online['alternatives'] ?? [],
                'cnn' => $cnn ? array_intersect_key($cnn, array_flip(['disease_name_en', 'disease_name_bn', 'confidence', 'is_uncertain', 'crop_was_given', 'top_predictions'])) : null,
            ])
            ->with($isUncertain ? 'warning' : 'success', $isUncertain
                ? __('ছবিটি দেখা হয়েছে, তবে ফলাফল নিশ্চিত নয়। নিচের পরামর্শ দেখুন।')
                : __('ছবিটি দেখা হয়েছে। ফলাফল নিচে দেখুন।'));
    }
}
