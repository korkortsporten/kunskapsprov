<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/png" href="{{ '/storage/'.setting('site.logo') }}"/>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ setting('site.title', 'Körkortsporten') }} | @yield('title')</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" integrity="sha384-WskhaSGFgHYWDcbwN70/dfYBj47jz9qbsMId/iRN3ewGhXQFZCSftd1LZCfmhktB" crossorigin="anonymous">
    <!-- Scripts -->
    
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div id="app">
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
                </ul>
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
                            <a href="{{ route('login') }}">Logga In</a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}">Köp / Aktivera</a>
                        </li>
                    </div>
                </ul>

                @else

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
                </ul>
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
                    </div>
                </ul>
                @endguest
            </div>
        </nav>
        
        @hasSection('pageTitle')
            <header>
                <div class="container">
                    <h1>@yield('pageTitle')</h1>
                </div>
            </header>
        @endif

        @yield('hero')
        <div class="container">
            <div class="page">
                @yield('content') 
            </div>
        </div>
        @yield('belowContent')

        <footer>
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-4 col-12 text-left">
                        <h2 class="footer-name">Körkortsporten</h2>
                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-8 d-none d-sm-block">
                        <p class="footer-link"><a href="{{ route('legal') }}">Villkor</a></p>
                    </div>
                    <div class="col-12 d-sm-none text-left">
                        <br>
                        <p><a style="color: #696969; font-size: 1rem;" href="{{ route('legal') }}">Villkor</a></p>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js" integrity="sha384-smHYKdLADwkXOn1EmN1qk/HfnUcbVRZyYmZ4qpPea6sjB/pTJ0euyQp0Mk8ck+5T" crossorigin="anonymous"></script>
    @yield('javascript')
</body>
</html>
