<nav>
    <div class="container">
        @guest
        <ul class="{{ Voyager::image(setting('site.logo')) ? 'has-image' : '' }} d-none d-md-block">
            @if(Voyager::image(setting('site.logo')))
            <a href="{{ route('index') }}">
                <li>
                    <img class="nav-img" src="{{ Voyager::image(setting('site.logo')) }}" alt="">
                </li>
            </a>
            @else
            <li>
                <a href="{{ route('index') }}">{{ setting('site.title', 'Körkortsporten') }}</a>
            </li>
            @endif
            <li>
                <a href="{{ route('index') }}">Hem</a>
            </li>
            <li class="nav-right">
                <a href="{{ route('buy') }}">Köp / Aktivera</a>
            </li>
            <li class="nav-right">
                <a href="{{ route('login') }}">Logga In</a>
            </li>
            <li class="">
                <a href="{{ route('demo.index') }}">Demo</a>
            </li>
            <li>
                <a href="{{ route('contact') }}">Kontakt</a>
            </li>
        </ul>

        <!-- MOBILE -->
        <ul class="d-sm-block d-md-none">
            <li v-on:click="menu1 = !menu1" class="nav-right">
                <feather-menu class="icon"></feather-menu>
            </li>
            @if(Voyager::image(setting('site.logo')))
            <a href="{{ route('index') }}">
                <li>
                    <img class="nav-img-small" src="{{ Voyager::image(setting('site.logo')) }}" alt="">
                </li>
            </a>
            @else
            <li>
                <a href="{{ route('index') }}">{{ setting('site.title', 'Körkortsporten') }}</a>
            </li>
            @endif
            <div v-if="menu1" id="mobile-nav" class="mobile-nav">
                <li>
                    <a href="{{ route('index') }}">Hem</a>
                </li>
                <li>
                    <a href="{{ route('demo.index') }}">Demo</a>
                </li>
                <li>
                    <a href="{{ route('contact') }}">Kontakt</a>
                </li>
                <li>
                    <a href="{{ route('login') }}">Logga In</a>
                </li>
                <li>
                    <a href="{{ route('login') }}">Köp / Aktivera</a>
                </li>
            </div>
        </ul>

        @else
        <!-- Logged In -->
        <ul class="{{ Voyager::image(setting('site.logo')) ? 'has-image' : '' }} d-none d-md-block">
            @if(Voyager::image(setting('site.logo')))
                <a href="{{ route('index') }}">
                    <li>
                        <img class="nav-img" src="{{ Voyager::image(setting('site.logo')) }}" alt="">
                    </li>
                </a>
            @else
                <li>
                    <a href="{{ route('index') }}">{{ setting('site.title', 'Körkortsporten') }}</a>
                </li>
            @endif
            <li>
                <a href="{{ route('quiz.index') }}">Teoritester</a>
            </li>
            <li>
                <a href="{{ route('result.index') }}">Resultat</a>
            </li>
            <li class="nav-right">
                <a href="{{ route('account.index') }}">{{ Auth::user()->email }} <feather-user class="user-icon"></feather-user></a>
            </li>
            <li class="nav-right">
                <a href="{{ route('contact') }}">Kontakt</a>
            </li>
        </ul>
        <!-- Mobile Logged In -->
        <ul class="d-sm-block d-md-none">
            <li v-on:click="menu2 = !menu2" class="nav-right">
                <feather-menu class="icon"></feather-menu>
            </li>
            @if(Voyager::image(setting('site.logo')))
            <a href="{{ route('index') }}">
                <li>
                    <img class="nav-img-small" src="{{ Voyager::image(setting('site.logo')) }}" alt="">
                </li>
            </a>
            @else
            <li>
                <a href="{{ route('index') }}">{{ setting('site.title', 'Körkortsporten') }}</a>
            </li>
            @endif
            <div v-if="menu2" id="mobile-nav" class="mobile-nav">
                <li>
                    <a href="{{ route('index') }}">Hem</a>
                </li>
                <li>
                    <a href="{{ route('quiz.index') }}">Teoritester</a>
                </li>
                <li>
                    <a href="{{ route('result.index') }}">Resultat</a>
                </li>
                <li>
                    <a href="{{ route('account.index') }}">Konto</a>
                </li>
                <li>
                    <a href="{{ route('contact') }}">Kontakt</a>
                </li>
            </div>
        </ul>
        @endguest
    </div>
</nav>