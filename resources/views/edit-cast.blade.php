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
    <div class="container">
        <div class="form-container">
            <div class="card form-card">
                <div class="form-header text-center">
                    <i class="bi bi-pencil-square fs-1 mb-2"></i>
                    <h2 class="mb-0">{{ $header }}</h2>
                    <p class="mb-0 mt-2 opacity-75">Perbarui data pemain film</p>
                </div>

                <div class="card-body p-4">
                    <div class="current-data-badge">
                        <h6 class="mb-2 text-primary fw-bold">
                            <i class="bi bi-info-circle me-1"></i>Data Saat Ini
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">Nama:</small>
                                <p class="mb-1 fw-semibold">{{ $cast->nama }}</p>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Umur:</small>
                                <p class="mb-1 fw-semibold">{{ $cast->umur }} Tahun</p>
                            </div>
                        </div>
                    </div>

                    <form action="/cast/{{ $cast->id }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="nama" class="form-label">
                                <i class="bi bi-person-fill text-danger me-1"></i>Nama Lengkap
                            </label>
                            <input type="text"
                                class="form-control form-control-lg @error('nama') is-invalid @enderror" id="nama"
                                name="nama" placeholder="Masukkan nama lengkap"
                                value="{{ old('nama', $cast->nama) }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="umur" class="form-label">
                                <i class="bi bi-calendar-event text-danger me-1"></i>Umur
                            </label>
                            <input type="number"
                                class="form-control form-control-lg @error('umur') is-invalid @enderror" id="umur"
                                name="umur" placeholder="Masukkan umur" min="1" max="150"
                                value="{{ old('umur', $cast->umur) }}" required>
                            @error('umur')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="bio" class="form-label">
                                <i class="bi bi-file-text text-danger me-1"></i>Biografi
                            </label>
                            <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio" rows="6"
                                placeholder="Tulis biografi singkat tentang pemain..." required>{{ old('bio', $cast->bio) }}</textarea>
                            @error('bio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> Minimal 50 karakter
                            </small>
                        </div>

                        <div class="alert alert-light border" role="alert">
                            <small class="text-muted">
                                <i class="bi bi-clock-history me-1"></i>
                                Terakhir diupdate: <strong>{{ $cast->updated_at->format('d F Y, H:i') }}</strong>
                                ({{ $cast->updated_at->diffForHumans() }})
                            </small>
                        </div>

                        <div class="d-flex justify-content-between gap-2 mt-4">
                            <a href="/cast/{{ $cast->id }}" class="btn btn-outline-secondary btn-cancel">
                                <i class="bi bi-x-circle me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary btn-submit">
                                <i class="bi bi-check-circle me-2"></i>Update Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
