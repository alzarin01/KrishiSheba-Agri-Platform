@props(['selected' => null, 'placeholder' => null])
@if($placeholder)
    <option value="">{{ $placeholder }}</option>
@endif
@if($selected && !array_key_exists($selected, config('districts')))
    <option value="{{ $selected }}" selected>{{ $selected }}</option>
@endif
@foreach(config('districts') as $name => $d)
    <option value="{{ $name }}" @selected($selected === $name)>{{ app()->getLocale() === 'bn' ? $d['bn'] : $name }}</option>
@endforeach
