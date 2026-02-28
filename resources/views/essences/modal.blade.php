{{-- MODAL AJOUT / MODIFICATION ESSENCE --}}
<div class="modal fade" id="modal-essence" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modal-title">
                    <i class="fa-solid fa-tree me-2"></i>Formulaire Essence
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <form id="form-essence" novalidate>
                <input type="hidden" id="essence_id" name="id">
                
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 shadow-sm small py-2">
                        <i class="fa-solid fa-circle-info me-2"></i>Les champs marqués d'une étoile (<span class="text-danger">*</span>) sont obligatoires.
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Libellé <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-font small text-muted"></i></span>
                                <input type="text" class="form-control" name="libelle" id="libelle" 
                                       placeholder="Ex: Acajou" required>
                            </div>
                            <div class="invalid-feedback d-block mt-1" id="err-libelle" style="font-size: 0.75rem;">
                                {{-- Le message d'erreur apparaîtra ici --}}
                            </div>
                            <div class="form-text small">Nom de l'essence tel qu'utilisé dans le système.</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Description</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-align-left small text-muted"></i></span>
                                <input type="text" class="form-control" name="description" id="description" 
                                       placeholder="Ex: Bois dur tropical">
                            </div>
                            <div class="invalid-feedback d-block mt-1" id="err-description" style="font-size: 0.75rem;"></div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-0 px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark me-1"></i> Annuler
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm" id="btn-save">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Enregistrer l'essence
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>