<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'annonce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h3 class="mb-0"><i class="fas fa-edit"></i> Modifier l'annonce</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('annonce.update', $annonce->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="title" class="form-label">Titre de l'annonce *</label>
                                    <input type="text" class="form-control" name="title" id="title" value="{{ $annonce->title }}" required>
                                    @error('title')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="description" class="form-label">Description *</label>
                                    <textarea class="form-control" name="description" id="description" rows="4" required>{{ $annonce->description }}</textarea>
                                    @error('description')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="type" class="form-label">Type de bien *</label>
                                    <select class="form-select" name="type" id="type" required>
                                        <option value="">Sélectionner un type</option>
                                        <option value="Appartement" {{ $annonce->type == 'Appartement' ? 'selected' : '' }}>Appartement</option>
                                        <option value="Maison" {{ $annonce->type == 'Maison' ? 'selected' : '' }}>Maison</option>
                                        <option value="Villa" {{ $annonce->type == 'Villa' ? 'selected' : '' }}>Villa</option>
                                        <option value="Magasin" {{ $annonce->type == 'Magasin' ? 'selected' : '' }}>Magasin</option>
                                        <option value="Terrain" {{ $annonce->type == 'Terrain' ? 'selected' : '' }}>Terrain</option>
                                    </select>
                                    @error('type')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="ville" class="form-label">Ville *</label>
                                    <input type="text" class="form-control" name="ville" id="ville" value="{{ $annonce->ville }}" required>
                                    @error('ville')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="superficie" class="form-label">Superficie (m²) *</label>
                                    <input type="number" class="form-control" name="superficie" id="superficie" value="{{ $annonce->superficie }}" min="1" required>
                                    @error('superficie')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="prix" class="form-label">Prix (DH) *</label>
                                    <input type="number" class="form-control" name="prix" id="prix" value="{{ $annonce->prix }}" min="0" step="0.01" required>
                                    @error('prix')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label">État du bien *</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="neuf" id="neuf" value="1" {{ $annonce->neuf ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="neuf">
                                            <i class="fas fa-star"></i> Neuf
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="neuf" id="ancien" value="0" {{ !$annonce->neuf ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="ancien">
                                            <i class="fas fa-home"></i> Ancien
                                        </label>
                                    </div>
                                    @error('neuf')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label for="photo" class="form-label">Photo du bien</label>
                                    <input type="file" class="form-control" name="photo" id="photo" accept="image/*">
                                    <div class="form-text">Laissez vide pour conserver la photo actuelle. Formats acceptés: JPG, PNG, GIF. Taille max: 2MB</div>
                                    @if ($annonce->photo)
                                        <div class="mt-2">
                                            <small class="text-muted">Photo actuelle:</small><br>
                                            <img src="{{ asset('storage/' . $annonce->photo) }}" alt="Photo actuelle" style="width: 150px; height: auto; border-radius: 5px;">
                                        </div>
                                    @endif
                                    @error('photo')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('annonce.show', $annonce->id) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour aux détails
                                </a>
                                <div>
                                    <a href="{{ route('annonce.index') }}" class="btn btn-outline-secondary me-2">
                                        <i class="fas fa-list"></i> Liste
                                    </a>
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-save"></i> Modifier l'annonce
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
