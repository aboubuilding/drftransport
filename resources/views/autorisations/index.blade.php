@extends('layouts.app')

@section('title', 'GES-AUTORISATIONS | Suivi')

@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('app')}}/assets/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
    
    <style>
        .table thead th { font-size: 0.75rem; text-transform: uppercase; background-color: #f8fafc; color: #475569; border-top: none; }
        .qty-label { display: block; font-size: 0.65rem; text-transform: uppercase; font-weight: 800; color: #94a3b8; }
        .qty-val { font-size: 0.9rem; font-weight: 700; color: #1e293b; }
        .bg-soft-success { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .bg-soft-warning { background-color: #fef9c3; color: #854d0e; border: 1px solid #fef08a; }
        .product-row { border: 1px solid #e2e8f0; padding: 15px; background: #ffffff; border-radius: 8px; margin-bottom: 10px; transition: all 0.2s; }
        .product-row:hover { border-color: #cbd5e1; shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); }
    </style>
@endsection

@section('contenu')
<div class="container-fluid px-4">
    <div class="page-header d-flex justify-content-between align-items-center my-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Suivi des Autorisations</h4>
            <p class="text-muted small mb-0">Gestion des flux et des quotas par Direction</p>
        </div>
        <button class="btn btn-primary shadow-sm" onclick="openCreateModal()">
            <i class="fa-solid fa-plus-circle me-2"></i>Nouvelle Autorisation
        </button>
    </div>

    {{-- Filtres --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body bg-light rounded">
            <form id="filter-form" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Exploitant</label>
                    <select name="exploitant_id" class="form-select select2-filter">
                        <option value="">Tous les exploitants</option>
                        @foreach($exploitants as $exp)
                            <option value="{{ $exp->id }}" {{ request('exploitant_id') == $exp->id ? 'selected' : '' }}>{{ $exp->nom_entreprise }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Direction</label>
                    <select name="direction_id" class="form-select select2-filter">
                        <option value="">Toutes les directions</option>
                        @foreach($directions as $dir)
                            <option value="{{ $dir->id }}" {{ request('direction_id') == $dir->id ? 'selected' : '' }}>{{ $dir->nom_prefecture }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-uppercase">Mois</label>
                    <input type="month" name="mois" class="form-control" value="{{ request('mois') }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-dark px-4">Filtrer</button>
                    <a href="{{ route('autorisations.index') }}" class="btn btn-outline-secondary">Initialiser</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="table-autorisations">
                    <thead>
                        <tr>
                            <th class="ps-4">Référence</th>
                            <th>Exploitant</th>
                            <th>Direction</th>
                            <th class="text-center">Bilan Quantités</th>
                            <th class="text-end">Reste</th>
                            <th class="text-center no-export">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($autorisations as $auto)
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-bold d-block text-dark">{{ $auto->num_reference }}</span>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($auto->date_autorisation)->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold text-uppercase small text-truncate" style="max-width: 180px;">{{ $auto->exploitant_nom ?? 'N/A' }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">Type: {{ $auto->type }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-white text-dark border"><i class="fa-solid fa-location-dot me-1 text-danger"></i>{{ $auto->direction_nom?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-around text-center">
                                        <div><span class="qty-label">Quantité demandée</span><span class="qty-val">{{ number_format($auto->quantite_autorisee, 2, ',', ' ') }}</span></div>
                                        <div class="vr opacity-25"></div>

                                        

                                        <div><span class="qty-label text-info">Déja transqsporté </span><span class="qty-val text-info">{{ number_format($auto->quantite_transportee, 2, ',', ' ') }}</span></div>
                                    </div>
                                    <div class="progress mt-2 mx-auto" style="height: 5px; width: 80%;">
                                        @php 
                                            $percent = $auto->quantite_autorisee > 0 ? ($auto->quantite_transportee / $auto->quantite_autorisee) * 100 : 0;
                                        @endphp
                                        <div class="progress-bar bg-info" style="width: {{ min($percent, 100) }}%"></div>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <span class="badge {{ $auto->solde > 0 ? 'bg-soft-warning' : 'bg-soft-success' }} px-3 py-2">
                                        {{ number_format($auto->solde, 2, ',', ' ') }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border" data-bs-toggle="dropdown"><i class="fa-solid fa-ellipsis-v"></i></button>
                                        <ul class="dropdown-menu shadow border-0">
                                            <li><a class="dropdown-item" href="{{ route('autorisations.show', $auto->id) }}"><i class="fa-solid fa-eye me-2 text-info"></i>Détails</a></li>
                                            <li><a class="dropdown-item" href="javascript:void(0);" onclick="editAutorisation({{ $auto->id }})"><i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Modifier</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteAutorisation({{ $auto->id }})"><i class="fa-solid fa-trash me-2"></i>Supprimer</a></li>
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

{{-- MODAL --}}
<div class="modal fade" id="modal-autorisation" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-dark text-white p-4">
                <h5 class="modal-title fw-bold" id="modal-title">Nouvelle Autorisation</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-autorisation">
                @csrf
                <input type="hidden" id="autorisation_id" name="id">
                <div class="modal-body p-4 bg-light">
                    <div class="row g-3 mb-4 card-body bg-white rounded shadow-sm">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Réf. Autorisation <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="num_reference" id="num_reference" required placeholder="Ex: AUT-2024-001">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="date_autorisation" id="date_autorisation" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Demande Liée <span class="text-danger">*</span></label>
                            <select class="form-select select2-modal" name="demande_id" id="demande_id" required>
                                <option value="">-- Choisir la demande --</option>
                                @foreach($demandes_disponibles ?? [] as $d)
                                    <option value="{{ $d->id }}">{{ $d->reference_demande }} | {{ $d->exploitant->nom_entreprise }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <h6 class="fw-bold mb-3 text-secondary text-uppercase" style="font-size: 0.8rem;">Détails des produits</h6>
                    <div id="product-container">
                        </div>
                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addProductRow()">
                        <i class="fa fa-plus me-1"></i>Ajouter un produit
                    </button>
                </div>
                <div class="modal-footer bg-white p-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Fermer</button>
                    <button type="submit" class="btn btn-primary px-5 shadow" id="btn-save">
                        <span id="btn-text">Enregistrer l'autorisation</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{asset('app')}}/assets/js/jquery.dataTables.min.js"></script>
    <script src="{{asset('app')}}/assets/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let productCount = 0;
        const allProducts = @json($produits);
        const productTypes = [...new Set(allProducts.map(p => p.type_produit))];

        $(document).ready(function() {
            // Initialisation Select2
            $('.select2-filter').select2({ theme: 'bootstrap-5' });
            $('.select2-modal').select2({ 
                theme: 'bootstrap-5', 
                dropdownParent: $('#modal-autorisation') 
            });
            
            // DataTable
            $('#table-autorisations').DataTable({
                language: { url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json" },
                order: [[0, 'desc']],
                pageLength: 25
            });
        });

        function filterProducts(rowId, selectedValue = null) {
            const type = $(`#type-${rowId}`).val();
            const $el = $(`#prod-${rowId}`);
            $el.empty().append('<option value="">Choisir...</option>');
            
            allProducts.filter(p => p.type_produit === type).forEach(p => {
                $el.append(`<option value="${p.id}" ${selectedValue == p.id ? 'selected' : ''}>${p.libelle}</option>`);
            });
        }

        function addProductRow(data = null) {
            const rowId = productCount++;
            const html = `
                <div class="row g-2 product-row align-items-end" id="row-${rowId}">
                    <div class="col-md-4">
                        <label class="qty-label mb-1">Catégorie</label>
                        <select class="form-select form-select-sm" id="type-${rowId}" onchange="filterProducts(${rowId})">
                            <option value="">Sélectionner...</option>
                            ${productTypes.map(t => `<option value="${t}">${t}</option>`).join('')}
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="qty-label mb-1">Produit <span class="text-danger">*</span></label>
                        <select name="produits[${rowId}][id]" id="prod-${rowId}" class="form-select form-select-sm" required>
                            <option value="">Choisir...</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="qty-label mb-1">Quantité <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="produits[${rowId}][quantite]" class="form-control form-control-sm" value="${data ? data.quantite : ''}" required>
                    </div>
                    <div class="col-md-1 text-center">
                        <button type="button" class="btn btn-outline-danger btn-sm border-0" onclick="$('#row-${rowId}').remove()">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>`;
            
            $('#product-container').append(html);
            
            if(data) {
                const p = allProducts.find(x => x.id == data.id);
                if(p) { 
                    $(`#type-${rowId}`).val(p.type_produit); 
                    filterProducts(rowId, data.id); 
                }
            }
        }

        function openCreateModal() {
            $('#modal-title').text('Nouvelle Autorisation');
            $('#form-autorisation')[0].reset();
            $('#autorisation_id').val('');
            $('#demande_id').val('').trigger('change');
            $('#product-container').empty();
            addProductRow();
            $('#modal-autorisation').modal('show');
        }

        function editAutorisation(id) {
            Swal.fire({ title: 'Chargement...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
            
            $.get(`/autorisations/${id}`, function(res) {
                Swal.close();
                const a = res.autorisation;
                $('#modal-title').text('Modifier Autorisation : ' + a.num_reference);
                $('#autorisation_id').val(a.id);
                $('#num_reference').val(a.num_reference);
                $('#date_autorisation').val(a.date_autorisation);
                $('#demande_id').val(a.demande_id).trigger('change');
                $('#product-container').empty();
                
                if(a.details_autorisation && a.details_autorisation.length > 0) {
                    a.details_autorisation.forEach(d => addProductRow({id: d.produit_id, quantite: d.quantite}));
                } else {
                    addProductRow();
                }
                $('#modal-autorisation').modal('show');
            }).fail(() => Swal.fire('Erreur', 'Impossible de récupérer les données', 'error'));
        }

        $('#form-autorisation').on('submit', function(e) {
            e.preventDefault();
            const id = $('#autorisation_id').val();
            const url = id ? `/autorisations/${id}` : '/autorisations';
            const method = id ? 'POST' : 'POST'; // On utilise POST avec _method pour Laravel
            
            let formData = $(this).serialize();
            if(id) formData += '&_method=PUT'; // Simulation du PUT

            $('#btn-save').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Enregistrement...');

            $.ajax({
                url: url,
                method: 'POST',
                data: formData,
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                success: (res) => {
                    Swal.fire('Succès', 'Opération réussie', 'success').then(() => location.reload());
                },
                error: (xhr) => {
                    $('#btn-save').prop('disabled', false).text("Enregistrer l'autorisation");
                    let msg = xhr.responseJSON?.message || 'Une erreur est survenue';
                    Swal.fire('Erreur', msg, 'error');
                }
            });
        });

        function deleteAutorisation(id) {
            Swal.fire({
                title: 'Êtes-vous sûr ?',
                text: "Cette action libérera les quotas associés.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/autorisations/${id}`,
                        method: 'DELETE',
                        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        success: () => location.reload(),
                        error: () => Swal.fire('Erreur', 'Suppression impossible', 'error')
                    });
                }
            });
        }
    </script>
@endsection