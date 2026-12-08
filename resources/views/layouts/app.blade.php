<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('KrishiSheba')) - {{ __('site_tagline') }}</title>

    <!-- Google Fonts: Hind Siliguri for Bengali & Plus Jakarta Sans for Latin/Numerals -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                            950: '#052e16',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', '"Hind Siliguri"', 'sans-serif'],
                        bangla: ['"Hind Siliguri"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    @vite(['resources/js/app.js'])

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Hind Siliguri', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        [x-cloak] { display: none !important; }
        .gradient-green {
            background: linear-gradient(135deg, #15803d 0%, #16a34a 60%, #22c55e 100%);
        }
    </style>
    @stack('styles')
</head>
<body class="flex flex-col min-h-screen bg-slate-50 antialiased">

    <!-- Top Announcement & Helpline Bar -->
    <div class="bg-brand-900 text-white text-xs py-2 px-4 border-b border-brand-800">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-4">
                <span><i class="fa-solid fa-phone-volume text-brand-300 mr-1.5"></i> {{ app()->getLocale() === 'bn' ? 'জরুরি কৃষি হটলাইন: ১৬১২৩' : 'Krishi Helpline: 16123' }}</span>
                <span class="hidden md:inline text-brand-300">|</span>
                <span class="hidden md:inline italic font-bangla text-brand-100">"{{ __('slogan') }}"</span>
            </div>
            <div class="flex items-center gap-4">
                <!-- Language Switcher Toggle -->
                <div class="flex items-center bg-brand-950/60 rounded-full p-0.5 border border-brand-700">
                    <a href="{{ route('lang.switch', 'bn') }}" 
                       class="px-2.5 py-0.5 rounded-full text-xs font-semibold transition {{ app()->getLocale() === 'bn' ? 'bg-brand-500 text-white shadow-sm' : 'text-brand-200 hover:text-white' }}">
                        বাংলা
                    </a>
                    <a href="{{ route('lang.switch', 'en') }}" 
                       class="px-2.5 py-0.5 rounded-full text-xs font-semibold transition {{ app()->getLocale() === 'en' ? 'bg-brand-500 text-white shadow-sm' : 'text-brand-200 hover:text-white' }}">
                        English
                    </a>
                </div>

                @auth
                    <span class="text-xs text-brand-200">
                        {{ auth()->user()->name }} 
                        <span class="bg-brand-700 text-white text-[10px] px-2 py-0.5 rounded-full uppercase font-bold tracking-wider ml-1">
                            {{ auth()->user()->role }}
                        </span>
                    </span>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-12 h-12 rounded-xl gradient-green flex items-center justify-center text-white shadow-md shadow-brand-500/20 group-hover:scale-105 transition transform">
                        <i class="fa-solid fa-seedling text-2xl"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-2xl font-black text-brand-900 tracking-tight">Krishi<span class="text-brand-600">Sheba</span></span>
                            <span class="bg-brand-100 text-brand-800 text-[11px] font-bold px-2 py-0.5 rounded font-bangla">কৃষিসেবা</span>
                        </div>
                        <p class="text-[11px] text-slate-500 font-bangla hidden sm:block">{{ __('site_tagline') }}</p>
                    </div>
                </a>

                <!-- Desktop Nav Links -->
                <nav class="hidden lg:flex items-center gap-1">
                    <a href="{{ route('home') }}" 
                       class="px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('home') ? 'text-brand-700 bg-brand-50' : 'text-slate-600 hover:text-brand-700 hover:bg-slate-50' }}">
                        <i class="fa-solid fa-house mr-1 text-xs"></i> {{ __('Home') }}
                    </a>
                    <a href="{{ route('marketplace.index') }}" 
                       class="px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('marketplace.*') ? 'text-brand-700 bg-brand-50' : 'text-slate-600 hover:text-brand-700 hover:bg-slate-50' }}">
                        <i class="fa-solid fa-store mr-1 text-xs"></i> {{ __('Marketplace') }}
                    </a>
                    <a href="{{ route('supplies.index') }}" 
                       class="px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('supplies.*') ? 'text-brand-700 bg-brand-50' : 'text-slate-600 hover:text-brand-700 hover:bg-slate-50' }}">
                        <i class="fa-solid fa-tractor mr-1 text-xs"></i> {{ __('Supplies') }}
                    </a>
                    <a href="{{ route('articles.index') }}" 
                       class="px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('articles.*') ? 'text-brand-700 bg-brand-50' : 'text-slate-600 hover:text-brand-700 hover:bg-slate-50' }}">
                        <i class="fa-solid fa-book-open mr-1 text-xs"></i> {{ __('Knowledge Hub') }}
                    </a>
                    <a href="{{ route('weather') }}" 
                       class="px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('weather') ? 'text-brand-700 bg-brand-50' : 'text-slate-600 hover:text-brand-700 hover:bg-slate-50' }}">
                        <i class="fa-solid fa-cloud-sun-rain mr-1 text-xs"></i> {{ __('Weather') }}
                    </a>
                    <a href="{{ route('market.prices') }}" 
                       class="px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('market.prices') ? 'text-brand-700 bg-brand-50' : 'text-slate-600 hover:text-brand-700 hover:bg-slate-50' }}">
                        <i class="fa-solid fa-chart-line mr-1 text-xs"></i> {{ __('Market Prices') }}
                    </a>
                    <a href="{{ route('ai.scanner') }}" 
                       class="px-3 py-2 rounded-lg text-sm font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 transition shadow-sm">
                        <i class="fa-solid fa-wand-magic-sparkles mr-1 text-xs"></i> {{ __('AI Diagnosis') }}
                    </a>
                </nav>

                <!-- Right Actions: Cart & Auth -->
                <div class="hidden sm:flex items-center gap-3">
                    <!-- Cart Button -->
                    @php
                        $cartCount = 0;
                        if(auth()->check()) {
                            $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->count();
                        } else {
                            $cartCount = \App\Models\CartItem::where('session_id', session()->getId())->count();
                        }
                    @endphp
                    <a href="{{ route('cart.index') }}" class="relative p-2.5 rounded-xl border border-slate-200 text-slate-700 hover:text-brand-700 hover:border-brand-300 hover:bg-brand-50 transition">
                        <i class="fa-solid fa-cart-shopping text-lg"></i>
                        @if($cartCount > 0)
                            <span class="absolute -top-1.5 -right-1.5 bg-brand-600 text-white text-[11px] font-bold w-5 h-5 rounded-full flex items-center justify-center shadow-sm">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    @guest
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-sm font-bold text-brand-700 border border-brand-300 hover:bg-brand-50 transition">
                            <i class="fa-solid fa-right-to-bracket mr-1.5"></i> {{ __('Login') }}
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl text-sm font-bold text-white gradient-green hover:shadow-lg hover:shadow-brand-600/30 transition">
                            <i class="fa-solid fa-user-plus mr-1.5"></i> {{ __('Register') }}
                        </a>
                    @else
                        <!-- Authenticated User Menu -->
                        <div class="relative" x-data="{ userMenuOpen: false }">
                            <button @click="userMenuOpen = !userMenuOpen" class="flex items-center gap-2 p-1.5 rounded-xl border border-slate-200 hover:border-brand-300 bg-white hover:bg-brand-50/50 transition">
                                <div class="w-8 h-8 rounded-lg bg-brand-100 text-brand-800 flex items-center justify-center font-bold text-sm">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <span class="text-sm font-semibold text-slate-800 max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                                <i class="fa-solid fa-chevron-down text-xs text-slate-400"></i>
                            </button>

                            <div x-show="userMenuOpen" @click.away="userMenuOpen = false" x-cloak
                                 class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                                
                                <div class="px-4 py-2.5 border-b border-slate-100">
                                    <p class="text-xs text-slate-400">{{ __('Role') }}: <span class="font-bold text-brand-700 uppercase">{{ auth()->user()->role }}</span></p>
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ auth()->user()->email }}</p>
                                </div>

                                <!-- Role Dashboard Link -->
                                @if(auth()->user()->isFarmer())
                                    <a href="{{ route('farmer.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-gauge text-brand-600 w-4"></i> {{ __('Farmer Dashboard') }}
                                    </a>
                                    <a href="{{ route('farmer.crops') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-wheat-awn text-brand-600 w-4"></i> {{ __('My Crop Inventory') }}
                                    </a>
                                    <a href="{{ route('farmer.consultation.pass') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-id-card text-brand-600 w-4"></i> {{ __('Consultation Pass') }}
                                    </a>
                                    <a href="{{ route('farmer.advice') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-comments text-brand-600 w-4"></i> {{ __('Ask an Expert') }}
                                    </a>
                                    <a href="{{ route('farmer.chat') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-comment-dots text-brand-600 w-4"></i> {{ __('Direct Chat') }}
                                    </a>
                                @elseif(auth()->user()->isBuyer())
                                    <a href="{{ route('buyer.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-gauge text-brand-600 w-4"></i> {{ __('Buyer Dashboard') }}
                                    </a>
                                    <a href="{{ route('buyer.orders') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-box text-brand-600 w-4"></i> {{ __('My Orders') }}
                                    </a>
                                @elseif(auth()->user()->isExpert())
                                    @php
                                        $expertUnread = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count();
                                    @endphp
                                    <a href="{{ route('expert.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-gauge text-brand-600 w-4"></i> {{ __('Expert Dashboard') }}
                                    </a>
                                    <a href="{{ route('expert.chat') }}" class="flex items-center justify-between px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <span class="flex items-center gap-2"><i class="fa-solid fa-comments text-blue-600 w-4"></i> {{ __('Direct Chat') }}</span>
                                        @if($expertUnread > 0)
                                            <span class="px-1.5 py-0.5 rounded-full bg-blue-600 text-white text-[10px] font-bold">{{ $expertUnread }}</span>
                                        @endif
                                    </a>
                                    <a href="{{ route('expert.queries') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-clipboard-question text-brand-600 w-4"></i> {{ __('Farmer Inquiries') }}
                                    </a>
                                    <a href="{{ route('expert.articles') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-newspaper text-brand-600 w-4"></i> {{ __('My Articles') }}
                                    </a>
                                @elseif(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-shield-halved text-brand-600 w-4"></i> {{ __('Admin Panel') }}
                                    </a>
                                    <a href="{{ route('admin.crops.moderation') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-list-check text-brand-600 w-4"></i> {{ __('Crop Moderation') }}
                                    </a>
                                    <a href="{{ route('admin.supplies') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-boxes-stacked text-brand-600 w-4"></i> {{ __('Supplies Management') }}
                                    </a>
                                @endif

                                <a href="{{ route('profile') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700 border-t border-slate-100">
                                    <i class="fa-solid fa-user-gear text-slate-400 w-4"></i> {{ __('Profile') }}
                                </a>

                                <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        <i class="fa-solid fa-power-off text-red-500 w-4"></i> {{ __('Logout') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="lg:hidden flex items-center gap-2">
                    <a href="{{ route('cart.index') }}" class="relative p-2 rounded-lg text-slate-700">
                        <i class="fa-solid fa-cart-shopping"></i>
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-brand-600 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-lg text-slate-600 hover:text-brand-700 hover:bg-slate-100">
                        <i :class="mobileMenuOpen ? 'fa-solid fa-xmark text-xl' : 'fa-solid fa-bars text-xl'"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileMenuOpen" x-cloak class="lg:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-6 space-y-2">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-base font-semibold text-slate-700 hover:bg-brand-50 hover:text-brand-700">{{ __('Home') }}</a>
            <a href="{{ route('marketplace.index') }}" class="block px-3 py-2 rounded-lg text-base font-semibold text-slate-700 hover:bg-brand-50 hover:text-brand-700">{{ __('Marketplace') }}</a>
            <a href="{{ route('supplies.index') }}" class="block px-3 py-2 rounded-lg text-base font-semibold text-slate-700 hover:bg-brand-50 hover:text-brand-700">{{ __('Supplies') }}</a>
            <a href="{{ route('articles.index') }}" class="block px-3 py-2 rounded-lg text-base font-semibold text-slate-700 hover:bg-brand-50 hover:text-brand-700">{{ __('Knowledge Hub') }}</a>
            <a href="{{ route('weather') }}" class="block px-3 py-2 rounded-lg text-base font-semibold text-slate-700 hover:bg-brand-50 hover:text-brand-700">{{ __('Weather') }}</a>
            <a href="{{ route('market.prices') }}" class="block px-3 py-2 rounded-lg text-base font-semibold text-slate-700 hover:bg-brand-50 hover:text-brand-700">{{ __('Market Prices') }}</a>
            <a href="{{ route('ai.scanner') }}" class="block px-3 py-2 rounded-lg text-base font-semibold text-emerald-700 bg-emerald-50">{{ __('AI Diagnosis') }}</a>

            @guest
                <div class="pt-4 border-t border-slate-100 flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-xl text-sm font-bold text-brand-700 border border-brand-300">{{ __('Login') }}</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 rounded-xl text-sm font-bold text-white gradient-green">{{ __('Register') }}</a>
                </div>
            @else
                <div class="pt-4 border-t border-slate-100 space-y-2">
                    <p class="text-xs text-slate-400 font-bold uppercase">{{ auth()->user()->role }} DASHBOARD</p>
                    @if(auth()->user()->isFarmer())
                        <a href="{{ route('farmer.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-brand-800 bg-brand-50">{{ __('Farmer Dashboard') }}</a>
                        <a href="{{ route('farmer.chat') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-brand-50">{{ __('Direct Chat') }}</a>
                    @elseif(auth()->user()->isBuyer())
                        <a href="{{ route('buyer.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-brand-800 bg-brand-50">{{ __('Buyer Dashboard') }}</a>
                    @elseif(auth()->user()->isExpert())
                        <a href="{{ route('expert.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-brand-800 bg-brand-50">{{ __('Expert Dashboard') }}</a>
                        <a href="{{ route('expert.chat') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-blue-700 bg-blue-50">{{ __('Direct Chat') }}</a>
                    @elseif(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-brand-800 bg-brand-50">{{ __('Admin Panel') }}</a>
                    @endif
                    <a href="{{ route('profile') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700">{{ __('Profile') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm font-semibold text-red-600">{{ __('Logout') }}</button>
                    </form>
                </div>
            @endguest
        </div>
    </header>

    <!-- Global Alert / Flash Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-sm mb-4">
                <i class="fa-solid fa-circle-check text-emerald-600 text-xl mt-0.5"></i>
                <div class="flex-1">
                    <p class="font-bold text-sm">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 flex items-start gap-3 shadow-sm mb-4">
                <i class="fa-solid fa-circle-exclamation text-red-600 text-xl mt-0.5"></i>
                <div class="flex-1">
                    <p class="font-bold text-sm">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        @if(session('warning'))
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 flex items-start gap-3 shadow-sm mb-4">
                <i class="fa-solid fa-triangle-exclamation text-amber-600 text-xl mt-0.5"></i>
                <div class="flex-1">
                    <p class="font-bold text-sm">{{ session('warning') }}</p>
                </div>
            </div>
        @endif

        @if(session('info'))
            <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-800 flex items-start gap-3 shadow-sm mb-4">
                <i class="fa-solid fa-circle-info text-blue-600 text-xl mt-0.5"></i>
                <div class="flex-1">
                    <p class="font-bold text-sm">{{ session('info') }}</p>
                </div>
            </div>
        @endif
    </div>

    <!-- Main Dynamic Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Modern Agricultural Footer -->
    <footer class="bg-brand-950 text-slate-300 mt-20 border-t border-brand-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10">
                <!-- Col 1: About & Slogan -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl gradient-green flex items-center justify-center text-white shadow-md">
                            <i class="fa-solid fa-seedling text-xl"></i>
                        </div>
                        <span class="text-2xl font-black text-white tracking-tight">Krishi<span class="text-brand-400">Sheba</span></span>
                    </div>
                    <p class="text-sm text-slate-300 leading-relaxed font-bangla">
                        {{ __('site_tagline') }} — মধ্যস্বত্বভোগী নির্মূল করে প্রান্তিক কৃষকের ন্যায্যমূল্য নিশ্চিতকরণ এবং দেশের শীর্ষ কৃষিবিদদের পরামর্শ সেবা ঘরে পৌঁছে দেওয়ার বিশ্বস্ত ডিজিটাল প্ল্যাটফর্ম।
                    </p>
                    <div class="p-3 bg-brand-900/60 rounded-xl border border-brand-800/80">
                        <p class="text-xs text-brand-200 font-bangla italic">"{{ __('slogan') }}"</p>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">{{ __('Quick Links') }}</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('marketplace.index') }}" class="hover:text-brand-400 transition">{{ __('Marketplace') }}</a></li>
                        <li><a href="{{ route('supplies.index') }}" class="hover:text-brand-400 transition">{{ __('Supplies') }}</a></li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-brand-400 transition">{{ __('Knowledge Hub') }}</a></li>
                        <li><a href="{{ route('weather') }}" class="hover:text-brand-400 transition">{{ __('Weather Alerts') }}</a></li>
                        <li><a href="{{ route('market.prices') }}" class="hover:text-brand-400 transition">{{ __('Market Prices') }}</a></li>
                    </ul>
                </div>

                <!-- Col 3: Smart Innovations -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">{{ __('Smart Agritech') }}</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('ai.scanner') }}" class="hover:text-brand-400 transition flex items-center gap-1.5"><i class="fa-solid fa-wand-magic-sparkles text-xs text-brand-400"></i> {{ __('AI Diagnosis') }}</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-brand-400 transition">{{ __('7-Day Consultation Pass') }}</a></li>
                        <li><a href="{{ route('weather') }}" class="hover:text-brand-400 transition">{{ __('District Agro Weather') }}</a></li>
                        <li><a href="{{ route('market.prices') }}" class="hover:text-brand-400 transition">{{ __('Wholesale Rate Tracker') }}</a></li>
                    </ul>
                </div>

                <!-- Col 4: Support & Contact -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4 font-bangla">
                        {{ app()->getLocale() === 'bn' ? 'সহায়তা ও যোগাযোগ' : 'Support & Contact' }}
                    </h4>
                    <div class="text-xs text-slate-400 space-y-2 font-bangla">
                        <p class="font-bold text-brand-300">KrishiSheba Agro Network</p>
                        <p><i class="fa-solid fa-phone text-brand-400 mr-1.5"></i> {{ app()->getLocale() === 'bn' ? 'হেল্পলাইন: ১৬১২৩ (২৪/৭ সেবা)' : 'Helpline: 16123 (24/7 Support)' }}</p>
                        <p><i class="fa-solid fa-envelope text-brand-400 mr-1.5"></i> support@krishisheba.com</p>
                        <p><i class="fa-solid fa-location-dot text-brand-400 mr-1.5"></i> {{ app()->getLocale() === 'bn' ? 'ঢাকা, বাংলাদেশ' : 'Dhaka, Bangladesh' }}</p>
                        <p class="pt-1 text-slate-500">{{ app()->getLocale() === 'bn' ? 'কৃষক, ক্রেতা ও কৃষিবিদের বিশ্বস্ত মাধ্যম' : 'Trusted Direct Agri-Marketplace & Advisory' }}</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-brand-900/80 mt-12 pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-4">
                <p>&copy; {{ date('Y') }} KrishiSheba (কৃষিসেবা). All rights reserved.</p>
                <div class="flex items-center gap-6">
                    <span class="text-brand-400"><i class="fa-solid fa-leaf mr-1"></i> 100% Direct Farmer Trade</span>
                    <span><i class="fa-solid fa-shield-halved mr-1"></i> Role-Based Secured</span>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
