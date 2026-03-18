@extends('layouts.app')

@section('content')
    <style>
      
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('{{ asset('images/2147646651.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 105vh;
            margin: 0;
            position: relative;
            overflow-x: hidden;
        }

       
        .fade-in {
            animation: fadeIn 2s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .welcome-box {
            text-align: center;
            color: #222;
            background: rgba(255, 255, 255, 0.85);
            border-radius: 20px;
            padding: 40px;
            max-width: 600px;
            margin: 120px auto;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(6px);
            transition: transform 0.5s ease, box-shadow 0.5s ease;
        }

        .welcome-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .welcome-box h1 {
            font-weight: 600;
            font-size: 28px;
            margin-bottom: 10px;
            color: #0d6efd;
        }

        .welcome-box p {
            font-size: 17px;
            color: #333;
        }

        .footer {
            background: white;
            color: #000;
            padding: 50px 0;
            opacity: 0.95;
            margin-top: 100px;
            border-top: 1px solid #eee;
        }

        .footer__about h5 {
            display: inline-block;
            vertical-align: middle;
            margin-left: 10px;
            color: #0d6efd;
            font-weight: 600;
        }

        .footer__about__logo img {
            width: 50px;
            vertical-align: middle;
        }

        .footer__widget h6 {
            font-weight: 600;
            margin-bottom: 15px;
            color: #000;
        }

        .footer ul {
            list-style: none;
            padding: 0;
        }

        .footer ul li {
            margin-bottom: 8px;
            color: #444;
            font-size: 15px;
        }

        .social-icons a {
            font-size: 1.5rem;
            color: #0d6efd;
            margin-right: 15px;
            transition: transform 0.4s ease, color 0.4s ease;
        }

        .social-icons a:hover {
            color: #0056b3;
            transform: scale(1.2);
        }
    </style>

    <div class="container fade-in">
        <div class="welcome-box">
            <h1>Welcome, Admin 👋</h1>
            <p>Login now to access and manage your dashboard options efficiently.</p>
        </div>
    </div>

    <footer class="footer fade-in" id="myFooter">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-md-6 col-sm-6">
                    <div class="footer__about">
                        <div class="footer__about__logo">
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('favicon.jpeg') }}" alt="Logo">
                                <h5>Nurses Assistant</h5>
                            </a>
                        </div>
                        <h6>Contact Us</h6>
                        <ul>
                            <li>Phone: +*** *** ***</li>
                            <li>Email: nursesassistant@gmail.com</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6 col-sm-6 offset-lg-1">
                    <div class="footer__widget">
                        <h6>Follow Us</h6>
                        <div class="social-icons">
                            <a href="https://www.google.com" target="_blank"><i class="fab fa-google"></i></a>
                            <a href="https://www.instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="https://www.facebook.com" target="_blank"><i class="fab fa-facebook"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
@endsection
