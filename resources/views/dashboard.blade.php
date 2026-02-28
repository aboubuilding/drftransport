@extends('layouts.app')

@section('title')
    SGTF | Tableau de bord de Traçabilité Forestière
@endsection

@section('css')
<style>
    .bg-soft-success { background-color: rgba(45, 90, 39, 0.1); color: #2d5a27; }
    .bg-forest { background-color: #2d5a27; } /* Vert forêt */
    .bg-wood { background-color: #8b4513; }   /* Marron bois */
    .text-wood { color: #8b4513; }
    .btn-outline-forest { border-color: #2d5a27; color: #2d5a27; }
    .btn-outline-forest:hover { background-color: #2d5a27; color: white; }
    .card-hover:hover { transform: translateY(-5px); transition: 0.3s; }
</style>
@endsection

@section('contenu')

<div class="content">
    <div class="container-fluid py-4">
        {{-- En-tête du Dashboard --}}
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold text-uppercase" style="color: #2d5a27;">Tableau de Bord SGTF</h3>
                <p class="text-muted small">Système de Gestion de la Traçabilité Forestière – Ministère de l'Environnement</p>
            </div>
            <div class="text-end">
                <span class="badge bg-soft-success p-2">RÉPUBLIQUE TOGOLAISE</span>
                <div class="text-muted small mt-1">{{ date('d M Y') }}</div>
            </div>
        </div>

        {{-- Cartes de statistiques principales --}}
        <div class="row g-4 mb-4">
            {{-- Exploitants --}}
            <div class="col-md-3">
                <div class="card text-white bg-forest h-100 shadow-sm p-3 border-0 card-hover">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-uppercase mb-2 small">Exploitants</h6>
                            <h4 class="fw-bold">{{ $stats['total_exploitants'] }}</h4>
                        </div>
                        <i class="ti ti-users fs-1 opacity-50"></i>
                    </div>
                    <p class="mt-2 mb-0 small"><i class="ti ti-circle-check"></i> Dossiers agréés</p>
                </div>
            </div>

            {{-- Zones de Coupe --}}
            <div class="col-md-3">
                <div class="card text-white bg-wood h-100 shadow-sm p-3 border-0 card-hover">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-uppercase mb-2 small">Zones de Coupe</h6>
                            <h4 class="fw-bold">{{ $stats['total_coupes'] }}</h4>
                        </div>
                        <i class="ti ti-trees fs-1 opacity-50"></i>
                    </div>
                    <p class="mt-2 mb-0 small">Production nationale</p>
                </div>
            </div>

            {{-- Importations --}}
            <div class="col-md-3">
                <div class="card text-white bg-info h-100 shadow-sm p-3 border-0 card-hover">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-uppercase mb-2 small">Importations</h6>
                            <h4 class="fw-bold">{{ $stats['total_importations'] }}</h4>
                        </div>
                        <i class="ti ti-ship fs-1 opacity-50"></i>
                    </div>
                    <p class="mt-2 mb-0 small">Provenance étrangère</p>
                </div>
            </div>

            {{-- Sciages/Transformations --}}
            <div class="col-md-3">
                <div class="card text-white bg-warning h-100 shadow-sm p-3 border-0 card-hover">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-uppercase mb-2 small">Sciages</h6>
                            <h4 class="fw-bold">{{ $stats['total_scillages'] }}</h4>
                        </div>
                        <i class="ti ti-tools fs-1 opacity-50"></i>
                    </div>
                    <p class="mt-2 mb-0 small">Produits transformés</p>
                </div>
            </div>
        </div>

        {{-- Statistiques secondaires --}}
        <div class="row g-4 mb-4 text-center">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-3 bg-white border-bottom border-success border-4">
                    <h6 class="text-muted mb-1 small">Directions Préfectorales</h6>
                    <h4 class="fw-bold text-success">{{ $stats['total_directions'] }}</h4>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-3 bg-white border-bottom border-primary border-4">
                    <h6 class="text-muted mb-1 small">Autorisations Actives</h6>
                    <h4 class="fw-bold text-primary">{{ $stats['stats_autorisations']['actives'] }}</h4>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-3 bg-white border-bottom border-secondary border-4">
                    <h6 class="text-muted mb-1 small">Essences Répertoriées</h6>
                    <h4 class="fw-bold text-secondary">{{ $stats['total_essences'] }}</h4>
                </div>
            </div>
        </div>

        {{-- Tableaux de données récentes --}}
        <div class="row g-4">
            {{-- Dernières Coupes --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0 text-wood"><i class="ti ti-leaf me-2"></i>Dernières Déclarations de Coupe</h6>
                        <a href="#" class="btn btn-sm btn-outline-forest">Voir tout</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="small text-uppercase">
                                    <th>Réf/Date</th>
                                    <th>Exploitant</th>
                                    <th>Direction</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stats['recent_coupes'] as $coupe)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-success">{{ $coupe->num_reference }}</div>
                                        <div class="text-muted x-small" style="font-size: 0.75rem;">{{ $coupe->date_coupe }}</div>
                                    </td>
                                    <td class="small">{{ $coupe->exploitant->nom_entreprise ?? 'N/A' }}</td>
                                    <td><span class="badge bg-soft-success">{{ $coupe->direction->nom_prefecture ?? 'N/A' }}</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted small">Aucune coupe enregistrée</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Dernières Autorisations --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0 text-primary"><i class="ti ti-file-text me-2"></i>Autorisations Récentes</h6>
                        <a href="#" class="btn btn-sm btn-outline-primary">Voir tout</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="small text-uppercase">
                                    <th>Référence</th>
                                    <th>Exploitant</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stats['recent_autorisations'] as $auto)
                                <tr>
                                    <td class="fw-bold">{{ $auto->num_reference }}</td>
                                    <td class="small">{{ $auto->exploitant->nom_entreprise ?? 'N/A' }}</td>
                                    <td>
                                        @if($auto->etat == 1)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Clôturée</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted small">Aucune autorisation délivrée</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection