@if (session('success'))
    <div class="alert-custom alert-success-custom" role="status" aria-live="polite">
        <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
        <div><strong>Berhasil.</strong> {{ session('success') }}</div>
    </div>
@endif

@if (session('error'))
    <div class="alert-custom alert-danger-custom" role="alert">
        <i class="bi bi-exclamation-octagon-fill" aria-hidden="true"></i>
        <div><strong>Perhatian.</strong> {{ session('error') }}</div>
    </div>
@endif

@if ($errors->any())
    <div class="alert-custom alert-danger-custom" role="alert">
        <i class="bi bi-x-circle-fill" aria-hidden="true"></i>
        <div>
            <strong>Periksa kembali input Anda.</strong>
            <ul class="mb-0 mt-2 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
