<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="container my-5">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold">{{ $header }}</h1>
            <p class="lead text-muted">Daftar Pemain Film</p>
            <div class="mt-4">
                <a href="/cast/create" class="btn btn-primary btn-lg">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Cast Baru
                </a>
            </div>
        </div>

        @if ($casts->isEmpty())
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-sm text-center p-5 border-0">
                        <i class="bi bi-film fs-1 text-muted mb-3"></i>
                        <h3 class="text-muted">Belum Ada Data Cast</h3>
                        <p class="text-secondary">Silakan tambahkan data pemain film terlebih dahulu</p>
                    </div>
                </div>
            </div>
        @else
            <div class="row g-4">
                @foreach ($casts as $cast)
                    <div class="col-lg-4 col-md-6" onclick="location.href='/cast/{{ $cast->id }}'">
                        <div class="card cast-card shadow-sm h-100">
                            <div class="card-header-custom"></div>
                            <div class="card-body text-center pt-0">

                                <a href="/cast/{{ $cast->id }}" class="text-dark">
                                    <i class="bi bi-person-circle fs-1 text-primary mt-n4"></i>
                                    <h5 class="card-title mt-3 mb-2 fw-bold">{{ $cast->nama }}</h5>
                                </a>

                                <div class="mb-3">
                                    <span class="age-badge">
                                        <i class="bi bi-calendar-event me-1"></i>{{ $cast->umur }} Tahun
                                    </span>
                                </div>

                                <p class="bio-text text-start px-2">
                                    {{ Str::limit($cast->bio, 120) }}
                                </p>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-center pb-3">
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    Ditambahkan {{ $cast->created_at->diffForHumans() }}
                                </small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
