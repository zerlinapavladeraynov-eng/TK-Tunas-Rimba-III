@if (session('success'))
    <div class="alert alert-success border-0 shadow-sm d-flex align-items-center gap-2 mb-3" style="background-color:#DCEBDD;color:#145C43;border-left:4px solid #145C43 !important;">
        <i class="bi bi-check-circle-fill"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center gap-2 mb-3">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>{{ session('error') }}</div>
    </div>
@endif

@if (session('warning'))
    <div class="alert border-0 shadow-sm d-flex align-items-center gap-2 mb-3" style="background-color:#FFF3E5;color:#9A4D09;border-left:4px solid #F5A044 !important;">
        <i class="bi bi-info-circle-fill"></i>
        <div>{{ session('warning') }}</div>
    </div>
@endif

@if (session('info'))
    <div class="alert border-0 shadow-sm d-flex align-items-center gap-2 mb-3" style="background-color:#EAF2EA;color:#145C43;border-left:4px solid #2E7D5B !important;">
        <i class="bi bi-info-circle"></i>
        <div>{{ session('info') }}</div>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm mb-3">
        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle me-1"></i> Terdapat kesalahan pada data yang dikirim:</div>
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
