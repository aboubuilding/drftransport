@extends('layouts.app')

@section('title', 'SGTF | Gestion des Coupes')

@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('app')}}/assets/css/dataTables.bootstrap5.min.css">
    
    <style>
        .filter-card { background-color: #f8f9fa; border: 1px solid #e3e6f0; }
        .select2-container { width: 100% !important; }
        .item-row { border-bottom: 1px solid #eee; padding: 10px; margin-bottom: 5px; background: #fff; border-radius: 5px; }
        .total-footer { background: #f1f5f9; font-weight: bold; font-size: 1.1rem; border-top: 1px solid #dee2e6; }
        .btn-action { width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 4px; }
        .nav-tabs .nav-link { font-weight: bold; color: #6e707e; border: none; border-bottom: 3px solid transparent; }
        .nav-tabs .nav-link.active { color: #4e73df; border-bottom: 3px solid #4e73df; background: transparent; }
        .tab-content { padding: 20px 0; }
        .section-header { font-size: 0.85rem; font-weight: 800; color: #4e73df; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 15px; }
    </style>
@endsection

@section('contenu')
<div class="content">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h4 class="fw-bold">Reporting des Coupes Forestières</h4>
            <h6>Suivi des volumes et rendements de sciage</h6>
        </div>
        <div class="page-btn">
            <button class="btn btn-primary shadow-sm" onclick="openCreateModal()">
                <i class="fa-solid fa-plus-circle me-1"></i>Nouvelle Coupe
            </button>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="card filter-card mb-4 shadow-sm border-0">
        <div class="card-body">
            <form id="filter-form" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-bold">EXPLOITANT</label>
                    <select name="entreprise" class="form-select select2-filter">
                        <option value="">Tous les exploitants</option>
                        @foreach($exploitants as $exp)
                            <option value="{{ $exp->nom_entreprise }}" {{ request('entreprise') == $exp->nom_entreprise ? 'selected' : '' }}>{{ $exp->nom_entreprise }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">PRÉFECTURE</label>
                    <select name="direction_id" class="form-select select2-filter">
                        <option value="">Toutes les préfectures</option>
                        @foreach($directions as $dir)
                            <option value="{{ $dir->id }}" {{ request('direction_id') == $dir->id ? 'selected' : '' }}>{{ $dir->nom_prefecture }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">PÉRIODE</label>
                    <input type="month" name="month" class="form-control" value="{{ request('month') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-dark w-100">Filtrer</button>
                    <a href="{{ route('coupes.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="table-coupes">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Réf / Date</th>
                            <th>Exploitant / Préfecture</th>
                            <th>Type</th>
                            <th class="text-center">Sup (Ha)</th>
                            <th class="text-center">Pieds</th>
                          
                            <th class="text-center">Produits </th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reportings as $item)
                            <tr>
                                <td class="ps-3">
                                    <span class="fw-bold text-primary">{{ $item->num_reference }}</span><br>
                                    <small class="text-muted">{{ $item->date_coupe->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $item->exploitant->nom_entreprise }}</div>
                                    <small class="text-muted text-uppercase small">{{ $item->direction->nom_prefecture }}</small>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $item->type_libelle }}</span></td>
                                <td class="text-center">{{ number_format($item->superficie, 2) }}</td>
                                <td class="text-center fw-bold">{{ number_format($item->total_pieds, 0) }}</td>

                                <td class="text-center text-info fw-bold">{{ number_format($item->total_sciages, 0) }}</td>
                                <td class="text-center">
    <div class="dropdown">
        <button class="btn btn-sm btn-light border shadow-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-ellipsis-vertical text-secondary"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0 animated fadeIn">
            {{-- VOIR DETAILS --}}
            <li>
                <a class="dropdown-item" href="{{ route('coupes.show', $item->id) }}">
                    <i class="fa-solid fa-eye text-info me-2"></i>Détails
                </a>
            </li>

            {{-- MODIFIER --}}
            <li>
                <a class="dropdown-item" href="javascript:void(0);" onclick="editCoupe({{ $item->id }})">
                    <i class="fa-solid fa-pen-to-square text-primary me-2"></i>Modifier
                </a>
            </li>

            {{-- SUPPRIMER (Si total_sciages est égal à 0) --}}
            @if($item->total_sciages == 0)
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteCoupe({{ $item->id }})">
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

@include('coupes.modal') 


@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{asset('app')}}/assets/js/jquery.dataTables.min.js"></script>
    <script src="{{asset('app')}}/assets/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
    // On définit les variables globales dont le JS externe aura besoin
    window.CoupeConfig = {
        listEssences: @json($essences),
        listProduits: @json($produits),
        routes: {
            store: "{{ route('coupes.store') }}", // Adaptez selon vos noms de routes
            base: "/coupes"
        },
        csrf: "{{ csrf_token() }}"
    };
</script>

    {{-- Appel du fichier JavaScript externe --}}
    <script src="{{asset('pages')}}/coupe.js"></script>


@endsection