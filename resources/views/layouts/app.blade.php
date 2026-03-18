<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/myCss.css') }}">
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
   <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"/>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.jpeg') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon.jpeg') }}">
<link rel="shortcut icon" href="{{ asset('favicon.jpeg') }}">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

 /* ==== Navbar ==== */
    .navbar-custom {
        background: linear-gradient(90deg, #0d6efd, #00bcd4);
        padding: 15px 40px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        position: fixed;
        width: 100%;
        top: 0;
        z-index: 1000;
    }

    .navbar-custom .navbar-brand {
        color: white;
        font-weight: 600;
        font-size: 22px;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .navbar-custom .navbar-brand i {
        font-size: 24px;
    }

    .navbar-custom .nav-link {
        color: white !important;
        margin: 0 10px;
        font-weight: 500;
        transition: 0.3s;
    }

    .navbar-custom .nav-link:hover {
        color: #e3f2fd !important;
        text-decoration: underline;
    }

    .navbar-custom .logout-btn {
        background: white;
        color: #0d6efd;
        font-weight: 600;
        border-radius: 8px;
        padding: 6px 14px;
        border: none;
        transition: 0.3s;
    }

    .navbar-custom .logout-btn:hover {
        background: #e3f2fd;
        color: #0d6efd;
    }
    </style>
   </head>
<body>
    <div id="app">
    <nav class="navbar navbar-expand-lg navbar-custom shadow-sm">
            <div class="container-fluid">
       
                <a class="navbar-brand d-flex align-items-center" href="{{ url('home') }}">
                   <i class="bi bi-speedometer2"></i> Admin Dashboard
                    
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    
                    <ul class="navbar-nav ms-auto">
                     
                         
                        <li class="nav-item">
        <a class="nav-link " style="nav-link hover:color: #48D1CC" href="{{url('/')}}">Home</a>
      </li>
      @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">login</a>
                                </li>
                            @endif
                    @else
                    <li class="nav-item">
        <a class="nav-link " style="nav-link hover:color: #48D1CC" href="{{ route('home') }}">dashboard</a>
      </li>
                   <li class="nav-item"><a class="nav-link" href="{{ url('/users') }}">Patients</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/doctors') }}">Doctors</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/nurses') }}">Nurses</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ url('profile') }}">Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('logout') }}"
                                        onclick="event.preventDefault();
                                                        document.getElementById('logout-form').submit();">
                                       logout
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-5">
            @yield('content')
        </main>
    </div>


    
    <div class=" p-4 bg-dark text-white text-center">
        <p>Copyright &copy; All rights reserved for us 2024</p>
        <div>
            <a href="https://www.google.com" target="_blank" class="text-white mx-2">
                <i class="fab fa-google"></i>
            </a>
            <a href="https://www.facebook.com" target="_blank" class="text-white mx-2">
                <i class="fab fa-facebook"></i>
            </a>
           
            <a href="https://www.instagram.com" target="_blank" class="text-white mx-2">
                            <i class="fab fa-instagram"></i>
            </a>
           
        </div>
    </div>
</body>
</html>