<div class="header" style="background-color: #006a4e; color: #FFFFFF;">
    <div class="main-header d-flex align-items-center justify-content-between">

        <div class="header-left active d-flex align-items-center">
            <img src="{{ asset('app/assets/img/armoirie.png') }}" alt="Armoirie Togo"
                 style="height:40px; margin-right:10px;">

            <a href="{{ route('dashboard') }}" class="logo logo-normal me-2 text-decoration-none">
                <span class="fs-4 fw-bold"
                      style="font-family: 'Kumbh Sans', sans-serif; color: #FFFFFF;">
                    GES AUTORISATIONS | DRF
                </span>
            </a>
        </div>

        <a id="mobile_btn" class="mobile_btn" href="#sidebar">
            <span class="bar-icon">
                <span></span><span></span><span></span>
            </span>
        </a>

        <ul class="nav user-menu">

            <li class="nav-item nav-searchinputs">
                <div class="top-nav-search">
                    <a href="javascript:void(0);" class="responsive-search">
                        <i class="fa fa-search"></i>
                    </a>
                </div>
            </li>

            <li class="nav-item dropdown pos-nav">
                <a href="#" class="btn btn-light btn-md d-inline-flex align-items-center text-dark fw-bold dropdown-toggle" 
                   id="directionDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="ti ti-sitemap me-1"></i> DIRECTIONS
                </a>
                <ul class="dropdown-menu" aria-labelledby="directionDropdown">
                    <li><a class="dropdown-item" href="{{ route('directions.index') }}">Toutes les directions</a></li>
                </ul>
            </li>

            <li class="nav-item nav-item-box">
                <a href="javascript:void(0);" id="btnFullscreen"><i class="ti ti-maximize"></i></a>
            </li>

            <li class="nav-item dropdown nav-item-box">
                <a href="javascript:void(0);" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                    <i class="ti ti-bell"></i>
                    @if(isset($recent_autorisations) && $recent_autorisations->count() > 0)
                        <span class="badge rounded-pill bg-danger" style="font-size: 10px;">{{ $recent_autorisations->count() }}</span>
                    @endif
                </a>
                <div class="dropdown-menu notifications">
                    <div class="topnav-dropdown-header d-flex justify-content-between align-items-center">
                        <h5 class="notification-title">Suivi des Autorisations</h5>
                        <a href="javascript:void(0)" class="clear-noti text-primary small">Tout marquer comme lu</a>
                    </div>
                    <div class="noti-content">
                        <ul class="notification-list">
                            @forelse($recent_autorisations ?? [] as $notif)
                                <li class="notification-message">
                                    <a href="{{ route('autorisations.show', $notif->id) }}">
                                        <div class="media d-flex p-2 border-bottom">
                                            <span class="avatar flex-shrink-0 bg-success-light me-2">
                                                <i class="ti ti-file-check text-success fs-4"></i>
                                            </span>
                                            <div class="media-body flex-grow-1">
                                                <p class="noti-details mb-0" style="font-size: 13px; color: #333;">
                                                    <span class="fw-bold">Nouvelle autorisation</span> délivrée pour 
                                                    <strong>{{ $notif->exploitant->nom_entreprise ?? 'Exploitant' }}</strong>
                                                </p>
                                                <p class="noti-time mb-0">
                                                    <small class="text-muted"><i class="ti ti-clock"></i> {{ $notif->created_at->diffForHumans() }}</small>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            @empty
                                <li class="notification-message p-4 text-center">
                                    <i class="ti ti-bell-off fs-1 text-muted d-block mb-2"></i>
                                    <p class="mb-0 text-muted small">Aucune autorisation récente</p>
                                </li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="topnav-dropdown-footer text-center p-2">
                        <a href="{{ route('autorisations.index') }}" class="text-primary fw-bold small">Voir tout le registre</a>
                    </div>
                </div>
            </li>

            <li class="nav-item dropdown has-arrow main-drop profile-nav">
                <a href="javascript:void(0);" class="nav-link userset" data-bs-toggle="dropdown">
                    <span class="user-info p-0">
                        <img src="{{ asset('app/assets/img/profiles/avator1.jpg') }}"
                             alt="Img" class="img-fluid rounded-circle" style="height:35px; border: 2px solid #fff;">
                    </span>
                </a>
                <div class="dropdown-menu menu-drop-user shadow border-0">
                    <div class="profileset d-flex align-items-center p-3 border-bottom">
                        <img src="{{ asset('app/assets/img/profiles/avator1.jpg') }}"
                             alt="Img" class="me-2 rounded-circle" style="height:45px;">
                        <div>
                            <h6 class="fw-bold mb-0">{{ Auth::user()->nom_prenom ?? 'Utilisateur' }}</h6>
                            <small class="badge bg-success-light text-success">
                                {{ Auth::user()->role == 1 ? 'Administrateur' : 'Agent Gestionnaire' }}
                            </small>
                        </div>
                    </div>
                    <a class="dropdown-item p-2" href="#"><i class="ti ti-user-circle me-2"></i>Mon profil</a>
                    <a class="dropdown-item p-2" href="#"><i class="ti ti-settings me-2"></i>Paramètres</a>
                    <a class="dropdown-item p-2" href="#"><i class="ti ti-settings me-2"></i>Utilisateurs</a>
                    <hr class="my-1">
                    
                    <a class="dropdown-item logout p-2 text-danger fw-bold" href="{{ route('logout') }}" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="ti ti-logout me-2"></i>Se déconnecter
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </li>
        </ul>

        <div class="dropdown mobile-user-menu">
            <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa fa-ellipsis-v"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="#">Mon profil</a>
                <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Se déconnecter</a>
            </div>
        </div>

    </div>
</div>