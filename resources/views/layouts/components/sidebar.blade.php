<div class="sidebar sidebar-horizontal" id="horizontal-menu">
    <div id="sidebar-menu-3" class="sidebar-menu">
        <div class="main-menu">
            <ul class="nav-menu">

                {{-- Tableau de Bord --}}
                <li class="{{ request()->routeIs('dashboard') ? 'active-menu' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="ti ti-dashboard fs-16 me-2"></i>
                        <span>TABLEAU DE BORD</span>
                    </a>
                </li>

                {{-- Partenaires --}}
                <li class="{{ request()->routeIs('exploitants.*') ? 'active-menu' : '' }}">
                    <a href="{{ route('exploitants.index') }}">
                        <i class="ti ti-users fs-16 me-2"></i>
                        <span>EXPLOITANTS</span>
                    </a>
                </li>

                {{-- Flux de Bois (Entrées) --}}
                @php 
                    $fluxActive = request()->routeIs(['coupes.*', 'importations.*', 'produit-scillages.*']); 
                @endphp
                <li class="submenu {{ $fluxActive ? 'active-menu' : '' }}">
                    <a href="javascript:void(0);">
                        <i class="ti ti-input-search fs-16 me-2"></i>
                        <span>FLUX DE BOIS</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        <li class="{{ request()->routeIs('coupes.*') ? 'active' : '' }}">
                            <a href="{{ route('coupes.index') }}"><span>COUPES LOCALES</span></a>
                        </li>
                        <li class="{{ request()->routeIs('importations.*') ? 'active' : '' }}">
                            <a href="{{ route('importations.index') }}"><span>IMPORTATIONS</span></a>
                        </li>
                        
                    </ul>
                </li>

                {{-- Réglementation (Sorties) --}}
                <li class="{{ request()->routeIs('autorisations.*') ? 'active-menu' : '' }}">
                    <a href="{{ route('autorisations.index') }}">
                        <i class="ti ti-file-certificate fs-16 me-2"></i>
                        <span>AUTORISATIONS</span>
                    </a>
                </li>

                {{-- Référentiels Techniques --}}
                @php 
                    $referentielActive = request()->routeIs(['essences.*', 'type-produits.*', 'produits.*']); 
                @endphp
                <li class="submenu {{ $referentielActive ? 'active-menu' : '' }}">
                    <a href="javascript:void(0);">
                        <i class="ti ti-database fs-16 me-2"></i>
                        <span>RÉFÉRENTIELS</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        <li class="{{ request()->routeIs('essences.*') ? 'active' : '' }}">
                            <a href="{{ route('essences.index') }}"><span>ESSENCES </span></a>
                        </li>
                        <li class="{{ request()->routeIs('type-produits.*') ? 'active' : '' }}">
                            <a href="{{ route('type-produits.index') }}"><span>TYPES DE PRODUITS</span></a>
                        </li>
                        <li class="{{ request()->routeIs('produits.*') ? 'active' : '' }}">
                            <a href="{{ route('produits.index') }}"><span>CATALOGUE PRODUITS</span></a>
                        </li>

                        <li class="{{ request()->routeIs('directions.*') ? 'active' : '' }}">
                            <a href="{{ route('directions.index') }}"><span>DIRECTIONS </span></a>
                        </li>
                    </ul>
                </li>

                {{-- Statistiques --}}
                @php 
                    $statsActive = request()->routeIs(['reportings.*']); 
                @endphp
                <li class="submenu {{ $statsActive ? 'active-menu' : '' }}">
                    <a href="javascript:void(0);">
                        <i class="ti ti-chart-pie fs-16 me-2"></i>
                        <span>REPORTINGS</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        <li class="{{ request()->routeIs('reportings.approvisionnement') ? 'active' : '' }}">
                            <a href="{{ route('reportings.approvisionnement') }}"><span>BILAN APPROVISIONNEMENT</span></a>
                        </li>
                        <li class="{{ request()->routeIs('reportings.essences') ? 'active' : '' }}">
                            <a href="{{ route('reportings.essences') }}"><span>STATISTIQUES ESSENCES</span></a>
                        </li>
                        <li class="{{ request()->routeIs('reportings.exploitants') ? 'active' : '' }}">
                            <a href="{{ route('reportings.exploitants') }}"><span>ACTIVITÉ EXPLOITANTS</span></a>
                        </li>

                        
                    </ul>
                </li>

               
            </ul>
        </div>
    </div>
</div>