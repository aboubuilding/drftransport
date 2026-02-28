
{{-- MODAL AVEC ONGLETS --}}
<div class="modal fade" id="modal-coupe" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="modal-title">Saisie de Coupe</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-coupe" class="needs-validation" novalidate>
                <input type="hidden" id="coupe_id" name="id">
                <div class="modal-body bg-light">
                    
                    {{-- Informations de base --}}
                    <div class="row g-3 mb-4 p-3 bg-white rounded shadow-sm">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Référence <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="num_reference" id="num_reference" required>
                            <div class="invalid-feedback" id="error-num_reference"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Date de coupe <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="date_coupe" id="date_coupe" required>
                            <div class="invalid-feedback" id="error-date_coupe"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Type de coupe <span class="text-danger">*</span></label>
                            <select class="form-select" name="type_coupe" id="type_coupe" required>
                                <option value="">Choisir...</option>
                                @foreach($types_coupe as $val => $lib)
                                    <option value="{{ $val }}">{{ $lib }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="error-type_coupe"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Exploitant <span class="text-danger">*</span></label>
                            <select class="form-select select2-modal" name="exploitant_id" id="exploitant_id" required>
                                <option value="">Sélectionner l'entreprise...</option>
                                @foreach($exploitants as $exp)
                                    <option value="{{ $exp->id }}">{{ $exp->nom_entreprise }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="error-exploitant_id"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Direction/Préfecture <span class="text-danger">*</span></label>
                            <select class="form-select select2-modal" name="direction_id" id="direction_id" required>
                                <option value="">Choisir la préfecture...</option>
                                @foreach($directions as $dir)
                                    <option value="{{ $dir->id }}">{{ $dir->nom_prefecture }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="error-direction_id"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Superficie (Ha)</label>
                            <input type="number" step="0.01" class="form-control" name="superficie" id="superficie">
                            <div class="invalid-feedback" id="error-superficie"></div>
                        </div>
                    </div>

                    {{-- Navigation par Onglets --}}
                    <ul class="nav nav-tabs" id="coupeTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="essences-tab" data-bs-toggle="tab" data-bs-target="#essences" type="button" role="tab">
                                <i class="fa-solid fa-tree me-2"></i>Essences & Pieds
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="sciages-tab" data-bs-toggle="tab" data-bs-target="#sciages" type="button" role="tab">
                                <i class="fa-solid fa-layer-group me-2"></i>Produits de Sciage
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="coupeTabContent">
                        {{-- Onglet 1: Essences --}}
                        <div class="tab-pane fade show active" id="essences" role="tabpanel">
                            <div class="section-header">Détails des prélèvements (Optionnel pour Rase/Défrichage)</div>
                            <div id="essence-container"></div>
                            <button type="button" class="btn btn-outline-primary btn-sm mt-3" onclick="addEssenceRow()">
                                <i class="fa-solid fa-plus me-1"></i>Ajouter une essence
                            </button>
                        </div>

                        {{-- Onglet 2: Sciages --}}
                        <div class="tab-pane fade" id="sciages" role="tabpanel">
                            <div class="section-header">Transformation en produits finis</div>
                            <div id="sciage-container"></div>
                            <button type="button" class="btn btn-outline-info btn-sm mt-3" onclick="addSciageRow()">
                                <i class="fa-solid fa-plus me-1"></i>Ajouter un produit
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal-footer total-footer d-flex justify-content-between">
                    <div class="text-primary small">
                        Total Pieds: <span id="grand-total-pieds">0</span> | Volume Global: <span id="grand-total-vol">0</span> m³
                    </div>
                    <div>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm" id="btn-save">Enregistrer le dossier</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>