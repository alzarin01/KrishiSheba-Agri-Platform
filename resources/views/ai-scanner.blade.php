@extends('layouts.app')

@section('title', __('AI Crop Disease Diagnosis') . ' - KrishiSheba')

@section('content')
<div class="py-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-8">
        <span class="text-xs font-bold uppercase tracking-wider text-emerald-800 bg-emerald-100 px-3 py-1 rounded-full border border-emerald-200">
            TensorFlow / Keras CNN • PlantVillage 38-Class Model
        </span>
        <h1 class="text-3xl font-black text-slate-900 mt-2 font-bangla">{{ __('AI Crop Disease Diagnosis') }}</h1>
        <p class="text-xs sm:text-sm text-slate-600 font-bangla">
            {{ app()->getLocale() === 'bn' 
                ? 'আক্রান্ত বা সুস্থ ফসলের পাতার স্পষ্ট ছবি আপলোড করুন — TensorFlow CNN মডেল ছবি বিশ্লেষণ করে রোগ শনাক্ত করবে ও প্রতিকার জানাবে' 
                : 'Upload a clear leaf photo — our TensorFlow/Keras EfficientNet CNN model analyzes the actual image to detect disease and suggest treatment' }}
        </p>
    </div>

    <!-- Supported Scope Info -->
    <div class="mb-6 p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-600 font-bangla flex items-start gap-3">
        <i class="fa-solid fa-circle-info text-brand-600 text-base mt-0.5"></i>
        <div>
            <strong class="text-slate-800 block mb-0.5">
                {{ app()->getLocale() === 'bn' ? 'সমর্থিত ফসল ও রোগ (PlantVillage Dataset):' : 'Supported Crops & Conditions (PlantVillage 38 Classes):' }}
            </strong>
            <span>
                Potato (Early/Late Blight, Healthy), Tomato (10 classes incl. Early/Late Blight, Leaf Mold, Bacterial Spot, Septoria, Spider Mites, Target Spot, Yellow Leaf Curl, Mosaic, Healthy), Maize/Corn (Common Rust, Gray Leaf Spot, Northern Leaf Blight, Healthy), Bell Pepper, Apple, Grape, Peach, Cherry, Citrus, Squash, Strawberry, Soybean.
                {{ app()->getLocale() === 'bn' ? 'অস্পষ্ট বা এই মডেলের বাইরের ফসলের ছবি হলে সিস্টেম অনিশ্চিত সতর্কবার্তা দেখাবে।' : 'Unclear or unsupported crop photos will be flagged as uncertain rather than guessed.' }}
            </span>
        </div>
    </div>

    <!-- Upload Diagnostic Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-sm mb-10">
        <form method="POST" action="{{ route('ai.scan.process') }}" enctype="multipart/form-data" class="space-y-6" x-data="{ previewUrl: null }">
            @csrf

            <!-- Optional Crop Hint Selector -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 font-bangla">
                    ১. ফসলের ধরণ (ঐচ্ছিক — CNN স্বয়ংক্রিয়ভাবে শনাক্ত করবে)
                </label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <label class="p-3.5 rounded-2xl border-2 border-slate-200 hover:border-brand-500 cursor-pointer transition flex items-center gap-3">
                        <input type="radio" name="crop_type" value="auto" {{ old('crop_type', 'auto') === 'auto' ? 'checked' : '' }} class="text-brand-600 focus:ring-brand-500">
                        <span class="text-xs font-bold text-slate-800 font-bangla">স্বয়ংক্রিয় (Auto CNN)</span>
                    </label>
                    <label class="p-3.5 rounded-2xl border-2 border-slate-200 hover:border-brand-500 cursor-pointer transition flex items-center gap-3">
                        <input type="radio" name="crop_type" value="potato" {{ old('crop_type') === 'potato' ? 'checked' : '' }} class="text-brand-600 focus:ring-brand-500">
                        <span class="text-xs font-bold text-slate-800 font-bangla">আলু (Potato)</span>
                    </label>
                    <label class="p-3.5 rounded-2xl border-2 border-slate-200 hover:border-brand-500 cursor-pointer transition flex items-center gap-3">
                        <input type="radio" name="crop_type" value="tomato" {{ old('crop_type') === 'tomato' ? 'checked' : '' }} class="text-brand-600 focus:ring-brand-500">
                        <span class="text-xs font-bold text-slate-800 font-bangla">টমেটো (Tomato)</span>
                    </label>
                    <label class="p-3.5 rounded-2xl border-2 border-slate-200 hover:border-brand-500 cursor-pointer transition flex items-center gap-3">
                        <input type="radio" name="crop_type" value="corn" {{ old('crop_type') === 'corn' ? 'checked' : '' }} class="text-brand-600 focus:ring-brand-500">
                        <span class="text-xs font-bold text-slate-800 font-bangla">ভুট্টা (Maize)</span>
                    </label>
                    <label class="p-3.5 rounded-2xl border-2 border-slate-200 hover:border-brand-500 cursor-pointer transition flex items-center gap-3">
                        <input type="radio" name="crop_type" value="pepper" {{ old('crop_type') === 'pepper' ? 'checked' : '' }} class="text-brand-600 focus:ring-brand-500">
                        <span class="text-xs font-bold text-slate-800 font-bangla">মরিচ (Pepper)</span>
                    </label>
                    <label class="p-3.5 rounded-2xl border-2 border-slate-200 hover:border-brand-500 cursor-pointer transition flex items-center gap-3">
                        <input type="radio" name="crop_type" value="other" {{ old('crop_type') === 'other' ? 'checked' : '' }} class="text-brand-600 focus:ring-brand-500">
                        <span class="text-xs font-bold text-slate-800 font-bangla">অন্যান্য সমর্থিত ফল/সবজি</span>
                    </label>
                </div>
            </div>

            <!-- Upload Photo Box -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 font-bangla">
                    ২. পাতার ছবি আপলোড করুন *
                </label>
                <div class="border-2 border-dashed border-slate-300 rounded-3xl p-8 text-center hover:border-brand-500 bg-slate-50 transition">
                    <i class="fa-solid fa-cloud-arrow-up text-4xl text-brand-600 mb-3"></i>
                    <p class="text-sm font-bold text-slate-800 font-bangla">একটি পাতার স্পষ্ট ক্লোজ-আপ ছবি সিলেক্ট করুন</p>
                    <p class="text-xs text-slate-400 mt-1">JPEG, PNG, WEBP (সর্বোচ্চ ৫ মেগাবাইট)</p>
                    <input type="file" name="leaf_image" required accept="image/jpeg,image/png,image/jpg,image/webp"
                           @change="const f = $event.target.files[0]; if(f){ previewUrl = URL.createObjectURL(f); } else { previewUrl = null; }"
                           class="mt-4 text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-100 file:text-brand-800 hover:file:bg-brand-200 cursor-pointer">
                    @error('leaf_image') <p class="text-xs text-red-600 mt-2 font-bold">{{ $message }}</p> @enderror

                    <template x-if="previewUrl">
                        <div class="mt-4 flex justify-center">
                            <img :src="previewUrl" alt="Leaf Preview" class="max-h-48 rounded-2xl border border-slate-200 shadow-sm object-cover">
                        </div>
                    </template>
                </div>
            </div>

            <button type="submit" class="w-full py-4 rounded-2xl text-white font-bold text-sm gradient-green shadow-xl shadow-brand-600/30 hover:scale-[1.01] transition transform font-bangla flex items-center justify-center gap-2">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                <span>{{ __('Analyze Disease') }}</span>
            </button>
        </form>
    </div>

    <!-- Active Diagnosis Result Card (Shown after scan) -->
    @if(session('scanResult'))
        @php
            $result = session('scanResult');
            $meta = session('scanMeta', []);
            $isUncertain = (bool) ($meta['is_uncertain'] ?? str_contains(strtolower($result->disease_name_en), 'uncertain'));
            $isHealthy = !$isUncertain && ((bool) ($meta['is_healthy'] ?? str_contains(strtolower($result->disease_name_en), 'healthy')));
            $borderClass = $isUncertain ? 'border-amber-300' : ($isHealthy ? 'border-emerald-300' : 'border-red-300');
            $badgeClass = $isUncertain ? 'bg-amber-100 text-amber-800' : ($isHealthy ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800');
            $scoreClass = $isUncertain ? 'text-amber-600' : ($isHealthy ? 'text-emerald-600' : 'text-red-600');
        @endphp
        <div class="bg-white rounded-3xl p-8 sm:p-10 border-2 {{ $borderClass }} shadow-xl space-y-6 animate-fade-in mb-10">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-slate-100 gap-4">
                <div>
                    <span class="{{ $badgeClass }} text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                        @if($isUncertain)
                            অনিশ্চিত ফলাফল • Low Confidence
                        @elseif($isHealthy)
                            সুস্থ পাতা • Healthy Leaf Detected
                        @else
                            রোগ শনাক্ত হয়েছে • Disease Detected
                        @endif
                    </span>
                    <h2 class="text-2xl font-black text-slate-900 mt-2 font-bangla">
                        {{ $result->disease_name_bn }}
                    </h2>
                    <p class="text-xs text-slate-500 font-mono">{{ $result->disease_name_en }}</p>
                    @if(!empty($result->crop_type))
                        <span class="inline-block mt-1 text-[11px] font-semibold text-brand-700 bg-brand-50 px-2 py-0.5 rounded">
                            Detected Crop: {{ $result->crop_type }}
                        </span>
                    @endif
                </div>

                <div class="text-right">
                    <span class="text-xs text-slate-400 block font-bangla">মডেল কনফিডেন্স:</span>
                    <span class="text-3xl font-black {{ $scoreClass }}">{{ $meta['raw_confidence'] ?? $result->confidence }}%</span>
                </div>
            </div>

            <!-- Image & Symptoms Grid -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                @if($result->image_path)
                    <div class="md:col-span-4 rounded-2xl overflow-hidden h-48 bg-slate-100 border border-slate-200">
                        <img src="{{ asset('storage/' . $result->image_path) }}" alt="Scanned Leaf" class="w-full h-full object-cover">
                    </div>
                @endif
                <div class="{{ $result->image_path ? 'md:col-span-8' : 'md:col-span-12' }} space-y-3">
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 font-bangla">{{ __('Symptoms') }}</h4>
                        <p class="text-xs text-slate-600 leading-relaxed font-bangla p-3 rounded-xl bg-slate-50 border border-slate-100 mt-1">
                            {{ $result->symptoms }}
                        </p>
                    </div>

                    @if(!empty($meta['top_predictions']))
                        <div>
                            <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">CNN Top-3 Probabilities</h4>
                            <div class="space-y-1.5">
                                @foreach($meta['top_predictions'] as $cand)
                                    <div class="text-[11px]">
                                        <div class="flex justify-between text-slate-700 font-medium">
                                            <span>{{ $cand['name_en'] }}</span>
                                            <span class="font-bold">{{ $cand['confidence'] }}%</span>
                                        </div>
                                        <div class="w-full bg-slate-100 rounded-full h-1.5 mt-0.5">
                                            <div class="bg-brand-600 h-1.5 rounded-full" style="width: {{ min(100, max(2, $cand['confidence'])) }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Treatments Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                <!-- Organic Remedy -->
                <div class="p-5 rounded-2xl bg-emerald-50/70 border border-emerald-200 space-y-2">
                    <div class="flex items-center gap-2 text-emerald-900 font-bold text-xs uppercase tracking-wider">
                        <i class="fa-solid fa-leaf text-emerald-600"></i>
                        <span>{{ __('Organic Treatment') }} (জৈব সমাধান)</span>
                    </div>
                    <p class="text-xs text-emerald-950 leading-relaxed font-bangla">
                        {{ $result->treatment_organic }}
                    </p>
                </div>

                <!-- Chemical Prescription -->
                <div class="p-5 rounded-2xl bg-blue-50/70 border border-blue-200 space-y-2">
                    <div class="flex items-center gap-2 text-blue-900 font-bold text-xs uppercase tracking-wider">
                        <i class="fa-solid fa-flask-vial text-blue-600"></i>
                        <span>{{ __('Chemical Treatment') }} (ছত্রাকনাশক / বালাইনাশক)</span>
                    </div>
                    <p class="text-xs text-blue-950 leading-relaxed font-bangla">
                        {{ $result->treatment_chemical }}
                    </p>
                </div>
            </div>

            <!-- Followup CTA -->
            <div class="p-4 rounded-2xl bg-brand-50 border border-brand-200 flex flex-col sm:flex-row justify-between items-center gap-4">
                <span class="text-xs text-brand-900 font-bangla">
                    অধিকতর নিশ্চিত হতে চান? আমাদের কৃষি বিশেষজ্ঞের সাথে সরাসরি কথা বলুন।
                </span>
                <a href="{{ route('farmer.consultation.pass') }}" class="px-5 py-2.5 rounded-xl gradient-green text-white font-bold text-xs shadow-sm whitespace-nowrap font-bangla">
                    বিশেষজ্ঞকে প্রশ্ন করুন &rarr;
                </a>
            </div>
        </div>
    @endif

    @if(isset($recentScans) && $recentScans->isNotEmpty())
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-4">
            <h3 class="text-base font-bold text-slate-900 font-bangla">সাম্প্রতিক এআই ডায়াগনোসিস ইতিহাস</h3>
            <div class="divide-y divide-slate-100">
                @foreach($recentScans as $scan)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($scan->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($scan->image_path))
                                <img src="{{ asset('storage/' . $scan->image_path) }}" alt="{{ $scan->disease_name_en }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                            @endif
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-900 truncate font-bangla">{{ $scan->disease_name_bn }}</p>
                                <p class="text-[11px] text-slate-500 truncate">{{ $scan->disease_name_en }} • {{ $scan->created_at->format('d M, Y h:i A') }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-brand-50 text-brand-800 text-xs font-bold shrink-0">
                            {{ $scan->confidence }}%
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
