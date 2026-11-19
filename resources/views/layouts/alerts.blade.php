@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 d-flex align-items-center mb-4" role="alert" style="background-color: var(--light-green); color: var(--dark-green); border-radius: 12px; padding: 14px 20px;">
        <i class="bi bi-check-circle-fill fs-5 me-3 text-success"></i>
        <div class="flex-grow-1">
            <strong>Berhasil!</strong> {{ session('success') }}
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 d-flex align-items-center mb-4" role="alert" style="background-color: var(--danger-light); color: var(--danger-color); border-radius: 12px; padding: 14px 20px;">
        <i class="bi bi-exclamation-octagon-fill fs-5 me-3 text-danger"></i>
        <div class="flex-grow-1">
            <strong>Perhatian:</strong> {{ session('error') }}
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 mb-4" role="alert" style="background-color: var(--danger-light); color: #B91C1C; border-radius: 12px; padding: 16px 20px;">
        <div class="d-flex align-items-center mb-2">
            <i class="bi bi-x-circle-fill fs-5 me-2 text-danger"></i>
            <strong>Terjadi kesalahan input:</strong>
        </div>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li class="small">{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
