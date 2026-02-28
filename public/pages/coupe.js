let essenceCount = 0;
let sciageCount = 0;

$(document).ready(function() {
    $('.select2-filter').select2({ theme: 'bootstrap-5' });
    $('.select2-modal').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal-coupe') });
    
    $('#table-coupes').DataTable({ 
        language: { url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json" },
        order: [],
        pageLength: 25
    });
});

// --- DYNAMIQUE ESSENCES ---
function addEssenceRow(data = null) {
    const id = essenceCount++;
    let options = '<option value="">Choisir essence...</option>';
    
    window.CoupeConfig.listEssences.forEach(e => {
        options += `<option value="${e.id}" ${data && data.essence_id == e.id ? 'selected' : ''}>${e.libelle}</option>`;
    });

    const html = `
        <div class="row g-2 item-row align-items-end mb-2" id="essence-row-${id}">
            <div class="col-md-6">
                <label class="small text-muted mb-1">Essence</label>
                <select name="details[${id}][essence_id]" class="form-select select2-essence">${options}</select>
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-3">
                <label class="small text-muted mb-1">Nombre Pieds</label>
                <input type="number" name="details[${id}][nombre_pied]" class="form-control input-pieds text-center fw-bold" 
                       value="${data ? data.nombre_pied : ''}" oninput="calculateTotals()">
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-2">
                <label class="small text-muted mb-1">Volume (m³)</label>
                <input type="number" step="0.001" name="details[${id}][volume]" class="form-control input-vol text-center" 
                       value="${data ? data.volume : ''}" oninput="calculateTotals()">
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-1 text-center pb-1">
                <button type="button" class="btn btn-sm btn-link text-danger" onclick="$('#essence-row-${id}').remove(); calculateTotals();">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </div>
        </div>`;
    $('#essence-container').append(html);
    $('.select2-essence').last().select2({ theme: 'bootstrap-5', dropdownParent: $('#modal-coupe') });
    calculateTotals();
}

function addSciageRow(data = null) {
    const id = sciageCount++;
    let options = '<option value="">Sélectionner produit...</option>';
    
    window.CoupeConfig.listProduits.forEach(p => {
        options += `<option value="${p.id}" ${data && data.produit_id == p.id ? 'selected' : ''}>${p.nom_produit}</option>`;
    });

    const html = `
        <div class="row g-2 item-row align-items-end mb-2" id="sciage-row-${id}">
            <div class="col-md-7">
                <label class="small text-muted mb-1">Produit obtenu</label>
                <select name="sciages[${id}][produit_id]" class="form-select select2-sciage">${options}</select>
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-4">
                <label class="small text-muted mb-1">Quantité</label>
                <input type="number" step="0.01" name="sciages[${id}][quantite]" class="form-control text-center" 
                       value="${data ? data.quantite_initiale : ''}">
                <div class="invalid-feedback"></div>
            </div>
            <div class="col-md-1 text-center pb-1">
                <button type="button" class="btn btn-sm btn-link text-danger" onclick="$('#sciage-row-${id}').remove();">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </div>
        </div>`;
    $('#sciage-container').append(html);
    $('.select2-sciage').last().select2({ theme: 'bootstrap-5', dropdownParent: $('#modal-coupe') });
}

function calculateTotals() {
    let totalP = 0, totalV = 0;
    $('.input-pieds').each(function() { totalP += parseFloat($(this).val()) || 0; });
    $('.input-vol').each(function() { totalV += parseFloat($(this).val()) || 0; });
    $('#grand-total-pieds').text(totalP.toLocaleString());
    $('#grand-total-vol').text(totalV.toFixed(2));
}

function resetValidation() {
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('').hide();
    $('.nav-link').removeClass('text-danger fw-bold'); // Reset style onglets
}

function openCreateModal() {
    resetValidation();
    $('#form-coupe')[0].reset();
    $('#coupe_id').val('');
    $('.select2-modal').val('').trigger('change');
    $('#essence-container, #sciage-container').empty();
    $('#essences-tab').tab('show');
    addEssenceRow();
    $('#modal-title').text('Nouvelle Saisie de Coupe Forestière');
    $('#modal-coupe').modal('show');
}

// --- ENVOI FORMULAIRE ---
$('#form-coupe').on('submit', function(e) {
    e.preventDefault();
    resetValidation();

    const $btn = $(this).find('button[type="submit"]');
    const originalText = $btn.html();
    
    // UI : Désactiver le bouton pendant l'envoi
    $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Envoi...');

    const id = $('#coupe_id').val();
    const url = id ? `${window.CoupeConfig.routes.base}/${id}` : window.CoupeConfig.routes.base;
    
    $.ajax({
        url: url,
        method: id ? 'PUT' : 'POST',
        data: $(this).serialize(),
        headers: { 'X-CSRF-TOKEN': window.CoupeConfig.csrf },
        success: function(res) { 
            Swal.fire('Succès', res.message || 'Opération réussie', 'success').then(() => location.reload()); 
        },
        error: function(xhr) {
            $btn.prop('disabled', false).html(originalText);
            
            if (xhr.status === 422) {
                const errors = xhr.responseJSON.errors;
                let firstErrorTabId = null;

                Object.keys(errors).forEach(key => {
                    // 1. Ciblage du champ (conversion points -> crochets)
                    let fieldName = key;
                    if (key.includes('.')) {
                        const parts = key.split('.');
                        fieldName = parts[0] + parts.slice(1).map(p => `[${p}]`).join('');
                    }

                    const $input = $(`[name="${fieldName}"]`);
                    $input.addClass('is-invalid');
                    
                    // 2. Affichage du message d'erreur
                    let $feedback = $(`#error-${key.replace(/\./g, '_')}`);
                    if ($feedback.length === 0) {
                        $feedback = $input.siblings('.invalid-feedback');
                    }
                    $feedback.text(errors[key][0]).show();

                    // 3. Identification de l'onglet contenant l'erreur
                    const tabPane = $input.closest('.tab-pane');
                    if (tabPane.length > 0) {
                        const tabId = tabPane.attr('id');
                        $(`.nav-link[data-bs-target="#${tabId}"], .nav-link[href="#${tabId}"]`)
                            .addClass('text-danger fw-bold');
                        
                        if (!firstErrorTabId) firstErrorTabId = tabId;
                    }
                });

                // Focus sur le premier onglet en erreur
                if (firstErrorTabId) $(`#${firstErrorTabId}-tab`).tab('show');

                Swal.fire('Attention', 'Certains champs sont invalides. Vérifiez les onglets en rouge.', 'warning');

            } else if (xhr.status === 500) {
                Swal.fire('Erreur Serveur', 'Une erreur interne est survenue (500).', 'error');
            } else {
                Swal.fire('Erreur', 'Impossible de contacter le serveur.', 'error');
            }
        }
    });
});

function editCoupe(id) {
    resetValidation();
    
    // Affichage d'un indicateur de chargement
    Swal.fire({
        title: 'Chargement...',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    // On s'assure que l'URL est correcte
    const url = `${window.CoupeConfig.routes.base}/${id}`;
    console.log("Tentative de récupération :", url);

    $.get(url, function(res) {
        Swal.close();
        console.log("Données reçues du serveur :", res);

        if (res.status === 'success' && res.data) {
            const c = res.data;

            // 1. Remplissage des champs de base
            $('#coupe_id').val(c.id);
            $('#num_reference').val(c.num_reference);
            $('#lieu_coupe').val(c.lieu_coupe);
            $('#superficie').val(c.superficie);
            $('#type_coupe').val(c.type_coupe).trigger('change');
            
            // Gestion de la date
            if (c.date_coupe) {
                // Si la date est un objet ou une string ISO, on ne garde que YYYY-MM-DD
                const dateOnly = c.date_coupe.split('T')[0];
                $('#date_coupe').val(dateOnly);
            }

            // 2. Sélection des listes (Select2)
            $('#direction_id').val(c.direction_id).trigger('change');
            $('#exploitant_id').val(c.exploitant_id).trigger('change');

            // 3. Reconstruction des lignes dynamiques
            $('#essence-container, #sciage-container').empty();

            // Remplissage des essences (nom de la relation : detail_coupes)
            const details = c.detail_coupes || []; 
            if (details.length > 0) {
                details.forEach(item => {
                    addEssenceRow({
                        essence_id: item.essence_id,
                        nombre_pied: item.nombre_pied,
                        volume: item.volume
                    });
                });
            } else {
                addEssenceRow(); // Une ligne vide par défaut
            }

            // Remplissage des sciages (nom de la relation : produit_scillages)
            const sciages = c.produit_scillages || [];
            if (sciages.length > 0) {
                sciages.forEach(item => {
                    addSciageRow({
                        produit_id: item.produit_id,
                        quantite: item.quantite_initiale // Attention au nom de colonne DB
                    });
                });
            }

            // 4. Finalisation
            calculateTotals();
            $('#modal-title').text('Modification du dossier : ' + c.num_reference);
            $('#modal-coupe').modal('show');
            $('#essences-tab').tab('show');

        } else {
            Swal.fire('Erreur', 'Impossible de charger les données du dossier.', 'error');
        }
    }).fail(function(xhr) {
        Swal.close();
        console.error("Erreur AJAX :", xhr);
        Swal.fire('Erreur', 'Erreur serveur lors de la récupération des données.', 'error');
    });
}


/**
 * Supprime un dossier de coupe forestière
 * @param {number} id - L'identifiant de la coupe
 */
function deleteCoupe(id) {
    Swal.fire({
        title: 'Êtes-vous sûr ?',
        text: "Cette action supprimera définitivement le dossier et ses données liées (essences, sciages).",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '<i class="fa-solid fa-trash"></i> Oui, supprimer !',
        cancelButtonText: 'Annuler',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Affichage d'un indicateur de chargement pendant la suppression
            Swal.fire({
                title: 'Suppression en cours...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            $.ajax({
                url: `${window.CoupeConfig.routes.base}/${id}`,
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': window.CoupeConfig.csrf
                },
                success: function(res) {
                    Swal.fire(
                        'Supprimé !',
                        res.message || 'Le dossier a été supprimé avec succès.',
                        'success'
                    ).then(() => {
                        // Option 1 : Rechargement de la page (simple)
                        location.reload();
                        
                        // Option 2 : Si vous utilisez DataTables sans recharger la page
                        // $('#table-coupes').DataTable().row($(`button[onclick="deleteCoupe(${id})"]`).parents('tr')).remove().draw();
                    });
                },
                error: function(xhr) {
                    let errorMsg = "Une erreur est survenue lors de la suppression.";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    
                    Swal.fire(
                        'Erreur',
                        errorMsg,
                        'error'
                    );
                }
            });
        }
    });
}