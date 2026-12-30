@props(['alerts'])
@foreach($alerts as $alert)
    <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-900 flex items-start gap-3 text-xs sm:text-sm font-bangla" role="alert">
        <i class="fa-solid {{ $alert['icon'] }} text-red-600 text-lg mt-0.5"></i>
        <span>{{ $alert[app()->getLocale() === 'bn' ? 'bn' : 'en'] }}</span>
    </div>
@endforeach
