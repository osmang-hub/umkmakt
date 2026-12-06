@props(['name' => 'grid'])

<svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="{{ $name }}-blue" x1="15" y1="10" x2="49" y2="54" gradientUnits="userSpaceOnUse"><stop stop-color="#8EDFFF"/><stop offset="1" stop-color="#208BCC"/></linearGradient>
        <linearGradient id="{{ $name }}-orange" x1="19" y1="12" x2="44" y2="52" gradientUnits="userSpaceOnUse"><stop stop-color="#FFD27B"/><stop offset="1" stop-color="#F47735"/></linearGradient>
        <linearGradient id="{{ $name }}-yellow" x1="17" y1="12" x2="45" y2="50" gradientUnits="userSpaceOnUse"><stop stop-color="#FFF19A"/><stop offset="1" stop-color="#F6B52F"/></linearGradient>
        <linearGradient id="{{ $name }}-green" x1="21" y1="15" x2="45" y2="49" gradientUnits="userSpaceOnUse"><stop stop-color="#B9EE93"/><stop offset="1" stop-color="#43A968"/></linearGradient>
        <linearGradient id="{{ $name }}-cream" x1="17" y1="14" x2="45" y2="52" gradientUnits="userSpaceOnUse"><stop stop-color="#FFFFFF"/><stop offset="1" stop-color="#DCEBF2"/></linearGradient>
    </defs>
    <g stroke="#30465B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        @switch($name)
            @case('store')
                <path d="M12 28h40v25H12z" fill="url(#{{ $name }}-cream)"/><path d="M17 33h30v20H17z" fill="#9DDBEA"/><path d="M20 37h8v10h-8zm14 0h9v6h-9z" fill="url(#{{ $name }}-yellow)"/><path d="M9 26 14 12h36l5 14-3 5c-3 2-6 0-7-3-1 4-7 4-8 0-2 4-8 4-9 0-2 4-8 4-9 0-2 4-8 4-9 0l-2-2Z" fill="url(#{{ $name }}-orange)"/><path d="M14 12h36l2 6H12z" fill="#FFF4E1"/><path d="M21 12h7l-1 19h-7zm14 0h7l2 19h-7z" fill="#FFF4E1"/><path d="M13 48h13v9H13z" fill="url(#{{ $name }}-green)"/><path d="M15 45h9" stroke="#438653"/>
                @break
            @case('meal')
                <path d="M13 30c1 12 8 21 19 21s18-9 19-21H13Z" fill="url(#{{ $name }}-orange)"/><ellipse cx="32" cy="30" rx="20" ry="6" fill="url(#{{ $name }}-cream)"/><path d="M19 29c3-4 7-4 10 0 3-4 7-4 10 0" stroke="#E9A13C" stroke-width="3"/><path d="M24 26c0-3 4-4 5-1m4 1c0-3 4-4 5-1" stroke="#77B85A" stroke-width="3"/><path d="M24 22c-4-4 3-5 0-9m9 9c-4-4 3-5 0-9m9 9c-4-4 3-5 0-9" stroke="#F39A45" stroke-width="2.4"/><path d="M55 22v27m-4-27v8c0 4 8 4 8 0v-8" fill="none"/>
                @break
            @case('snack')
                <path d="m11 20 18-6 4 28-18 6-4-28Z" fill="url(#{{ $name }}-orange)"/><path d="m17 23 9-3 2 15-9 3-2-15Z" fill="#FFE8A8"/><path d="m34 16 18 5-6 28-18-5 6-28Z" fill="url(#{{ $name }}-yellow)"/><path d="m36 24 9 2-3 14-9-2 3-14Z" fill="#FFF0C8"/><circle cx="24" cy="45" r="8" fill="#D98A47"/><circle cx="24" cy="45" r="4.5" fill="#FFD78B"/><circle cx="43" cy="47" r="6" fill="#E6A54F"/><path d="M21 43h1m4 3h1m14-1 2 1" stroke="#9B5932" stroke-width="1.6"/>
                @break
            @case('drink')
                <path d="M11 20h20l-3 35H15l-4-35Z" fill="url(#{{ $name }}-orange)"/><path d="M34 25h19l-3 30H37l-3-30Z" fill="url(#{{ $name }}-yellow)"/><path d="m19 20 5-11m16 16 7-13" stroke="#438A53" stroke-width="3"/><path d="M13 31h16m7 8h16" stroke="#F9FBFF" stroke-width="3"/><path d="M13 20h19m2 5h20"/><path d="M9 18c4-2 6-2 9 0m28 4c4-2 6-2 9 0" stroke="#6CC5E3" stroke-width="2"/><circle cx="20" cy="39" r="1.5" fill="#FFF" stroke="none"/><circle cx="42" cy="46" r="1.5" fill="#FFF" stroke="none"/>
                @break
            @case('health')
                <path d="M10 31h44v24H10z" fill="url(#{{ $name }}-blue)"/><path d="M15 36h10v10H15zm24 0h10v10H39z" fill="#DDF5FF"/><path d="M27 43h10v12H27z" fill="#FFE5AC"/><path d="M7 31h50l-5-9H12l-5 9Z" fill="#F6FBFF"/><path d="M21 22h22v-5c0-5-4-8-11-8s-11 3-11 8v5Z" fill="url(#{{ $name }}-cream)"/><path d="M28 11h8" stroke="#7CA1B4"/><circle cx="47" cy="19" r="9" fill="#F04448" stroke="#FFF" stroke-width="2"/><path d="M45 14h4v3h3v4h-3v3h-4v-3h-3v-4h3v-3Z" fill="#FFF" stroke="none"/>
                @break
            @case('shirt')
                <path d="M13 34h38v14H13z" fill="url(#{{ $name }}-orange)"/><path d="M17 39h30v10H17z" fill="#F2BE73"/><path d="M20 38c0-4 3-7 7-7h10c6 0 9 3 9 7v4H20v-4Z" fill="url(#{{ $name }}-blue)"/><path d="m25 31 3-5h8l4 5" fill="#B6E8F4"/><path d="M22 41v7m20-7v7" stroke="#A96237" stroke-width="1.6"/><path d="M17 49h30l3 5H14l3-5Z" fill="url(#{{ $name }}-yellow)"/><path d="M26 30h12" stroke="#FFF" stroke-width="1.8"/>
                @break
            @case('jar')
                <path d="M19 18h26v7l4 5v23H15V30l4-5v-7Z" fill="url(#{{ $name }}-cream)"/><path d="M17 15h30v7H17z" fill="url(#{{ $name }}-orange)"/><path d="M20 32h24v15H20z" fill="#E96A43"/><path d="M22 35c4-3 7 2 11 0s7 1 9-1v10H22V35Z" fill="#F7A44C" stroke="none"/><path d="m25 37 3-2m8 5 4-3m-12 8 2-2" stroke="#8D3D32" stroke-width="1.8"/><path d="M21 27h22" stroke="#FFF" stroke-width="2"/>
                @break
            @case('tools')
                <path d="M35 10a13 13 0 0 0-10 19L11 43a6 6 0 0 0 9 9l14-14a13 13 0 0 0 17-16l-8 8-8-2-2-9 8-8Z" fill="url(#{{ $name }}-blue)"/><path d="m15 44 4 4" stroke="#E5F6FF" stroke-width="2.4"/><path d="m47 32 2 2 3-.3 1.2 2.8 2.6 1.4-.6 3 1.6 2.5-1.8 2.5.2 3-2.8 1.2-1.4 2.7-3-.6-2.5 1.6-2.5-1.8-3 .2-1.2-2.8-2.7-1.4.6-3-1.6-2.5 1.8-2.5-.2-3 2.8-1.2 1.4-2.7 3 .6 2.5-1.6Z" fill="url(#{{ $name }}-orange)"/><circle cx="47" cy="43" r="4" fill="#FFF0C4"/><circle cx="47" cy="43" r="1.8" fill="#F8A34C" stroke="none"/>
                @break
            @case('furniture')
                <path d="M12 28c0-4 3-7 7-7h8c5 0 8 4 8 9v14H13V29Z" fill="url(#{{ $name }}-orange)"/><path d="M16 27c0-2 2-4 4-4h7c3 0 5 3 5 6v10H16V27Z" fill="#F2BD77"/><path d="M10 39h28v6H10z" fill="#B96937"/><path d="M13 45v9m22-9v9" stroke="#74452F" stroke-width="3"/><path d="M17 48h17" stroke="#E7A75C" stroke-width="1.5"/><path d="M43 31h14v4H43z" fill="#8F5435"/><path d="M41 35h18v3H41z" fill="url(#{{ $name }}-orange)"/><path d="M43 38v14m14-14v14" stroke="#815037" stroke-width="2.6"/><path d="M44 33h11" stroke="#FFD28A" stroke-width="1.5"/><path d="M10 55h50" stroke="#30465B" stroke-width="2"/>
                @break
            @case('farm')
                <path d="M10 49c7-6 15-8 22-8s15 2 22 8v7H10v-7Z" fill="#87543F"/><path d="M12 49c8-4 14-5 20-5s12 1 20 5" stroke="#B97950" stroke-width="2.5"/><path d="M32 45V25" stroke="#438B4E" stroke-width="3"/><path d="M31 34c-11 0-16-6-16-15 10 0 16 5 16 15Z" fill="url(#{{ $name }}-green)"/><path d="M33 28c0-10 6-16 16-17 0 10-6 17-16 17Z" fill="#8CD87A"/><path d="M47 37c-1-5 2-8 6-9 1 5-1 8-6 9Z" fill="#74CDE7"/><path d="m49 31 3 4" stroke="#FFF" stroke-width="1.2"/>
                @break
            @case('gas')
                <path d="M15 18v-5h13v5l4 4v26c0 4-3 7-7 7h-7c-4 0-7-3-7-7V22l4-4Z" fill="url(#{{ $name }}-orange)"/><path d="M18 13V9h7v4m-9 16h16v9H16z" fill="#FFE2A3"/><path d="M17 22h12" stroke="#FFF1CD" stroke-width="2"/><path d="M20 33h5m-2.5-2.5v5" stroke="#D9513E" stroke-width="2.2"/><path d="M13 49h16" stroke="#30465B" stroke-width="2"/>
                <circle cx="46" cy="42" r="14" fill="#DDF3FF" stroke="#6EB5D5" stroke-width="1.8"/><path d="M36 41.5 46 33l10 8.5v10H36v-10Z" fill="url(#{{ $name }}-yellow)"/><path d="m34.5 41 11.5-10 11.5 10-2.5 2.5-9-7.8-9 7.8-2.5-2.5Z" fill="url(#{{ $name }}-orange)"/><path d="M43 51v-7h6v7m-10-6h2m10 0h2" fill="#FFF7E2"/><path d="M43 51v-7h6v7" fill="#8AC8E0"/>
                @break
            @default
                <rect x="10" y="10" width="19" height="19" rx="6" fill="url(#{{ $name }}-blue)"/><rect x="35" y="10" width="19" height="19" rx="6" fill="url(#{{ $name }}-orange)"/><rect x="10" y="35" width="19" height="19" rx="6" fill="url(#{{ $name }}-green)"/><rect x="35" y="35" width="19" height="19" rx="6" fill="#BD8FE8"/>
        @endswitch
    </g>
</svg>
