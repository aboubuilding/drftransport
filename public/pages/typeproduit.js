$(document).ready(function() {
    
    // Initialisation DataTable
    var table = $('#table-type-produits').DataTable({
        "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json" },
        "pageLength": 10,
        "dom": 'tpi',
        "ordering": true,
        "columnDefs": [{ "orderable": false, "targets": 2 }] // Actions en dernière colonne
    });

    // Recherche personnalisée
    $('#custom-search').on('keyup', function() { table.search(this.value).draw(); });
    $('#btn-reset-filters').on('click', function() { 
        $('#custom-search').val(''); 
        table.search('').draw(); 
    });

    /**
     * GESTION DU MODAL (Focus et Reset)
     */
    $('#modal-type-produit').on('shown.bs.modal', function () {
        $('#libelle').trigger('focus'); // Focus auto sur le premier champ
    });

    $('#modal-type-produit').on('hidden.bs.modal', function () {
        resetForm(); // Nettoyage complet à la fermeture
    });

    /**
     * SAUVEGARDE (Create / Update)
     */
    $('#form-type-produit').on('submit', function(e) {
        e.preventDefault();
        
        let btn = $('#btn-save');
        let originalText = btn.html();
        
        btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Traitement...');
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        let id = $('#type_produit_id').val();
        let url = id ? `/type-produits/${id}` : `/type-produits`;
        
        $.ajax({
            url: url,
            method: id ? 'PUT' : 'POST',
            data: $(this).serialize(),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                let successMsg = response.message || (id ? 'Informations mises à jour !' : 'Nouveau type de produit enregistré !');
                toastr.success(successMsg);
                $('#modal-type-produit').modal('hide');
                setTimeout(() => { location.reload(); }, 1500);
            },
            error: function(xhr) {
                btn.prop('disabled', false).html(originalText);

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    toastr.warning("Certains champs sont mal renseignés.");
                    $.each(errors, function(key, value) {
                        $(`#${key}`).addClass('is-invalid'); 
                        $(`#err-${key}`).text(value[0]);    
                    });
                } else {
                    let errorMsg = xhr.responseJSON?.message || "Une erreur serveur est survenue.";
                    toastr.error(errorMsg);
                }
            }
        });
    });

    /**
     * SUPPRESSION
     */
    $(document).on('click', '.btn-delete', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Supprimer ce type de produit ?',
            text: "Cette action est irréversible.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Oui, Supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/type-produits/${id}`,
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function() { 
                        toastr.success('Type de produit supprimé.');
                        location.reload(); 
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || "Erreur lors de la suppression.");
                    }
                });
            }
        });
    });
});

function editTypeProduit(id) {
    $.get(`/type-produits/${id}`, function(res) {
        let d = res.data;
        $('#type_produit_id').val(d.id);
        $('#libelle').val(d.libelle);
        $('#description').val(d.description);
        $('#modal-title').html('<i class="fa-solid fa-pen-to-square me-2"></i>Modifier le type de produit');
        $('#modal-type-produit').modal('show');
    });
}

function resetForm() {
    $('#form-type-produit')[0].reset();
    $('#type_produit_id').val('');
    $('.form-control').removeClass('is-invalid');
    $('.invalid-feedback').text('');
    $('#modal-title').html('<i class="fa-solid fa-boxes-stacked me-2"></i>Nouveau type de produit');
}