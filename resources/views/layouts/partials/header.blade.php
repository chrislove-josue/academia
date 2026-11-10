  <!--==========================
    Header
  ============================-->
  <header id="header">
      <div class="container-fluid">

          <div id="logo" class="pull-left">
              <a href="{{ route('root_accueil_site') }}">
                  <img src="{{ asset('img/logo1.png') }}" style="width:150px;" alt="TDS TRAINING" title="" />
              </a>
          </div>

          <nav id="nav-menu-container">
              <ul class="nav-menu">
                  <li class=""><a href="{{ route('root_accueil_site') }}">Acceuil</a></li>
                  <li class=""><a href="{{ route('root_formations') }}">Formations</a></li>
                  <li class=""><a href="{{ route('root_index_session_ouverte') }}">Actualité</a></li>
                  <li class=""><a href="https://technodatasolutions.bj">TDS</a></li>
                  <li class=""><a href="{{ route('root_contact') }}">Contact</a></li>
                  {{-- @auth
                    <li class=""> <a href="{{ route('root_deconnexion') }}">Déconnexion</a></li>
                @else
                    <li class=""> <a href="{{ route('login') }}">Connexion</a></li>
                @endauth --}}

              </ul>
          </nav>
      </div>
  </header>
