$(document).ready(function () {
    // Configuration globale de Toastr
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": true,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };

    $("#form-login").on("submit", function (e) {
        e.preventDefault();

        let form = $(this);
        let url = form.attr("action");
        let btn = $("#btn-login");
        let btnText = $("#btn-text");
        let spinner = $("#spinner");

        // UI : État de chargement
        btn.prop("disabled", true).addClass("opacity-75");
        btnText.addClass("d-none");
        spinner.removeClass("d-none");

        // Reset des erreurs visuelles
        $(".is-invalid").removeClass("is-invalid");

        $.ajax({
            url: url,
            type: "POST",
            data: form.serialize(),
            dataType: "json",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                // Notification de succès personnalisée
                toastr.success(
                    "Authentification réussie. Bienvenue sur le SGTF.", 
                    "Accès Autorisé"
                );
                
                // Redirection fluide
                setTimeout(function () {
                    window.location.href = response.redirect || "/dashboard";
                }, 1200);
            },
            error: function (xhr) {
                // UI : Réactiver le bouton
                btn.prop("disabled", false).removeClass("opacity-75");
                btnText.removeClass("d-none");
                spinner.addClass("d-none");

                if (xhr.status === 422) {
                    // Erreurs de validation Laravel
                    let errors = xhr.responseJSON.errors;
                    
                    if (errors.login_utilisateur) {
                        toastr.warning(errors.login_utilisateur[0], "Identifiant invalide");
                        $("input[name='login_utilisateur']").addClass("is-invalid");
                    }
                    
                    if (errors.password) {
                        toastr.warning("Le mot de passe est requis ou incorrect.", "Sécurité");
                        $("#password").addClass("is-invalid");
                    }
                } else if (xhr.status === 401) {
                    // Erreur d'authentification explicite
                    toastr.error("Identifiants de connexion incorrects.", "Échec de connexion");
                } else {
                    // Erreur technique (500, 419, etc.)
                    toastr.error(
                        "Le serveur ne répond pas. Vérifiez votre connexion internet.", 
                        "Erreur Système"
                    );
                }
            }
        });
    });
});