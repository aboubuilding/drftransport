@extends('layouts.app')

@section('title', 'SGTF | Répertoire des Types de Produits')

@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{asset('app')}}/assets/css/dataTables.bootstrap5.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
    <style>
        .filter-card { background-color: #f8f9fa; border: 1px solid #e3e6f0; border-radius: 8px; }
        .bg-soft-forest { background-color: #e8f5e9; color: #1b5e20; font-weight: 600; } 
        .bg-soft-wood { background-color: #efebe9; color: #5d4037; font-weight: 600; }
        .bg-soft-info { background-color: #e1f5fe; color: #0277bd; font-weight: 600; }
        .table-thead-light { background-color: #f1f5f9; }
        .invalid-feedback { font-size: 0.85rem; color: #dc3545; }
        .table > :not(caption) > * > * { padding: 12px 10px; }
        .badge-status { width: 85px; display: inline-block; }
        .animated { animation-duration: 0.3s; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .fadeIn { animation-name: fadeIn; }
    </style>
@endsection

@section('contenu')
<div class="content">
    {{-- En-tête de page --}}
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h4 class="fw-bold text-dark">Répertoire des Types de Produits</h4>
            <h6 class="text-muted">Gestion et suivi des produits</h6>
        </div>
        <div class="page-btn">
            <button class="btn btn-primary shadow-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#modal-type-produit" onclick="resetForm()">
                <i class="fa-solid fa-plus-circle me-1"></i> Nouveau Type
            </button>
        </div>
    </div>

    {{-- Bloc de Filtre Rapide --}}
    <div class="card filter-card mb-4 shadow-sm border-0">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-9">
                    <label class="form-label fw-bold small text-uppercase text-muted">Rechercher un type de produit</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" id="custom-search" class="form-control border-start-0" placeholder="Filtrer par libellé ou description...">
                    </div>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="button" id="btn-reset-filters" class="btn btn-outline-secondary w-100">
                        <i class="fa-solid fa-arrows-rotate me-1"></i>Réinitialiser
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau des données --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 text-white"><i class="fa-solid fa-list-check me-2"></i>Liste des Types de Produits</h5>
            <span class="badge bg-primary px-3 py-2">{{ count($reportings) }} Type(s)</span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="table-type-produits">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th class="ps-3">Libellé</th>
                            <th class="text-center">Produits / Total Importé / Total Coupé</th>
                            <th class="text-center" style="width: 100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reportings as $type)
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark">{{ $type['libelle'] ?? '' }}</span>
                                    </div>
                                </td>
                                
                                <td class="text-center">
                                    <span class="badge bg-soft-forest" title="Nombre de produits">P: {{ $type['total_produits'] ?? 0 }}</span>
                                    <span class="badge bg-soft-info" title="Total importé">I: {{ $type['total_importe'] ?? 0 }}</span>
                                    <span class="badge bg-soft-wood" title="Total coupé">C: {{ $type['total_coupe'] ?? 0 }}</span>
                                </td>
                              
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border shadow-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            <i class="fa-solid fa-ellipsis-vertical text-secondary"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 animated fadeIn">
                                            <li>
                                                <a class="dropdown-item" href="javascript:void(0);" onclick="editTypeProduit({{ $type['id'] ?? 0 }})">
                                                    <i class="fa-solid fa-pen-to-square text-primary me-2"></i>Modifier
                                                </a>
                                            </li>
                                            @if(($type['total_produits'] ?? 0) == 0)
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item text-danger btn-delete" href="javascript:void(0);" data-id="{{ $type['id'] ?? 0 }}">
                                                        <i class="fa-solid fa-trash-can me-2"></i>Supprimer
                                                    </a>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@include('typesproduits.modal') 

@endsection

@section('js')
    <script src="{{asset('app')}}/assets/js/jquery.dataTables.min.js"></script>
    <script src="{{asset('app')}}/assets/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    <script>
        toastr.options = { "progressBar": true, "positionClass": "toast-top-right", "timeOut": "3000" };
        const dtLang = {
            "sEmptyTable": "Aucune donnée disponible",
            "sInfo": "Affichage de _START_ à _END_ sur _TOTAL_ éléments",
            "sInfoEmpty": "Affichage de 0 à 0 sur 0 élément",
            "sInfoFiltered": "(filtré de _MAX_ éléments)",
            "sSearch": "Rechercher:",
            "oPaginate": { "sNext": "Suivant", "sPrevious": "Précédent" },
            "sZeroRecords": "Aucun résultat trouvé"
        };
    </script>

    <script src="{{asset('pages')}}/typeproduit.js"></script>
@endsection