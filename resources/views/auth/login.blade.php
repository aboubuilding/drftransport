<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
    <title>SGTF | Connexion - Ministère de l'Environnement</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('app/assets/img/favicon.png') }}" />
    <link rel="stylesheet" href="{{ asset('app/assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('app/assets/plugins/fontawesome/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('app/assets/plugins/tabler-icons/tabler-icons.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('app/assets/css/style.css') }}" />
    
    <style>
        /* Touche thématique forestière */
        .account-page {
            background: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), 
                        url('https://images.unsplash.com/photo-1441974231531-c6227db76b6e?ixlib=rb-1.2.1&auto=format&fit=crop&w=1351&q=80');
            background-size: cover;
            background-attachment: fixed;
        }
        .btn-primary { background-color: #2d5a27; border-color: #2d5a27; }
        .btn-primary:hover { background-color: #1e3d1a; border-color: #1e3d1a; }
        .text-warning { color: #8b4513 !important; } /* Marron bois */
    </style>
</head>
<body class="account-page">

<div class="main-wrapper">
   <div class="account-content">
    <div class="login-wrapper login-new">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 mx-auto">
                    <div class="login-content user-login">

                        <div class="login-logo text-center mb-3">
                            <img src="{{ asset('app/assets/img/armoirie.png') }}" alt="Armoiries" class="img-fluid" style="max-height: 120px;">
                            <h4 class="mt-3 fw-bold text-uppercase" style="color: #2d5a27;">SGTF</h4>
                            <p class="small text-muted">Système de Gestion de la Traçabilité Forestière</p>
                        </div>

                        <form action="{{ route('login') }}" method="POST" id="form-login">
                            @csrf
                            <div class="card shadow-lg border-0">
                                <div class="card-body p-4 p-md-5">

                                    <div class="login-userheading text-center mb-4">
                                        <h3><i class="ti ti-lock-access text-success"></i> PORTAIL AGENT</h3>
                                        <p class="text-muted">Accès sécurisé au suivi des exploitations</p>
                                    </div>

                                    @if($errors->any())
                                        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show" role="alert">
                                            <i class="ti ti-alert-circle me-2"></i> Identifiants incorrects.
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Nom d'utilisateur</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="ti ti-user-circle"></i></span>
                                            <input type="text" name="login_utilisateur" 
                                                   class="form-control @error('login_utilisateur') is-invalid @enderror" 
                                                   placeholder="votre.nom" value="{{ old('login_utilisateur') }}" required autofocus>
                                        </div>
                                        @error('login_utilisateur')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Mot de passe</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="ti ti-key"></i></span>
                                            <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                                            <span class="input-group-text bg-light"><i class="ti ti-eye-off toggle-password" style="cursor: pointer;"></i></span>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                            <label class="form-check-label small" for="remember">Rester connecté</label>
                                        </div>
                                        <a href="#" class="small text-decoration-none text-warning fw-bold">Besoin d'aide ?</a>
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary btn-lg shadow-sm" id="btn-login">
                                            <span class="spinner-border spinner-border-sm d-none" role="status" id="spinner"></span>
                                            <span id="btn-text"><i class="ti ti-shield-lock me-1"></i> SE CONNECTER</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="text-muted small">
                                &copy; {{ date('Y') }} <strong>Ministère de l'Environnement</strong><br>
                                République Togolaise
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script src="{{asset('app/assets/js/jquery-3.7.1.min.js')}}"></script>
<script src="{{ asset('app/assets/js/bootstrap.bundle.min.js') }}"></script>

<script>
    // Toggle visibilité mot de passe
    $(document).on('click', '.toggle-password', function() {
        $(this).toggleClass("ti-eye ti-eye-off");
        var input = $("#password");
        input.attr('type') === "password" ? input.attr('type', 'text') : input.attr('type', 'password');
    });

    // Animation au clic sur connexion
    $('#form-login').on('submit', function() {
        $('#btn-text').addClass('d-none');
        $('#spinner').removeClass('d-none');
        $('#btn-login').addClass('opacity-75').prop('disabled', true);
    });
</script>
</body>
</html>