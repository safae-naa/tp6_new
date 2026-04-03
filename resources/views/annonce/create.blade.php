<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Annonce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h3 class="mb-0"><i class="fas fa-plus"></i> Nouvelle Annonce</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('annonce.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="title" class="form-label">Titre de l'annonce *</label>
                                    <input type="text" class="form-control" name="title" id="title" placeholder="Ex: Appartement moderne en centre-ville" required>
                                    @error('title')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="description" class="form-label">Description *</label>
                                    <textarea class="form-control" name="description" id="description" rows="4" placeholder="Décrivez votre bien en détail..." required></textarea>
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
                                        <option value="Appartement">Appartement</option>
                                        <option value="Maison">Maison</option>
                                        <option value="Villa">Villa</option>
                                        <option value="Magasin">Magasin</option>
                                        <option value="Terrain">Terrain</option>
                                    </select>
                                    @error('type')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="ville" class="form-label">Ville *</label>
                                    <input type="text" class="form-control" name="ville" id="ville" placeholder="Ex: Casablanca" required>
                                    @error('ville')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="superficie" class="form-label">Superficie (m²) *</label>
                                    <input type="number" class="form-control" name="superficie" id="superficie" min="1" placeholder="120" required>
                                    @error('superficie')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="prix" class="form-label">Prix (DH) *</label>
                                    <input type="number" class="form-control" name="prix" id="prix" min="0" step="0.01" placeholder="900000" required>
                                    @error('prix')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label">État du bien *</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="neuf" id="neuf" value="1" required>
                                        <label class="form-check-label" for="neuf">
                                            <i class="fas fa-star"></i> Neuf
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="neuf" id="ancien" value="0" required>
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
                                    <div class="form-text">Formats acceptés: JPG, PNG, GIF. Taille max: 2MB</div>
                                    @error('photo')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('annonce.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour à la liste
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Ajouter l'annonce
                                </button>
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
