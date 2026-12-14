@props(['name' => 'dashboard'])
@php
    $paths = [
        'brand' => 'M5 5h6v6H5z M13 5h6v6h-6z M5 13h6v6H5z M13 16l2 2 4-4',
        'dashboard' => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
        'buildings' => 'M3 21V7h8v14 M11 3h10v18 M1 21h22 M6 11h2 M6 15h2 M14 7h4 M14 11h4 M14 15h4 M15 21v-2h2v2',
        'switch' => 'M4 7h16 M16 3l4 4-4 4 M20 17H4 M8 13l-4 4 4 4',
        'sales' => 'M3 3v18h18 M7 14l4-4 4 3 6-8 M16 5h5v5',
        'receipt' => 'M6 3l3 2 3-2 3 2 3-2v18l-3-2-3 2-3-2-3 2z M9 9h6 M9 13h6',
        'wallet' => 'M20 8V5H5a2 2 0 0 0 0 4h16v11H5a2 2 0 0 1-2-2V7 M21 12h-5v5h5 M17 14.5h1',
        'box' => 'M12 3l9 5v9l-9 5-9-5V8z M3 8l9 5 9-5 M12 13v9 M7 5.8l9 5',
        'people' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M22 21v-2a4 4 0 0 0-3-3.87 M16 3.13a4 4 0 0 1 0 7.75',
        'calendar' => 'M8 2v4 M16 2v4 M3 10h18 M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2 M8 14h2 M14 14h2 M8 18h2',
        'payroll' => 'M4 4h16v16H4z M4 9h16 M9 9v11 M13 13h3 M13 16h3',
        'shield' => 'M12 3l9 4v6c0 5-9 9-9 9s-9-4-9-9V7z M8 12l3 3 5-6',
        'store' => 'M3 10l2-7h14l2 7 M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0 M5 13v8h14v-8 M9 21v-6h6v6',
        'logout' => 'M9 21H4V3h5 M13 7l5 5-5 5 M8 12h12',
        'menu' => 'M4 6h16 M4 12h16 M4 18h16',
        'close' => 'M6 6l12 12 M18 6L6 18',
        'chevron' => 'M9 5l7 7-7 7',
        'arrow' => 'M4 12h16 M14 6l6 6-6 6',
        'plus' => 'M12 5v14 M5 12h14',
        'trend' => 'M3 17l6-6 4 4 8-10 M15 5h6v6',
        'check' => 'M20 6L9 17l-5-5',
        'info' => 'M12 8h.01 M12 11v6 M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0',
        'clock' => 'M12 8v5l3 2 M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0',
    ];
@endphp
<svg {{ $attributes->class(['icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="{{ $paths[$name] ?? $paths['dashboard'] }}" /></svg>
