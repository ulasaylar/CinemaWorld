    <header class="header">
        <nav class="navbar">
            <div class="container">
                <div class="nav-wrapper">
                    <a href="{{ route('index') }}" class="logo">
                        <i class="fas fa-film"></i>
                        <span>CinemaWorld</span>
                    </a>
                    
                    <ul class="nav-menu">
                        <li>
                           <a href="{{ route('index') }}"
                            class="{{ request()->routeIs('index') ? 'active' : '' }}">
                            Ana Sayfa
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('halls') }}"
                            class="{{ request()->routeIs('halls') ? 'active' : '' }}">
                            Vizyondakiler
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('movies') }}"
                            class="{{ request()->routeIs('movies') ? 'active' : '' }}">
                            Filmler
                            </a>

                        </li>
                        <li>
                            <a href="{{ route('forum') }}"
                            class="{{ request()->routeIs('forum') ? 'active' : '' }}">
                            Forum
                            </a>

                        </li>

                        @auth
                            <li>
                                <a href="{{ route('mylist') }}"
                                class="{{ request()->routeIs('mylist') ? 'active' : '' }}">
                                Listelerim
                                </a>
                            </li>
                        @else
                        @endauth
                    </ul>
                    
                    <div class="nav-actions">
                        @auth
                            <a href="{{ route('profile') }}" class="search-btn"><i class="fas fa-user"></i></a>
                        @else
                        @endauth

                        @auth
                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-primary">Çıkış Yap</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary">Giriş Yap</a>
                        @endauth
                    </div>
                    
                    <button class="mobile-menu-btn">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </nav>
    </header>