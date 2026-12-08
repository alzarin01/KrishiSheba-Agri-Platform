@extends('layouts.app')

@section('title', __('Home') . ' - KrishiSheba')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-b from-brand-50/70 via-white to-slate-50 pt-12 pb-20 border-b border-brand-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left Headline & CTAs -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-100 text-brand-800 text-xs font-bold font-bangla border border-brand-200 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-brand-600 animate-pulse"></span>
                    {{ app()->getLocale() === 'bn' ? 'মধ্যস্বত্বভোগী নির্মূল ও সরাসরি কৃষি বাণিজ্য' : 'Zero Middlemen • 100% Direct Farmer Trade' }}
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 leading-tight font-bangla">
                    {{ app()->getLocale() === 'bn' ? 'কৃষকের হাসি, আমাদের প্রাপ্তি — সরাসরি কিনুন, লাভবান হোন' : 'Empowering Farmers, Delivering Freshness Directly to You' }}
                </h1>

                <p class="text-base sm:text-lg text-slate-600 max-w-2xl leading-relaxed font-bangla">
                    {{ app()->getLocale() === 'bn' 
                        ? 'আড়তদার ও বেপারীর শোষণ বন্ধ করে প্রান্তিক কৃষকের কাছ থেকে সরাসরি ফসল কিনুন। ফসলের রোগ নির্ণয়ে মাত্র ১০০ টাকায় পান অভিজ্ঞ কৃষিবিদদের ৭ দিনের সরাসরি পরামর্শ সেবা।' 
                        : 'Connect directly with certified farmers across Bangladesh. Eliminate middleman price inflation and consult verified agronomists with an affordable 7-day 100 BDT pass.' }}
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-wrap justify-center lg:justify-start gap-3.5 pt-2">
                    <a href="{{ route('marketplace.index') }}" class="px-6 py-3.5 rounded-2xl text-white font-bold text-sm gradient-green shadow-lg shadow-brand-600/30 hover:scale-105 transition transform flex items-center gap-2">
                        <i class="fa-solid fa-basket-shopping"></i>
                        <span>{{ __('Marketplace') }}</span>
                    </a>
                    
                    <a href="{{ route('ai.scanner') }}" class="px-6 py-3.5 rounded-2xl text-emerald-800 bg-white font-bold text-sm border-2 border-emerald-300 hover:bg-emerald-50 transition shadow-sm flex items-center gap-2">
                        <i class="fa-solid fa-wand-magic-sparkles text-emerald-600"></i>
                        <span>{{ __('AI Diagnosis') }}</span>
                    </a>

                    @auth
                        @if(auth()->user()->isFarmer())
                            <a href="{{ route('farmer.consultation.pass') }}" class="px-6 py-3.5 rounded-2xl text-slate-700 bg-white font-bold text-sm border border-slate-200 hover:border-brand-400 hover:bg-brand-50 transition flex items-center gap-2">
                                <i class="fa-solid fa-id-card text-brand-600"></i>
                                <span>{{ __('Unlock Pass') }}</span>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="px-6 py-3.5 rounded-2xl text-slate-700 bg-white font-bold text-sm border border-slate-200 hover:border-brand-400 hover:bg-brand-50 transition flex items-center gap-2">
                            <i class="fa-solid fa-user-plus text-brand-600"></i>
                            <span>{{ __('Register') }}</span>
                        </a>
                    @endauth
                </div>

                <!-- Live Metrics Summary -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-6 border-t border-slate-200">
                    <div class="bg-white p-3 rounded-2xl border border-slate-100 shadow-sm">
                        <p class="text-2xl font-black text-brand-700">{{ $stats['total_farmers'] }}</p>
                        <p class="text-xs text-slate-500 font-medium font-bangla">{{ __('Farmer') }}</p>
                    </div>
                    <div class="bg-white p-3 rounded-2xl border border-slate-100 shadow-sm">
                        <p class="text-2xl font-black text-brand-700">{{ $stats['total_crops'] }}</p>
                        <p class="text-xs text-slate-500 font-medium font-bangla">{{ __('Active Crops') }}</p>
                    </div>
                    <div class="bg-white p-3 rounded-2xl border border-slate-100 shadow-sm">
                        <p class="text-2xl font-black text-brand-700">{{ $stats['total_experts'] }}</p>
                        <p class="text-xs text-slate-500 font-medium font-bangla">{{ __('Agricultural Expert') }}</p>
                    </div>
                    <div class="bg-white p-3 rounded-2xl border border-slate-100 shadow-sm">
                        <p class="text-2xl font-black text-brand-700">{{ $stats['total_buyers'] }}</p>
                        <p class="text-xs text-slate-500 font-medium font-bangla">{{ __('Buyer') }}</p>
                    </div>
                </div>
            </div>

            <!-- Right Intermediary Price Comparison Visual (from Project Proposal Slide 02) -->
            <div class="lg:col-span-5">
                <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-xl shadow-slate-200/60 border border-brand-100 relative">
                    <div class="absolute -top-3 right-6 bg-brand-600 text-white text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow font-bangla">
                        {{ app()->getLocale() === 'bn' ? 'কৃষিসেবা সমাধান' : 'KrishiSheba Solution' }}
                    </div>

                    <h3 class="text-lg font-bold text-slate-900 mb-1 font-bangla">
                        {{ app()->getLocale() === 'bn' ? 'মধ্যস্বত্বভোগীর শোষণ বনাম কৃষিসেবা সমাধান' : 'Middleman Markup vs KrishiSheba Direct Trade' }}
                    </h3>
                    <p class="text-xs text-slate-500 mb-6 font-bangla">
                        {{ app()->getLocale() === 'bn' ? 'প্রচলিত বাজারে আড়তদার ৬০% লাভ নিয়ে যায়। কৃষিসেবা সরাসরি সংযোগ ঘটায়।' : 'Traditional middlemen exploit up to 60% profit. We bridge farm to fork directly.' }}
                    </p>

                    <!-- Comparison Step Bars -->
                    <div class="space-y-4">
                        <div class="p-3.5 rounded-2xl bg-red-50 border border-red-100 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-red-200 text-red-700 flex items-center justify-center font-bold text-sm">
                                    <i class="fa-solid fa-person-digging"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-red-500 font-semibold">{{ app()->getLocale() === 'bn' ? 'প্রচলিত আড়ত প্রথা' : 'Middleman Pipeline' }}</p>
                                    <p class="text-sm font-bold text-slate-800">{{ app()->getLocale() === 'bn' ? 'কৃষক পায় মাত্র ৳২০/কেজি' : 'Farmer receives only ৳20/kg' }}</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-red-600 bg-white px-2 py-1 rounded-lg border border-red-200">
                                ৳৭০ ভোক্তা মূল্য
                            </span>
                        </div>

                        <div class="p-4 rounded-2xl bg-gradient-to-r from-brand-50 to-emerald-50 border border-brand-200 flex items-center justify-between shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl gradient-green text-white flex items-center justify-center font-bold shadow-sm">
                                    <i class="fa-solid fa-handshake"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-brand-700 font-bold uppercase tracking-wider">KrishiSheba Direct</p>
                                    <p class="text-sm font-bold text-brand-950 font-bangla">{{ app()->getLocale() === 'bn' ? 'কৃষক পান ৳৩৫/কেজি (+৭৫%)' : 'Farmer gets ৳35/kg (+75%)' }}</p>
                                </div>
                            </div>
                            <span class="text-xs font-black text-brand-800 bg-white px-2.5 py-1.5 rounded-lg border border-brand-300 shadow-sm font-bangla">
                                ৳৪৫ ভোক্তা মূল্য (-৩৬%)
                            </span>
                        </div>
                    </div>

                    <!-- 4 Role Quick Jump -->
                    <div class="mt-6 pt-6 border-t border-slate-100">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">{{ app()->getLocale() === 'bn' ? '৪টি ব্যবহারকারী রোল' : '4 Dedicated Platform Roles' }}</p>
                        <div class="grid grid-cols-4 gap-2 text-center text-xs">
                            <div class="p-2 bg-slate-50 rounded-xl border border-slate-100">
                                <i class="fa-solid fa-wheat-awn text-amber-600 mb-1"></i>
                                <p class="font-bold text-slate-700 font-bangla">{{ __('Farmer') }}</p>
                            </div>
                            <div class="p-2 bg-slate-50 rounded-xl border border-slate-100">
                                <i class="fa-solid fa-basket-shopping text-emerald-600 mb-1"></i>
                                <p class="font-bold text-slate-700 font-bangla">{{ __('Buyer') }}</p>
                            </div>
                            <div class="p-2 bg-slate-50 rounded-xl border border-slate-100">
                                <i class="fa-solid fa-user-doctor text-blue-600 mb-1"></i>
                                <p class="font-bold text-slate-700 font-bangla">{{ __('Agricultural Expert') }}</p>
                            </div>
                            <div class="p-2 bg-slate-50 rounded-xl border border-slate-100">
                                <i class="fa-solid fa-shield-halved text-purple-600 mb-1"></i>
                                <p class="font-bold text-slate-700 font-bangla">{{ __('Admin') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Featured Crop Categories -->
<section class="py-12 bg-white border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-2xl font-black text-slate-900 font-bangla">{{ __('Category') }}</h2>
                <p class="text-sm text-slate-500 font-bangla">{{ app()->getLocale() === 'bn' ? 'পছন্দের কৃষি পণ্য নির্বাচন করুন' : 'Explore by harvest category' }}</p>
            </div>
            <a href="{{ route('marketplace.index') }}" class="text-sm font-bold text-brand-700 hover:text-brand-800 flex items-center gap-1 font-bangla">
                <span>{{ __('All Categories') }}</span> <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach($categories as $cat)
                <a href="{{ route('marketplace.index', ['category' => $cat->id]) }}" 
                   class="group p-5 rounded-2xl bg-slate-50 hover:bg-brand-50/70 border border-slate-100 hover:border-brand-200 transition text-center flex flex-col items-center">
                    <div class="w-14 h-14 rounded-2xl bg-white shadow-sm border border-slate-100 flex items-center justify-center text-brand-600 text-2xl group-hover:scale-110 transition mb-3">
                        <i class="fa-solid {{ $cat->icon ?? 'fa-leaf' }}"></i>
                    </div>
                    <h3 class="font-bold text-sm text-slate-900 group-hover:text-brand-800 font-bangla">
                        {{ app()->getLocale() === 'bn' ? $cat->name_bn : $cat->name_en }}
                    </h3>
                    <span class="text-[11px] text-slate-400 mt-1 font-medium">
                        {{ $cat->products_count }} {{ app()->getLocale() === 'bn' ? 'টি ফসল' : 'crops' }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Verified Crops Marketplace -->
<section class="py-14 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-8 gap-4">
            <div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-100 text-brand-800 text-xs font-bold mb-2 font-bangla">
                    <i class="fa-solid fa-circle-check text-brand-600"></i> {{ app()->getLocale() === 'bn' ? 'প্রশাসক কর্তৃক অনুমোদিত' : 'Admin Verified Listings' }}
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 font-bangla">{{ __('Active Crops') }}</h2>
                <p class="text-sm text-slate-500 font-bangla">{{ app()->getLocale() === 'bn' ? 'সরাসরি কৃষকের খামার থেকে সংগৃহীত তাজা ফলন' : 'Fresh harvest straight from verified farmers across Bangladesh' }}</p>
            </div>
            <a href="{{ route('marketplace.index') }}" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:border-brand-300 text-brand-700 font-bold text-sm shadow-sm transition font-bangla">
                {{ app()->getLocale() === 'bn' ? 'সকল ফসল দেখুন' : 'Browse All Marketplace' }} &rarr;
            </a>
        </div>

        <!-- Crops Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($featuredCrops as $crop)
                <div class="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl transition group flex flex-col justify-between">
                    <div>
                        <!-- Crop Image Box -->
                        <div class="relative h-48 bg-slate-100 overflow-hidden">
                            @if($crop->image_url)
                                <img src="{{ $crop->image_url }}" alt="{{ $crop->name_en }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full gradient-green flex items-center justify-center text-white/90">
                                    <i class="fa-solid fa-wheat-awn text-5xl"></i>
                                </div>
                            @endif
                            
                            <!-- Location Badge -->
                            <span class="absolute top-3 left-3 bg-black/60 backdrop-blur-md text-white text-[11px] font-semibold px-2.5 py-1 rounded-full flex items-center gap-1">
                                <i class="fa-solid fa-location-dot text-brand-400"></i> {{ $crop->district }}
                            </span>

                            <!-- Status Badge -->
                            <span class="absolute top-3 right-3 bg-brand-500 text-white text-[11px] font-bold px-2.5 py-1 rounded-full shadow-sm">
                                <i class="fa-solid fa-check-double mr-0.5"></i> {{ __('Approved') }}
                            </span>
                        </div>

                        <!-- Card Body -->
                        <div class="p-5">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-2 py-0.5 rounded font-bangla">
                                {{ $crop->category ? (app()->getLocale() === 'bn' ? $crop->category->name_bn : $crop->category->name_en) : __('General') }}
                            </span>
                            
                            <h3 class="text-base font-bold text-slate-900 mt-2 line-clamp-1 group-hover:text-brand-700 transition font-bangla">
                                <a href="{{ route('marketplace.show', $crop->id) }}">
                                    {{ app()->getLocale() === 'bn' ? $crop->name_bn : $crop->name_en }}
                                </a>
                            </h3>

                            <div class="flex items-center gap-1.5 mt-1 text-xs text-slate-500">
                                <i class="fa-solid fa-user-circle text-slate-400"></i>
                                <span class="font-medium truncate">{{ $crop->farmer->name }}</span>
                            </div>

                            <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">
                                {{ $crop->description }}
                            </p>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="p-5 pt-0 border-t border-slate-100 flex items-center justify-between mt-3">
                        <div>
                            <span class="text-xs text-slate-400 block">{{ __('Price') }}</span>
                            <span class="text-lg font-black text-brand-700">৳{{ number_format($crop->price, 0) }}</span>
                            <span class="text-xs text-slate-500">/ {{ $crop->unit }}</span>
                        </div>

                        <form method="POST" action="{{ route('cart.add') }}">
                            @csrf
                            <input type="hidden" name="item_type" value="crop">
                            <input type="hidden" name="product_id" value="{{ $crop->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="p-2.5 rounded-xl bg-brand-50 text-brand-700 hover:bg-brand-600 hover:text-white transition shadow-sm font-bold text-xs flex items-center gap-1.5">
                                <i class="fa-solid fa-cart-plus text-sm"></i>
                                <span>{{ __('Add to Cart') }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-3xl border border-slate-200">
                    <i class="fa-solid fa-seedling text-4xl text-slate-300 mb-3"></i>
                    <p class="text-slate-500 font-bangla">কোনো ফসল পাওয়া যায়নি।</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Innovative Features Highlight Row (Consultation + AI Scanner + Weather) -->
<section class="py-14 bg-white border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full border border-brand-200 font-bangla">
                {{ app()->getLocale() === 'bn' ? 'স্মার্ট কৃষি সেবা' : 'Smart Agritech Features' }}
            </span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-3 font-bangla">
                {{ app()->getLocale() === 'bn' ? 'আধুনিক প্রযুক্তিতে কৃষকের পাশে কৃষিসেবা' : 'Smart Digital Services for Farmers & Buyers' }}
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- 1. 7-Day Consultation Pass -->
            <div class="p-8 rounded-3xl bg-gradient-to-br from-brand-900 to-brand-950 text-white shadow-xl relative overflow-hidden flex flex-col justify-between">
                <div class="absolute -right-6 -bottom-6 text-brand-800/20 text-9xl">
                    <i class="fa-solid fa-user-doctor"></i>
                </div>
                <div class="relative z-10 space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-brand-700 flex items-center justify-center text-brand-100 text-xl font-bold shadow-md">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <span class="bg-amber-400 text-brand-950 text-[11px] font-black px-2.5 py-0.5 rounded-full uppercase">
                        ১০০ টাকা / ৭ দিন
                    </span>
                    <h3 class="text-xl font-bold font-bangla">
                        {{ __('Consultation Pass') }}
                    </h3>
                    <p class="text-xs text-brand-200 leading-relaxed font-bangla">
                        {{ app()->getLocale() === 'bn' 
                            ? 'বিকাশ বা নগদে মাত্র ১০০ টাকায় ৭ দিনের আনলিমিটেড পরামর্শ পাস আনলক করুন। সরাসরি বিশেষজ্ঞদের সাথে কিউঅ্যান্ডএ এবং লাইভ চ্যাট করুন।' 
                            : 'Unlock unlimited 7-day expert agronomy advice pass for 100 BDT via bKash/Nagad. Submit crop photos and get prescriptions.' }}
                    </p>
                </div>
                <div class="relative z-10 pt-6">
                    <a href="{{ route('farmer.consultation.pass') }}" class="w-full text-center block py-3 rounded-xl bg-white text-brand-950 font-bold text-xs hover:bg-brand-50 transition shadow-sm font-bangla">
                        {{ __('Unlock Pass') }} &rarr;
                    </a>
                </div>
            </div>

            <!-- 2. AI Leaf Scanner & Diagnosis -->
            <div class="p-8 rounded-3xl bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-200 shadow-sm flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-xl font-bold shadow-md shadow-emerald-500/20">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                    <span class="bg-emerald-200 text-emerald-900 text-[11px] font-bold px-2.5 py-0.5 rounded-full uppercase">
                        AI Leaf Scanner
                    </span>
                    <h3 class="text-xl font-bold text-slate-900 font-bangla">
                        {{ __('AI Crop Disease Diagnosis') }}
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed font-bangla">
                        {{ app()->getLocale() === 'bn' 
                            ? 'রোগাক্রান্ত ফসলের পাতার ছবি আপলোড করলেই কৃত্রিম বুদ্ধিমত্তা মুহূর্তেই রোগ শনাক্ত করবে (যেমন: আলুর লেট ব্লাইট, ধানের ব্লাস্ট) এবং জৈব ও রাসায়নিক সমাধান দেবে।' 
                            : 'Upload a leaf photo to diagnose crop diseases (Potato Late Blight, Rice Blast) with confidence percentage and curative recommendations.' }}
                    </p>
                </div>
                <div class="pt-6">
                    <a href="{{ route('ai.scanner') }}" class="w-full text-center block py-3 rounded-xl bg-emerald-700 text-white font-bold text-xs hover:bg-emerald-800 transition shadow-md shadow-emerald-600/20 font-bangla">
                        {{ __('Analyze Disease') }} &rarr;
                    </a>
                </div>
            </div>

            <!-- 3. Daily Wholesale & Retail Price Tracker -->
            <div class="p-8 rounded-3xl bg-slate-50 border border-slate-200 shadow-sm flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-xl font-bold shadow-md shadow-amber-500/20">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <span class="bg-amber-100 text-amber-900 text-[11px] font-bold px-2.5 py-0.5 rounded-full uppercase">
                        Real-Time Rates
                    </span>
                    <h3 class="text-xl font-bold text-slate-900 font-bangla">
                        {{ __('Daily Wholesale & Retail Tracker') }}
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed font-bangla">
                        {{ app()->getLocale() === 'bn' 
                            ? 'শ্যামবাজার, বগুড়া মহাস্থানগড় ও দিনাজপুরের প্রধান আড়তগুলোর চাল, আলু, পেঁয়াজ ও মরিচের প্রতিদিনের পাইকারি ও খুচরা বাজার দর যাচাই করুন।' 
                            : 'Track daily wholesale and retail market rates across major trade hubs in Dhaka, Bogura, and Dinajpur before buying or listing.' }}
                    </p>
                </div>
                <div class="pt-6">
                    <a href="{{ route('market.prices') }}" class="w-full text-center block py-3 rounded-xl bg-white border border-slate-300 text-slate-800 font-bold text-xs hover:bg-slate-100 transition shadow-sm font-bangla">
                        {{ __('Market Prices') }} &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Certified Supplies & Expert Knowledge Hub Preview -->
<section class="py-14 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            
            <!-- Certified Supplies -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 font-bangla">{{ __('Supplies') }}</h3>
                        <p class="text-xs text-slate-500 font-bangla">{{ app()->getLocale() === 'bn' ? 'প্রশাসক কর্তৃক প্রত্যায়িত খাঁটি বীজ, সার ও কৃষি সরঞ্জাম' : 'Admin certified authentic seeds and tools' }}</p>
                    </div>
                    <a href="{{ route('supplies.index') }}" class="text-xs font-bold text-brand-700 hover:text-brand-800">
                        {{ __('View Details') }} &rarr;
                    </a>
                </div>

                <div class="space-y-3">
                    @foreach($featuredSupplies as $sup)
                        <div class="p-3.5 rounded-2xl bg-slate-50 hover:bg-brand-50/50 border border-slate-100 flex items-center justify-between transition">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl gradient-green text-white flex items-center justify-center font-bold text-sm">
                                    <i class="fa-solid fa-seedling"></i>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-900 font-bangla">
                                        {{ app()->getLocale() === 'bn' ? $sup->name_bn : $sup->name_en }}
                                    </h4>
                                    <span class="text-[10px] text-slate-400 capitalize">{{ $sup->category }} • {{ $sup->stock }} {{ $sup->unit }} {{ __('Stock') }}</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-sm font-black text-brand-700">৳{{ number_format($sup->price, 0) }}</span>
                                <span class="text-[10px] text-slate-400 block">/{{ $sup->unit }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Expert Articles -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 font-bangla">{{ __('Knowledge Hub') }}</h3>
                        <p class="text-xs text-slate-500 font-bangla">{{ app()->getLocale() === 'bn' ? 'কৃষি বিশেষজ্ঞদের গবেষণামূলক নির্দেশিকা ও পরামর্শ' : 'Scientific guidelines published by agronomists' }}</p>
                    </div>
                    <a href="{{ route('articles.index') }}" class="text-xs font-bold text-brand-700 hover:text-brand-800">
                        {{ __('View Details') }} &rarr;
                    </a>
                </div>

                <div class="space-y-4">
                    @foreach($latestArticles as $art)
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 hover:border-brand-200 transition">
                            <span class="text-[10px] font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded uppercase">
                                {{ $art->category }}
                            </span>
                            <h4 class="text-sm font-bold text-slate-900 mt-1 font-bangla hover:text-brand-700 transition">
                                <a href="{{ route('articles.show', $art->id) }}">
                                    {{ app()->getLocale() === 'bn' ? $art->title_bn : $art->title_en }}
                                </a>
                            </h4>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                                {{ $art->summary }}
                            </p>
                            <div class="flex items-center justify-between mt-3 text-[11px] text-slate-400 pt-2 border-t border-slate-200/60">
                                <span><i class="fa-solid fa-user-doctor mr-1"></i> {{ $art->author->name }}</span>
                                <a href="{{ route('articles.show', $art->id) }}" class="text-brand-700 font-bold hover:underline">
                                    {{ __('Read More') }} &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
