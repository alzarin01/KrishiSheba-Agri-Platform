@props(['district'])
{{-- The free weather service limits requests per address, and a shared host's address is often used up.
     Then the visitor's own browser asks for the forecast, and our server turns it into the page as usual. --}}
<p {{ $attributes }} data-weather-fetch="{{ \App\Services\WeatherService::url($district) }}" data-district="{{ $district }}" data-failed="{{ __('আবহাওয়ার তথ্য এখন পাওয়া যাচ্ছে না। কিছুক্ষণ পর আবার দেখুন।') }}">{{ __('আবহাওয়ার তথ্য আনা হচ্ছে…') }}</p>
<noscript><p {{ $attributes }}>{{ __('আবহাওয়ার তথ্য এখন পাওয়া যাচ্ছে না। কিছুক্ষণ পর আবার দেখুন।') }}</p></noscript>
<script>
(async () => {
    const box = document.currentScript?.parentElement.querySelector('[data-weather-fetch]') || document.querySelector('[data-weather-fetch]');
    const key = 'weather-tried-' + box.dataset.district;
    try {
        if (Date.now() - (sessionStorage.getItem(key) || 0) < 60000) throw 0;   // one try a minute, never a reload loop
        sessionStorage.setItem(key, Date.now());
        const got = await fetch(box.dataset.weatherFetch);
        if (!got.ok) throw 0;
        const saved = await fetch(@json(route('weather.store')), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ district: box.dataset.district, forecast: await got.json() }),
        });
        if (!saved.ok) throw 0;
        location.reload();
    } catch { box.textContent = box.dataset.failed; }
})();
</script>
