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
                            50: '#f2f9ec', 100: '#e0f1d4', 200: '#c2e3ad', 300: '#98cf7c', 400: '#6cb84f', 500: '#479f33',
                            600: '#328326', 700: '#286820', 800: '#22531d', 900: '#1b441a', 950: '#0b260c',
                        },
                        // Everything else on the site comes from the same landscape
                        amber: {
                            50: '#fff9e5', 100: '#ffefbf', 200: '#fbdc82', 300: '#f9cf54', 400: '#f7c325', 500: '#dba10a',
                            600: '#946500', 700: '#7d5400', 800: '#654400', 900: '#4f3500', 950: '#2a1c02',
                        },
                        blue: {
                            50: '#eef7f8', 100: '#d5eaee', 200: '#aed6de', 300: '#7dbccb', 400: '#4a9cb2', 500: '#2b8199',
                            600: '#1f6a82', 700: '#1b576b', 800: '#1a4858', 900: '#163c4a', 950: '#0c2630',
                        },
                        emerald: {
                            50: '#f2f9ec', 100: '#dcf0ce', 200: '#c2e3ad', 300: '#a5e07f', 400: '#7fc95a', 500: '#479f33',
                            600: '#328326', 700: '#286820', 800: '#22531d', 900: '#1b441a', 950: '#0b260c',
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

    <link rel="stylesheet" href="{{ asset('css/krishi.css') }}?v={{ filemtime(public_path('css/krishi.css')) }}">
    <script src="{{ asset('js/krishi.js') }}?v={{ filemtime(public_path('js/krishi.js')) }}"></script>

    @stack('styles')
</head>
<body class="flex flex-col min-h-screen antialiased @yield('body_class')">
    <div class="field-bg" aria-hidden="true" style="--field: url('{{ \App\Support\StockPhoto::scene('field') }}')"></div>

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
                            {{ __(ucfirst(auth()->user()->role)) }}
                        </span>
                    </span>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="site-header sticky top-0 z-50" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <x-brand-mark class="w-12 h-12 group-hover:rotate-6 transition-transform duration-500" />
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-2xl font-black text-white tracking-tight">KrishiSheba</span>
                            @if(app()->getLocale() === 'bn')<span class="hidden sm:inline text-[#ffe08a] text-sm font-bold font-bangla">{{ __('কৃষিসেবা') }}</span>@endif
                        </div>
                        <p class="text-[11px] text-brand-100 font-bangla hidden sm:block xl:hidden 2xl:block">{{ __('site_tagline') }}</p>
                    </div>
                </a>

                <!-- Desktop Nav Links -->
                <nav class="hidden xl:flex items-center gap-0.5 whitespace-nowrap">
                    @foreach([
                        ['home', 'home', 'fa-house', 'Home'],
                        ['marketplace.index', 'marketplace.*', 'fa-store', 'Marketplace'],
                        ['supplies.index', 'supplies.*', 'fa-tractor', 'Supplies'],
                        ['articles.index', 'articles.*', 'fa-book-open', 'Knowledge Hub'],
                        ['weather', 'weather', 'fa-cloud-sun-rain', 'Weather'],
                        ['market.prices', 'market.prices', 'fa-chart-line', 'Market Prices'],
                        ['ai.scanner', 'ai.scanner', 'fa-leaf', 'AI Diagnosis'],
                    ] as [$to, $match, $icon, $text])
                        <a href="{{ route($to) }}" @if(request()->routeIs($match)) aria-current="page" @endif
                           @class(['nav-link', 'is-active' => request()->routeIs($match), 'is-scan' => $to === 'ai.scanner'])>
                            <i class="fa-solid {{ $icon }} mr-1 text-xs hidden 2xl:inline-block"></i> {{ __($text) }}
                        </a>
                    @endforeach
                </nav>

                <!-- Right Actions: Cart & Auth -->
                <div class="hidden sm:flex items-center gap-3 whitespace-nowrap">
                    <!-- Cart Button -->
                    @php
                        $cartCount = 0;
                        if(auth()->check()) {
                            $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->count();
                        } else {
                            $cartCount = \App\Models\CartItem::where('session_id', session()->getId())->count();
                        }
                    @endphp
                    <a href="{{ route('cart.index') }}" class="icon-btn" data-cart aria-label="{{ __('Cart') }}">
                        <i class="fa-solid fa-basket-shopping text-lg"></i>
                        @if($cartCount > 0)
                            <span class="count">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <x-notification-bell />
                    @endauth

                    @guest
                        <a href="{{ route('login') }}" class="btn-glass px-4 py-2.5 rounded-xl text-sm font-bold">
                            <i class="fa-solid fa-right-to-bracket mr-1.5"></i> {{ __('Login') }}
                        </a>
                        <a href="{{ route('register') }}" class="btn-mustard px-4 py-2.5 rounded-xl text-sm font-bold">
                            <i class="fa-solid fa-user-plus mr-1.5"></i> {{ __('Register') }}
                        </a>
                    @else
                        <!-- Authenticated User Menu -->
                        <div class="relative" x-data="{ userMenuOpen: false }">
                            <button @click="userMenuOpen = !userMenuOpen" class="flex items-center gap-2 p-1.5 pr-3 rounded-xl border border-white/25 bg-white/10 hover:bg-white/20 transition">
                                <div class="w-8 h-8 rounded-lg bg-[#f7c325] text-brand-950 flex items-center justify-center font-bold text-sm">
                                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <span class="text-sm font-semibold text-white max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                                <i class="fa-solid fa-chevron-down text-xs text-brand-200"></i>
                            </button>

                            <div x-show="userMenuOpen" @click.away="userMenuOpen = false" x-cloak x-transition.origin.top.right.duration.250ms
                                 class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                                
                                <div class="px-4 py-2.5 border-b border-slate-100">
                                    <p class="text-xs text-slate-400">{{ __('Role') }}: <span class="font-bold text-brand-700 uppercase">{{ __(ucfirst(auth()->user()->role)) }}</span></p>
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
                                    <a href="{{ route('admin.orders') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-truck-fast text-brand-600 w-4"></i> {{ __('অর্ডার ব্যবস্থাপনা') }}
                                    </a>
                                    <a href="{{ route('admin.payments') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-money-check-dollar text-brand-600 w-4"></i> {{ __('পেমেন্ট') }}
                                    </a>
                                    <a href="{{ route('admin.market-prices') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                                        <i class="fa-solid fa-chart-line text-brand-600 w-4"></i> {{ __('বাজার দর ব্যবস্থাপনা') }}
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
                <div class="xl:hidden flex items-center gap-2">
                    @auth
                        <span class="sm:hidden"><x-notification-bell /></span>
                    @endauth
                    <a href="{{ route('cart.index') }}" class="icon-btn sm:hidden" data-cart aria-label="{{ __('Cart') }}">
                        <i class="fa-solid fa-basket-shopping"></i>
                        @if($cartCount > 0)
                            <span class="count">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="icon-btn" aria-label="{{ __('Menu') }}">
                        <i :class="mobileMenuOpen ? 'fa-solid fa-xmark text-xl' : 'fa-solid fa-bars text-xl'"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileMenuOpen" x-cloak x-transition.opacity class="xl:hidden max-h-[calc(100vh-5rem)] overflow-y-auto border-t border-brand-200 bg-brand-50 px-4 pt-3 pb-6 space-y-2">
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
                    <p class="text-xs text-slate-400 font-bold uppercase">{{ __(ucfirst(auth()->user()->role)) }}</p>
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
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full {{ session()->hasAny(['success', 'error', 'warning', 'info']) || $errors->any() ? 'mt-4' : '' }}">
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-sm mb-4">
                <i class="fa-solid fa-circle-check text-emerald-600 text-xl mt-0.5"></i>
                <div class="flex-1">
                    <p class="font-bold text-sm">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if($errors->any() && !request()->routeIs('login', 'register', 'password.*'))
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 flex items-start gap-3 shadow-sm mb-4">
                <i class="fa-solid fa-circle-exclamation text-red-600 text-xl mt-0.5"></i>
                <div class="flex-1 font-bold text-sm font-bangla">
                    @foreach($errors->all() as $error) <p>{{ $error }}</p> @endforeach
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
    <div class="footer-field" aria-hidden="true"><canvas class="paddy-canvas" data-paddy data-tone="dark"></canvas></div>
    <footer class="site-footer">
        <div class="footer-photo" style="background-image: url('{{ \App\Support\StockPhoto::scene('sunset-paddy') }}')"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10">
                <!-- Col 1: About & Slogan -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <x-brand-mark class="w-11 h-11" />
                        <span class="text-2xl font-black text-white tracking-tight">KrishiSheba</span>
                    </div>
                    <p class="text-sm text-brand-100 leading-relaxed font-bangla">
                        {{ __('site_tagline') }}{{ app()->getLocale() === 'bn' ? ' —' : '.' }} {{ __('মধ্যস্বত্বভোগী নির্মূল করে প্রান্তিক কৃষকের ন্যায্যমূল্য নিশ্চিতকরণ এবং দেশের শীর্ষ কৃষিবিদদের পরামর্শ সেবা ঘরে পৌঁছে দেওয়ার বিশ্বস্ত ডিজিটাল প্ল্যাটফর্ম।') }}
                    </p>
                    <p class="text-base text-[#ffe08a] font-bangla border-l-4 border-dashed border-[#f7c325] pl-4">"{{ __('slogan') }}"</p>
                </div>

                <!-- Col 2: Quick Links -->
                <div>
                    <h4 class="text-[#ffe08a] font-bold text-base mb-4">{{ __('Quick Links') }}</h4>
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
                    <h4 class="text-[#ffe08a] font-bold text-base mb-4">{{ __('Smart Agritech') }}</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('ai.scanner') }}" class="hover:text-brand-400 transition flex items-center gap-1.5"><i class="fa-solid fa-leaf text-xs text-brand-400"></i> {{ __('AI Diagnosis') }}</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-brand-400 transition">{{ __('7-Day Consultation Pass') }}</a></li>
                        <li><a href="{{ route('weather') }}" class="hover:text-brand-400 transition">{{ __('District Agro Weather') }}</a></li>
                        <li><a href="{{ route('market.prices') }}" class="hover:text-brand-400 transition">{{ __('Wholesale Rate Tracker') }}</a></li>
                    </ul>
                </div>

                <!-- Col 4: Support & Contact -->
                <div>
                    <h4 class="text-[#ffe08a] font-bold text-base mb-4 font-bangla">
                        {{ app()->getLocale() === 'bn' ? 'সহায়তা ও যোগাযোগ' : 'Contact' }}
                    </h4>
                    <div class="text-xs text-brand-200 space-y-2 font-bangla">
                        <p><i class="fa-solid fa-phone text-brand-400 mr-1.5"></i> {{ app()->getLocale() === 'bn' ? 'কৃষি কল সেন্টার: ১৬১২৩' : 'Krishi Call Centre: 16123' }}</p>
                        <p><i class="fa-solid fa-envelope text-brand-400 mr-1.5"></i> support@krishisheba.com</p>
                        <p><i class="fa-solid fa-location-dot text-brand-400 mr-1.5"></i> {{ app()->getLocale() === 'bn' ? 'ঢাকা, বাংলাদেশ' : 'Dhaka, Bangladesh' }}</p>
                        <p class="pt-1 text-brand-200">{{ app()->getLocale() === 'bn' ? 'কৃষক, ক্রেতা ও কৃষিবিদের বিশ্বস্ত মাধ্যম' : 'For farmers, buyers and agronomists' }}</p>
                    </div>
                </div>
            </div>

            <div class="border-t-2 border-dashed border-brand-200/25 mt-12 pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-brand-200 gap-4">
                <p>&copy; {{ date('Y') }} KrishiSheba (কৃষিসেবা). All rights reserved.</p>
                <div class="flex items-center gap-6">
                    <a href="{{ route('photo.credits') }}" class="hover:text-white underline underline-offset-4">{{ __('ছবির কৃতজ্ঞতা') }}</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
