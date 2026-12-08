@php
    $menu = [
        ['route' => 'home',             'match' => ['home'],             'icon' => 'house',        'label' => 'Beranda'],
        ['route' => 'public.profil',    'match' => ['public.profil'],    'icon' => 'school',       'label' => 'Profil Sekolah'],
        ['route' => 'public.program',   'match' => ['public.program'],   'icon' => 'book-open',    'label' => 'Program'],
        ['route' => 'public.kegiatan',  'match' => ['public.kegiatan'],  'icon' => 'party-popper', 'label' => 'Kegiatan'],
        ['route' => 'public.galeri',    'match' => ['public.galeri'],    'icon' => 'image',        'label' => 'Galeri'],
        ['route' => 'public.pengumuman','match' => ['public.pengumuman'],'icon' => 'megaphone',    'label' => 'Pengumuman'],
        ['route' => 'public.fasilitas', 'match' => ['public.fasilitas'], 'icon' => 'building-2',   'label' => 'Fasilitas'],
        ['route' => 'public.kontak',    'match' => ['public.kontak'],    'icon' => 'phone',        'label' => 'Kontak'],
    ];
@endphp

<aside class="tr-sidebar no-print" id="trSidebar" aria-label="Navigasi utama">
    <div class="tr-sidebar-head">
        <a href="{{ route('home') }}" class="tr-sidebar-brand" title="TK Tunas Rimba">
            <x-school-logo :size="40" />
            <span class="tr-brand-text">
                <span class="tr-brand-name">TK Tunas Rimba</span>
                <span class="tr-brand-sub">Tumbuh · Belajar · Bermain</span>
            </span>
        </a>
        <button type="button" class="tr-sidebar-toggle" id="trSidebarToggle" aria-label="Ciutkan atau perluas sidebar" aria-expanded="true">
            <x-icon name="panel-left-close" />
        </button>
    </div>

    <nav class="tr-sidebar-nav">
        @foreach ($menu as $item)
            <a href="{{ route($item['route']) }}"
               class="tr-nav-link {{ request()->routeIs(...$item['match']) ? 'active' : '' }}"
               title="{{ $item['label'] }}"
               @if (request()->routeIs(...$item['match'])) aria-current="page" @endif>
                <x-icon :name="$item['icon']" />
                <span class="tr-nav-label">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

</aside>
<div class="tr-sidebar-overlay" id="trSidebarOverlay"></div>
