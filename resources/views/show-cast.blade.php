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
    <div class="profile-header">
        <div class="container">
            <div class="text-center text-white">
                <h1 class="display-5 fw-bold">{{ $header }}</h1>
                <p class="lead">Detail Informasi Pemain Film</p>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card profile-card">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="avatar-wrapper">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($cast->nama) }}&size=150&background=667eea&color=fff&bold=true&font-size=0.4"
                                    class="avatar" alt="{{ $cast->nama }}">
                            </div>
                            <h2 class="mt-3 mb-1 fw-bold">{{ $cast->nama }}</h2>
                            <p class="text-muted mb-0">
                                <i class="bi bi-star-fill text-warning"></i> Aktor / Aktris
                            </p>
                        </div>

                        <hr class="my-4">

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="info-badge d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="bi bi-calendar-event"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Umur</small>
                                        <strong class="fs-5">{{ $cast->umur }} Tahun</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-badge d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="bi bi-clock-history"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Bergabung</small>
                                        <strong class="fs-6">{{ $cast->created_at->format('d M Y') }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bio-section">
                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-person-lines-fill text-primary me-2"></i>Biografi
                            </h5>
                            <p class="text-secondary mb-0" style="line-height: 1.8; text-align: justify;">
                                {{ $cast->bio }}
                            </p>
                        </div>

                        <div class="mt-4 p-3 bg-light rounded">
                            <div class="row text-center">
                                <div class="col-6">
                                    <small class="text-muted d-block">Dibuat</small>
                                    <strong>{{ $cast->created_at->diffForHumans() }}</strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Diupdate</small>
                                    <strong>{{ $cast->updated_at->diffForHumans() }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                            <a href="/cast" class="btn btn-back btn-action">
                                <i class="bi bi-arrow-left me-2"></i>Kembali
                            </a>
                            <a href="/cast/{{ $cast->id }}/edit" class="btn btn-edit btn-action">
                                <i class="bi bi-pencil-square me-2"></i>Edit
                            </a>
                            <form action="/cast/{{ $cast->id }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete btn-action">
                                    <i class="bi bi-trash me-2"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-5"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
