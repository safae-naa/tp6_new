<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $annonce->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .property-image {
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
        }
        .price-display {
            font-size: 2rem;
            font-weight: bold;
            color: #28a745;
        }
        .feature-badge {
            padding: 8px 15px;
            margin: 5px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-12">
                <a href="{{ route('annonce.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    @if ($annonce->photo)
                        <img src="{{ asset('storage/' . $annonce->photo) }}" class="card-img-top property-image" alt="{{ $annonce->title }}">
                    @else
                        <img src="https://via.placeholder.com/800x400?text=Pas+de+photo" class="card-img-top property-image" alt="Pas de photo">
                    @endif
                    <div class="card-body">
                        <h1 class="card-title">{{ $annonce->title }}</h1>
                        <p class="card-text fs-5">{{ $annonce->description }}</p>
                        
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <h5><i class="fas fa-info-circle text-primary"></i> Caractéristiques</h5>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-home"></i> <strong>Type:</strong> {{ $annonce->type }}</li>
                                    <li><i class="fas fa-expand"></i> <strong>Superficie:</strong> {{ $annonce->superficie }} m²</li>
                                    <li><i class="fas fa-star"></i> <strong>État:</strong> 
                                        <span class="badge {{ $annonce->neuf ? 'bg-success' : 'bg-warning' }}">
                                            {{ $annonce->neuf ? 'Neuf' : 'Ancien' }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5><i class="fas fa-map-marker-alt text-danger"></i> Localisation</h5>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-city"></i> <strong>Ville:</strong> {{ $annonce->ville }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card shadow-sm sticky-top" style="top: 20px;">
                    <div class="card-body text-center">
                        <div class="price-display">
                            {{ number_format($annonce->prix, 0, ',', ' ') }} DH
                        </div>
                        <div class="mt-4">
                            <span class="feature-badge bg-primary text-white">
                                <i class="fas fa-home"></i> {{ $annonce->type }}
                            </span>
                            <span class="feature-badge bg-secondary text-white">
                                <i class="fas fa-expand"></i> {{ $annonce->superficie }} m²
                            </span>
                            <span class="feature-badge {{ $annonce->neuf ? 'bg-success' : 'bg-warning' }} text-white">
                                <i class="fas fa-star"></i> {{ $annonce->neuf ? 'Neuf' : 'Ancien' }}
                            </span>
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <a href="{{ route('annonce.edit', $annonce->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Modifier l'annonce
                            </a>
                            <form action="{{ route('annonce.destroy', $annonce->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette annonce ?')">
                                    <i class="fas fa-trash"></i> Supprimer l'annonce
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
