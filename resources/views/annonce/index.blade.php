<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Annonces</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .price-tag {
            background: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: bold;
        }
        .property-type {
            background: #007bff;
            color: white;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 0.8em;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-8">
                <h1 class="mb-4"><i class="fas fa-home"></i> Liste des Annonces</h1>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('annonce.create') }}" class="btn btn-success btn-lg">
                    <i class="fas fa-plus"></i> Nouvelle annonce
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            @foreach ($annonces as $annonce)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        @if ($annonce->photo)
                            <img src="{{ asset('storage/' . $annonce->photo) }}" class="card-img-top" alt="{{ $annonce->title }}">
                        @else
                            <img src="https://via.placeholder.com/400x200?text=Pas+de+photo" class="card-img-top" alt="Pas de photo">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title">{{ $annonce->title }}</h5>
                                <span class="price-tag">{{ number_format($annonce->prix, 0, ',', ' ') }} DH</span>
                            </div>
                            <p class="card-text text-muted">{{ Str::limit($annonce->description, 80) }}</p>
                            
                            <div class="mb-3">
                                <span class="property-type me-2">{{ $annonce->type }}</span>
                                <span class="badge bg-secondary">{{ $annonce->superficie }} m²</span>
                                <span class="badge {{ $annonce->neuf ? 'bg-success' : 'bg-warning' }}">
                                    {{ $annonce->neuf ? 'Neuf' : 'Ancien' }}
                                </span>
                            </div>
                            
                            <div class="text-muted mb-3">
                                <i class="fas fa-map-marker-alt"></i> {{ $annonce->ville }}
                            </div>
                            
                            <div class="mt-auto">
                                <div class="btn-group w-100" role="group">
                                    <a href="{{ route('annonce.show', $annonce->id) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i> Voir
                                    </a>
                                    <a href="{{ route('annonce.edit', $annonce->id) }}" class="btn btn-outline-warning btn-sm">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                    <form action="{{ route('annonce.destroy', $annonce->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Êtes-vous sûr de supprimer cette annonce ?')">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
