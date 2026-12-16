@props(['name' => 'box'])
@php
$paths = [
'home' => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>',
'box' => '<path d="m12 3 9 5v8l-9 5-9-5V8zM3 8l9 5 9-5M12 13v8M7.5 5.5l9 5"/>',
'cart' => '<path d="M3 3h2l3 12h11l3-9H6M9 20h.01M18 20h.01"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/>',
'users' => '<circle cx="9" cy="7" r="4"/><path d="M2 21v-3a4 4 0 0 1 4-4h6a4 4 0 0 1 4 4v3M16 3a4 4 0 0 1 0 8m4 10v-3a4 4 0 0 0-3-3.87"/>',
'truck' => '<path d="M3 5h11v12H3zM14 9h4l3 4v4h-7"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="17.5" cy="18" r="2.5"/>',
'tag' => '<path d="M3 3h8l10 10-8 8L3 11z"/><circle cx="7.5" cy="7.5" r="1"/>',
'briefcase' => '<rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V3h8v4M3 12a20 20 0 0 0 18 0M12 12v3"/>',
'ruler' => '<path d="m3 17 14-14 4 4L7 21zM6 14l3 3m0-6 3 3m0-6 3 3m0-6 3 3"/>',
'brand' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
'plus' => '<path d="M12 5v14M5 12h14"/>',
'search' => '<circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/>',
'edit' => '<path d="m16 3 5 5-12 12-6 1 1-6zM14 5l5 5"/>',
'trash' => '<path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/>',
'check' => '<path d="m5 12 4 4L19 6"/>',
'arrow-left' => '<path d="m12 5-7 7 7 7M5 12h14"/>',
'arrow-right' => '<path d="m12 5 7 7-7 7M19 12H5"/>',
'logout' => '<path d="M9 3H4v18h5m5-14 5 5-5 5M8 12h13"/>',
'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
'chevron-right' => '<path d="m9 5 7 7-7 7"/>',
'shield' => '<path d="m12 3 9 4v6c0 5-9 9-9 9s-9-4-9-9V7zM8 12l3 3 5-6"/>',
'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
'file' => '<path d="M14 2H5v20h14V7zM14 2v6h5M8 12h8m-8 4h8"/>',
'eye' => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7"/><circle cx="12" cy="12" r="3"/>',
'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/>',
'lock' => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V6a4 4 0 0 1 8 0v4M12 14v3"/>',
'alert' => '<path d="m12 3 10 18H2zM12 9v4m0 4h.01"/>',
'chart' => '<path d="M4 3v18h17M8 16v-5m5 5V7m5 9v-9"/>',
];
@endphp
<svg {{ $attributes->class(['icon'])->merge(['width' => 20, 'height' => 20]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $paths[$name] ?? $paths['box'] !!}</svg>
