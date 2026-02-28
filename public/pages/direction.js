$(document).ready(function() {
    
    // Initialisation DataTable
    var table = $('#table-directions').DataTable({
        "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json" },
        "pageLength": 10,
        "dom": 'tpi',
        "ordering": true,
        "columnDefs": [{ "orderable": false, "targets": 2 }]
    });

    // Recherche personnalisée
    $('#custom-search').on('keyup', function() { 
        table.search(this.value).draw(); 
    });

    $('#btn-reset-filters').on('click', function() { 
        $('#custom-search').val(''); 
        table.search('').draw(); 
    });

    /**
     * GESTION DU MODAL
     */
    $('#modal-direction').on('shown.bs.modal', function () {
        $('#nom_prefecture').trigger('focus');
    });

    $('#modal-direction').on('hidden.bs.modal', function () {
        resetForm();
    });

    /**
     * CREATE / UPDATE
     */
    $('#form-direction').on('submit', function(e) {
        e.preventDefault();
        
        let btn = $('#btn-save');
        let originalText = btn.html();
        
        btn.prop('disabled', true)
           .html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Traitement...');
        
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        let id = $('#direction_id').val();
        let url = id ? `/directions/${id}` : `/directions`;
        
        $.ajax({
            url: url,
            method: id ? 'PUT' : 'POST',
            data: $(this).serialize(),
            headers: { 
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
            },
            success: function(response) {

                let successMsg = response.message || 
                    (id ? 'Direction mise à jour avec succès !' : 'Nouvelle Direction enregistrée !');

                toastr.success(successMsg);

                $('#modal-direction').modal('hide');

                setTimeout(() => { location.reload(); }, 1200);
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

                    let errorMsg = xhr.responseJSON?.message || 
                        "Une erreur serveur est survenue.";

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
            title: 'Supprimer cette Direction ?',
            text: "Cette action est irréversible.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Oui, Supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: `/directions/${id}`,
                    method: 'DELETE',
                    headers: { 
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
                    },
                    success: function() { 
                        toastr.success('Direction supprimée.');
                        location.reload(); 
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 
                            "Erreur lors de la suppression.");
                    }
                });
            }
        });
    });
});


/**
 * EDIT
 */
function editDirection(id) {

    $.get(`/directions/${id}`, function(res) {

        let d = res.data;

        $('#direction_id').val(d.id);
        $('#nom_prefecture').val(d.nom_prefecture);
        $('#nom_dp').val(d.nom_dp);

        $('#modal-title')
            .html('<i class="fa-solid fa-pen-to-square me-2"></i>Modifier la Direction');

        $('#modal-direction').modal('show');
    });
}


/**
 * RESET FORM
 */
function resetForm() {

    $('#form-direction')[0].reset();

    $('#direction_id').val('');

    $('.form-control').removeClass('is-invalid');
    $('.invalid-feedback').text('');

    $('#modal-title')
        .html('<i class="fa-solid fa-building me-2"></i>Nouvelle Direction');
}