@extends('layouts.app')

@section('title', 'GES-AUTORISATIONS | Catalogue des Produits')

@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{asset('app')}}/assets/css/dataTables.bootstrap5.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .filter-card { background-color: #f8f9fa; border: 1px solid #e3e6f0; border-radius: 8px; }
        .bg-soft-info { background-color: #e0f2f1; color: #00796b; font-weight: 600; }
        .bg-soft-success { background-color: #e8f5e9; color: #2e7d32; font-weight: 600; }
        .bg-soft-primary { background-color: #e3f2fd; color: #1565c0; font-weight: 600; }
        .stat-card { transition: transform 0.2s; border: none; border-radius: 12px; }
        .stat-card:hover { transform: translateY(-5px); }
        .progress { background-color: #e9ecef; border-radius: 10px; height: 8px; }
        .table-thead-light { background-color: #f1f5f9; }
        .invalid-feedback { font-size: 0.85rem; }
    </style>
@endsection

@section('contenu')
<div class="content">
    {{-- En-tête de page --}}
    <div class="page-header">
        <div class="page-title">
            <h4 class="fw-bold">Catalogue des Produits</h4>
            <h6>Gestion des essences et suivi des volumes globaux</h6>
        </div>
        <div class="page-btn">
            <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modal-produit" onclick="resetForm()">
                <i class="fa-solid fa-plus-circle me-1"></i>Nouveau Produit
            </button>
        </div>
    </div>

    {{-- Section Statistiques --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stat-card shadow-sm bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase small opacity-80">Total Produits</h6>
                            <h2 class="mb-0 fw-bold">{{ $stats['total_produits'] ?? 0 }}</h2>
                        </div>
                        <i class="fa-solid fa-boxes-stacked fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card shadow-sm bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase small opacity-80">Catégories</h6>
                            <h2 class="mb-0 fw-bold">{{ $stats['categories'] ?? 0 }}</h2>
                        </div>
                        <i class="fa-solid fa-tags fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card shadow-sm bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase small opacity-80">Top Autorisé</h6>
                            <h2 class="mb-0 fw-bold" style="font-size: 1.2rem;">
                                {{ $stats['top_produit']->libelle ?? 'N/A' }}
                            </h2>
                            <small>{{ number_format($stats['top_produit']->total_quantite ?? 0, 0, ',', ' ') }} m³</small>
                        </div>
                        <i class="fa-solid fa-trophy fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bloc de Filtre Rapide --}}
    <div class="card filter-card mb-4 shadow-sm border-0">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-9">
                    <label class="form-label fw-bold small text-uppercase text-muted">Rechercher une référence</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" id="custom-search" class="form-control border-start-0" placeholder="Ex: Teck, Grumes, Sciages...">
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
            <h5 class="mb-0 text-white"><i class="fa-solid fa-list-check me-2"></i>Reporting par Produit</h5>
            <span class="badge bg-primary px-3 py-2">{{ $reportings->count() }} Référence(s)</span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="table-produits">
                    <thead class="table-thead-light text-uppercase small">
                        <tr>
                            <th class="ps-3">Type / Libellé</th>
                            <th class="text-end">Demandé </th>
                            <th class="text-end">Autorisé </th>
                            <th class="text-center" style="width: 200px;">Consommation</th>
                            <th class="text-center" style="width: 80px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reportings as $prod)
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex flex-column">
                                        <span class="badge bg-soft-primary align-self-start mb-1" style="font-size: 0.7rem;">
                                            {{ $prod->type_produit }}
                                        </span>
                                        <span class="fw-bold text-dark">{{ $prod->libelle }}</span>
                                    </div>
                                </td>
                                <td class="text-end fw-bold text-secondary">
                                    {{ number_format($prod->quantite_totale_demandee ?? 0, 2, ',', ' ') }}
                                </td>
                                <td class="text-end fw-bold text-primary">
                                    {{ number_format($prod->quantite_totale_autorisee ?? 0, 2, ',', ' ') }}
                                </td>
                                <td>
                                    <div class="px-3 text-center">
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span class="fw-bold">{{ $prod->taux_consommation }}%</span>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $prod->taux_consommation }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-white border dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            <i class="fa-solid fa-ellipsis-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu shadow border-0">
                                            <li>
                                                <a class="dropdown-item text-primary" href="javascript:void(0);" onclick="editProduit({{ $prod->id }})">
                                                    <i class="fa-solid fa-pen-to-square me-2"></i>Modifier
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger btn-delete" href="javascript:void(0);" data-id="{{ $prod->id }}">
                                                    <i class="fa-solid fa-trash-can me-2"></i>Supprimer
                                                </a>
                                            </li>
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

{{-- MODAL AJOUT / MODIFICATION --}}
<div class="modal fade" id="modal-produit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modal-title">Formulaire Produit</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-produit">
                <input type="hidden" id="produit_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Catégorie <span class="text-danger">*</span></label>
                        <select class="form-select" name="type_produit" id="type_produit">
                            <option value="">Sélectionner...</option>
                            <option value="Grumes">Grumes</option>
                            <option value="Sciages">Sciages</option>
                            <option value="Produits Finis">Produits Finis</option>
                        </select>
                        <div class="invalid-feedback" id="err-type_produit"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nom du Produit / Essence <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="libelle" id="libelle" placeholder="Ex: Teck">
                        <div class="invalid-feedback" id="err-libelle"></div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-bold small">Description</label>
                        <textarea class="form-control" name="description" id="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="submit" class="btn btn-primary px-4" id="btn-save">
                        <i class="fa-solid fa-floppy-disk me-1"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
    <script src="{{asset('app')}}/assets/js/jquery.dataTables.min.js"></script>
    <script src="{{asset('app')}}/assets/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // DataTables
            var table = $('#table-produits').DataTable({
                "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json" },
                "pageLength": 10,
                "dom": 'tpi',
                "ordering": true
            });

            // Barre de recherche personnalisée
            $('#custom-search').on('keyup', function() {
                table.search(this.value).draw();
            });

            // Reset filtres
            $('#btn-reset-filters').on('click', function() {
                $('#custom-search').val('');
                table.search('').draw();
            });

            // Enregistrement / Modification
            $('#form-produit').on('submit', function(e) {
                e.preventDefault();
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').text('');

                let id = $('#produit_id').val();
                let url = id ? `/produits/${id}` : `/produits`;
                let method = id ? 'PUT' : 'POST';

                $.ajax({
                    url: url,
                    method: method,
                    data: $(this).serialize(),
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        $('#modal-produit').modal('hide');
                        Swal.fire({ icon: 'success', title: 'Succès', text: res.message, timer: 1500, showConfirmButton: false })
                            .then(() => location.reload());
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                $(`#${key}`).addClass('is-invalid');
                                $(`#err-${key}`).text(value[0]);
                            });
                        } else {
                            Swal.fire('Erreur', 'Un problème est survenu.', 'error');
                        }
                    }
                });
            });

            // Suppression
            $(document).on('click', '.btn-delete', function() {
                let id = $(this).data('id');
                Swal.fire({
                    title: 'Confirmer la suppression ?',
                    text: "Cette action est irréversible !",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Oui, supprimer'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/produits/${id}`,
                            method: 'DELETE',
                            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                            success: function(res) {
                                Swal.fire('Supprimé !', res.message, 'success').then(() => location.reload());
                            },
                            error: function() {
                                Swal.fire('Erreur', 'Ce produit ne peut pas être supprimé car il est lié à des dossiers.', 'error');
                            }
                        });
                    }
                });
            });
        });

        function resetForm() {
            $('#form-produit')[0].reset();
            $('#produit_id').val('');
            $('.is-invalid').removeClass('is-invalid');
            $('#modal-title').text('Ajouter un Produit');
        }

        function editProduit(id) {
            resetForm();
            $.get(`/produits/${id}`, function(res) {
                let d = res.produit;
                $('#produit_id').val(d.id);
                $('#type_produit').val(d.type_produit);
                $('#libelle').val(d.libelle);
                $('#description').val(d.description);
                $('#modal-title').text('Modifier : ' + d.libelle);
                $('#modal-produit').modal('show');
            });
        }
    </script>
@endsection