@extends('layouts.app')

@section('title', 'SGTF | Gestion des Importations')

@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <style>
        .filter-card { background-color: #f8f9fa; border: 1px solid #e3e6f0; border-radius: 10px; }
        .product-row { border-bottom: 1px solid #eee; padding: 10px; margin-bottom: 5px; background: #fff; border-radius: 5px; transition: all 0.3s; }
        .product-row:hover { background: #fdfdfd; border-color: #0d6efd; }
        .total-footer { background: #f1f5f9; font-weight: bold; font-size: 1.1rem; border-top: 2px solid #dee2e6; }
        .badge-soft-success { background-color: #d1e7dd; color: #0f5132; }
        .badge-soft-warning { background-color: #fff3cd; color: #664d03; }
    </style>
@endsection

@section('contenu')
<div class="content">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h4 class="fw-bold"><i class="fa-solid fa-ship text-primary me-2"></i>Gestion des Importations</h4>
            <h6>Registre national des produits forestiers importés</h6>
        </div>
        <div class="page-btn">
            <button class="btn btn-primary shadow-sm" onclick="openCreateModal()">
                <i class="fa-solid fa-plus-circle me-1"></i>Nouvelle Importation
            </button>
        </div>
    </div>

    {{-- Section Filtres --}}
    <div class="card filter-card mb-4 shadow-sm border-0">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Mois</label>
                    <select id="filter-mois" class="form-select select2-filter">
                        <option value="">Tous les mois</option>
                        @foreach(['01'=>'Janvier','02'=>'Février','03'=>'Mars','04'=>'Avril','05'=>'Mai','06'=>'Juin','07'=>'Juillet','08'=>'Août','09'=>'Septembre','10'=>'Octobre','11'=>'Novembre','12'=>'Décembre'] as $num => $nom)
                            <option value="-{{ $num }}-">{{ $nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Importateur</label>
                    <select id="filter-exploitant" class="form-select select2-filter">
                        <option value="">Tous les importateurs</option>
                        @foreach($exploitants as $exp)
                            <option value="{{ $exp->nom_entreprise }}">{{ $exp->nom_entreprise }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Recherche rapide</label>
                    <input type="text" id="custom-search" class="form-control" placeholder="Référence, pays...">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-outline-secondary w-100" onclick="window.location.reload()">
                        <i class="fa-solid fa-sync-alt"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover align-middle" id="table-importations" style="width:100%">
                <thead class="table-light">
                    <tr>
                        <th>Référence / Date</th>
                        <th>Importateur</th>
                        <th>Origine</th>
                        <th>Préfecture</th>
                        <th class="text-end">Qté Totale</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($importations as $item)
                        <tr>
                            <td>
                                <span class="fw-bold text-dark">{{ $item['reference'] }}</span><br>
                                <small class="text-muted">{{ $item['date_importation'] }}</small>
                                <span class="d-none">{{ $item['date_importation'] }}</span>
                            </td>
                            <td>{{ $item['exploitant'] }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $item['origine'] }}</span></td>
                            <td>{{ $item['direction'] }}</td>
                            <td class="text-end fw-bold text-primary">{{ $item['total_sciages'] }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary" onclick="editImportation({{ $item['id'] }})"><i class="fa fa-edit"></i></button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteImportation({{ $item['id'] }})"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="modal-importation" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="modal-title">Saisie d'Importation</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-importation">
                <input type="hidden" id="import_id" name="id">
                <div class="modal-body">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">N° Référence *</label>
                            <input type="text" class="form-control" name="num_reference" id="num_reference" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Date *</label>
                            <input type="date" class="form-control" name="date_importation" id="date_importation" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Pays d'Origine *</label>
                            <input type="text" class="form-control" name="origine" id="origine" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Préfecture *</label>
                            <select class="form-select select2-modal" name="direction_id" id="direction_id" required>
                                <option value="">Choisir...</option>
                                @foreach($directions as $dir)
                                    <option value="{{ $dir->id }}">{{ $dir->nom_prefecture }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold small">Importateur *</label>
                            <select class="form-select select2-modal" name="exploitant_id" id="exploitant_id" required>
                                <option value="">Choisir l'entreprise...</option>
                                @foreach($exploitants as $exp)
                                    <option value="{{ $exp->id }}">{{ $exp->nom_entreprise }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <h6 class="fw-bold border-bottom pb-2 mb-3 text-primary">Détails des Produits</h6>
                    <div id="product-container"></div>
                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addProductRow()">+ Ajouter</button>
                </div>
                <div class="modal-footer total-footer d-flex justify-content-between">
                    <div>Total: <span id="grand-total-quantite">0.00</span></div>
                    <button type="submit" class="btn btn-primary px-4">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let productCount = 0;
        const listProduits = @json($produits); 

        $(document).ready(function() {
            const table = $('#table-importations').DataTable({
                language: { url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json" }
            });

            $('#custom-search').on('keyup', function() { table.search(this.value).draw(); });
            $('.select2-filter').select2({ theme: 'bootstrap-5' });
            $('.select2-modal').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal-importation') });
        });

        function addProductRow(data = null) {
            const id = productCount++;
            let options = '<option value="">Choisir...</option>';
            listProduits.forEach(p => {
                const selected = (data && data.produit_id == p.id) ? 'selected' : '';
                options += `<option value="${p.id}" ${selected}>${p.libelle}</option>`;
            });

            const html = `
                <div class="row g-2 product-row align-items-end" id="row-${id}">
                    <div class="col-md-7">
                        <select name="sciages[${id}][produit_id]" class="form-select select2-p" required>${options}</select>
                    </div>
                    <div class="col-md-4">
                        <input type="number" step="0.001" name="sciages[${id}][quantite]" class="form-control qty-input" 
                               value="${data ? (data.quantite_initiale || data.quantite) : ''}" oninput="calculateTotal()" required>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(${id})">×</button>
                    </div>
                </div>`;
            
            $('#product-container').append(html);
            $(`#row-${id} .select2-p`).select2({ theme: 'bootstrap-5', dropdownParent: $('#modal-importation') });
            calculateTotal();
        }

        function removeRow(id) { $(`#row-${id}`).remove(); calculateTotal(); }

        function calculateTotal() {
            let total = 0;
            $('.qty-input').each(function() { total += parseFloat($(this).val()) || 0; });
            $('#grand-total-quantite').text(total.toFixed(2));
        }

        function openCreateModal() {
            $('#form-importation')[0].reset();
            $('#import_id').val('');
            $('.select2-modal').val('').trigger('change');
            $('#product-container').empty();
            addProductRow();
            $('#modal-importation').modal('show');
        }

        function editImportation(id) {
            Swal.fire({title: 'Chargement...', didOpen: () => Swal.showLoading()});
            $.get(`/importations/${id}`, function(res) {
                Swal.close();
                const i = res.data;
                $('#import_id').val(i.id);
                $('#num_reference').val(i.num_reference);
                $('#date_importation').val(i.date_importation);
                $('#origine').val(i.origine);
                $('#direction_id').val(i.direction_id).trigger('change');
                $('#exploitant_id').val(i.exploitant_id).trigger('change');
                
                $('#product-container').empty();
                // Utilisation du nom de relation correct : produit_scillages
                if(i.produit_scillages) {
                    i.produit_scillages.forEach(d => addProductRow(d));
                }
                $('#modal-importation').modal('show');
            });
        }

        $('#form-importation').on('submit', function(e) {
            e.preventDefault();
            const id = $('#import_id').val();
            const url = id ? `/importations/${id}` : '/importations';
            const method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                method: method,
                data: $(this).serialize(),
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function() { 
                    Swal.fire('Succès', 'Enregistré !', 'success').then(() => location.reload());
                },
                error: function(xhr) { Swal.fire('Erreur', 'Vérifiez les données', 'error'); }
            });
        });

        function deleteImportation(id) {
            if(confirm('Supprimer cette importation ?')) {
                $.ajax({
                    url: `/importations/${id}`,
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function() { location.reload(); }
                });
            }
        }
    </script>
@endsection