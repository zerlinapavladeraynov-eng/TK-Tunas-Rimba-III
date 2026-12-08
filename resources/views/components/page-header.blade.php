@props(['title', 'subtitle' => null, 'eyebrow' => null])
<header class="tr-page-header">
    <div>
        @if ($eyebrow)<span class="tr-eyebrow">{{ $eyebrow }}</span><br>@endif
        <h1 class="tr-page-title">{{ $title }}</h1>
        @if ($subtitle)<p class="tr-page-sub">{{ $subtitle }}</p>@endif
    </div>
    @isset($actions)<div class="d-flex flex-wrap gap-2 align-items-center">{{ $actions }}</div>@endisset
</header>
