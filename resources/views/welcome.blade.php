<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UTS Pem Web</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">UTS Pem Web</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu" aria-controls="mainMenu" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainMenu">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#biodata">Features</a></li>
                    <li class="nav-item"><span class="nav-link">Fairuzzabadi</span></li>
                    <li class="nav-item"><span class="nav-link disabled">24010410018</span></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4" id="biodata">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="row row-cols-1 row-cols-md-3 g-3">
            <div class="col">
                <div class="card h-100 shadow-sm" style="min-height: 42rem;">
                    <button type="button" class="btn btn-light border-0 rounded-0 flex-grow-1 d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#biodataModal" id="addBiodataButton" aria-label="Tambah biodata">
                        <span class="btn btn-success rounded-circle d-flex align-items-center justify-content-center fs-1 fw-light" style="width: 7rem; height: 7rem;" aria-hidden="true">+</span>
                    </button>
                </div>
            </div>

            @forelse ($biodatas as $biodata)
                <div class="col">
                    <article class="card h-100 shadow-sm overflow-hidden" style="min-height: 42rem;">
                        <div class="ratio ratio-1x1 bg-light">
                            @if ($biodata->photo_path)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($biodata->photo_path) }}" class="w-100 h-100 object-fit-cover" alt="Foto {{ $biodata->name }}">
                            @else
                                <div class="d-flex align-items-center justify-content-center text-secondary display-1" aria-label="Foto belum tersedia">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($biodata->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h2 class="card-title fs-5 fw-bold mb-1">{{ $biodata->name }}</h2>
                            <p class="card-text text-secondary small mb-1">NIM {{ $biodata->nim }}</p>
                            <p class="card-text text-secondary">{{ $biodata->description }}</p>
                            <div class="mt-auto border-top pt-2 d-flex gap-2">
                                <button
                                    type="button"
                                    class="btn btn-outline-primary btn-sm edit-biodata-button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#biodataModal"
                                    data-id="{{ $biodata->id }}"
                                    data-name="{{ $biodata->name }}"
                                    data-nim="{{ $biodata->nim }}"
                                    data-description="{{ $biodata->description }}"
                                    data-update-url="{{ route('biodata.update', $biodata) }}"
                                >Edit</button>
                                <form action="{{ route('biodata.destroy', $biodata) }}" method="post" onsubmit="return confirm('Hapus biodata ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col">
                    <div class="card h-100 d-flex align-items-center justify-content-center text-secondary p-4" style="min-height: 42rem;">
                        Belum ada biodata. Tekan tombol tambah untuk membuat biodata pertama.
                    </div>
                </div>
            @endforelse
        </div>
    </main>

    <footer class="container mt-5 pt-4 pb-4">
        <ul class="nav justify-content-center pb-3 mb-3 border-bottom">
            <li class="nav-item"><a href="{{ route('home') }}" class="nav-link px-2 text-secondary">Home</a></li>
            <li class="nav-item"><a href="#biodata" class="nav-link px-2 text-secondary">Features</a></li>
            <li class="nav-item"><a href="#biodata" class="nav-link px-2 text-secondary">Pricing</a></li>
            <li class="nav-item"><a href="#biodata" class="nav-link px-2 text-secondary">FAQs</a></li>
            <li class="nav-item"><a href="#biodata" class="nav-link px-2 text-secondary">About</a></li>
        </ul>
        <p class="text-center text-body-secondary mb-0">
            © 2025 Dibuat Sejujur-jujurnya Oleh Team Fairuzzabadi Tanpa Mencontek dari Tim Lain.
        </p>
    </footer>

    <div class="modal fade" id="biodataModal" tabindex="-1" aria-labelledby="biodataModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form
                    id="biodataForm"
                    action="{{ old('_method') === 'PUT' && old('biodata_id') ? route('biodata.update', old('biodata_id')) : route('biodata.store') }}"
                    method="post"
                    enctype="multipart/form-data"
                >
                    @csrf
                    <input type="hidden" name="_method" id="biodataMethod" value="{{ old('_method') === 'PUT' ? 'PUT' : 'POST' }}">
                    <input type="hidden" name="biodata_id" id="biodataId" value="{{ old('biodata_id') }}">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="biodataModalTitle">{{ old('_method') === 'PUT' ? 'Edit Biodata' : 'Tambah Biodata' }}</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="biodataName" class="form-label">Nama</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="biodataName" name="name" value="{{ old('name') }}" maxlength="100" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="biodataNim" class="form-label">NIM</label>
                            <input type="text" class="form-control @error('nim') is-invalid @enderror" id="biodataNim" name="nim" value="{{ old('nim') }}" maxlength="30" required>
                            @error('nim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="biodataDescription" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="biodataDescription" name="description" rows="3" maxlength="1000" required>{{ old('description') }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label for="biodataPhoto" class="form-label">Foto (opsional, maks. 2 MB)</label>
                            <input type="file" class="form-control @error('photo') is-invalid @enderror" id="biodataPhoto" name="photo" accept="image/jpeg,image/png,image/webp">
                            @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const biodataModal = document.getElementById('biodataModal');
        const biodataForm = document.getElementById('biodataForm');
        const biodataMethod = document.getElementById('biodataMethod');
        const biodataId = document.getElementById('biodataId');
        const biodataModalTitle = document.getElementById('biodataModalTitle');
        const biodataStoreUrl = @json(route('biodata.store'));

        document.getElementById('addBiodataButton').addEventListener('click', () => {
            biodataForm.reset();
            biodataForm.action = biodataStoreUrl;
            biodataMethod.value = 'POST';
            biodataId.value = '';
            biodataModalTitle.textContent = 'Tambah Biodata';
        });

        document.querySelectorAll('.edit-biodata-button').forEach((button) => {
            button.addEventListener('click', () => {
                biodataForm.action = button.dataset.updateUrl;
                biodataMethod.value = 'PUT';
                biodataId.value = button.dataset.id;
                biodataModalTitle.textContent = 'Edit Biodata';
                document.getElementById('biodataName').value = button.dataset.name;
                document.getElementById('biodataNim').value = button.dataset.nim;
                document.getElementById('biodataDescription').value = button.dataset.description;
                document.getElementById('biodataPhoto').value = '';
            });
        });

        @if ($errors->any())
            new bootstrap.Modal(biodataModal).show();
        @endif
    </script>
</body>
</html>
