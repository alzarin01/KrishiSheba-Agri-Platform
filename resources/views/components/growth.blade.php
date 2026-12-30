@props(['stage'])
{{-- The same rice plant at four ages: seed, sprout, full ear, sheaf ready for the market --}}
<svg viewBox="0 0 100 130" aria-hidden="true">
    @switch($stage)
        @case('sprout')
            <path d="M50 130V88" stroke="#4f8f2c" stroke-width="5" stroke-linecap="round"/>
            <path d="M50 98C30 98 20 86 20 68c18 0 30 10 30 30z" fill="#6fb53f"/><path d="M50 90c0-20 11-32 30-32 0 20-11 32-30 32z" fill="#8fd04f"/>
            <ellipse cx="50" cy="128" rx="11" ry="6" fill="#d9a441"/>
            @break
        @case('young')
            <g fill="none" stroke-linecap="round" stroke-width="5"><path d="M50 130C50 95 48 70 40 40" stroke="#4f8f2c"/><path d="M50 130c0-30 6-55 18-78" stroke="#6fb53f"/><path d="M50 130C46 105 34 88 18 78" stroke="#8fd04f"/><path d="M52 130c4-22 16-34 32-42" stroke="#5aa033"/><path d="M50 128c-2-34-14-52-24-62" stroke="#6fb53f"/></g>
            @break
        @case('ripe')
            <g fill="none" stroke="#4f8f2c" stroke-width="4" stroke-linecap="round"><path d="M50 130C50 90 46 60 34 34"/><path d="M50 130c0-40 4-74 14-104"/><path d="M50 130C44 110 32 98 16 92"/><path d="M52 130c4-16 18-28 34-32"/></g>
            <g fill="#e5ae2c">
                @foreach([[34, 34, -1], [64, 26, 1]] as [$x, $y, $d])
                    @for($k = 0; $k < 9; $k++)
                        @php $px = $x + $d * $k * 2.6; $py = $y - 5 + $k * $k * .55; $rot = $d * (30 + $k * 7); @endphp
                        <ellipse cx="{{ $px - 3 }}" cy="{{ $py }}" rx="4.6" ry="2.5" transform="rotate({{ $rot }} {{ $px }} {{ $py }})"/><ellipse cx="{{ $px + 4 }}" cy="{{ $py + 2 }}" rx="4.6" ry="2.5" transform="rotate({{ $rot }} {{ $px }} {{ $py }})"/>
                    @endfor
                @endforeach
            </g>
            @break
        @default
            <g stroke="#d9a441" stroke-width="4" stroke-linecap="round">@foreach([-26, -17, -8, 0, 8, 17, 26] as $a)<path d="M50 84L{{ 50 + $a * 1.5 }} {{ 22 + abs($a) * .5 }}"/><path d="M50 84L{{ 50 + $a }} 130"/>@endforeach</g>
            <g fill="#f3c33a">@foreach([-26, -17, -8, 0, 8, 17, 26] as $a)@for($k = 0; $k < 4; $k++)<ellipse cx="{{ 50 + $a * (1.5 - $k * .13) }}" cy="{{ 20 + abs($a) * .5 + $k * 7 }}" rx="5" ry="3.4" transform="rotate({{ 90 + $a }} {{ 50 + $a * (1.5 - $k * .13) }} {{ 20 + abs($a) * .5 + $k * 7 }})"/>@endfor @endforeach</g>
            <path d="M34 80q16 9 32 0v10q-16 9-32 0z" fill="#b0412b"/>
    @endswitch
</svg>
