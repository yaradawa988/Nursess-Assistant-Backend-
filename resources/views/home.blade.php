@extends('layouts.app')

@section('content')
<style>
  
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #e3f2fd, #bbdefb, #90caf9);
        background-attachment: fixed;
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }

  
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


    .fade-in {
        animation: fadeIn 1.2s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .dashboard-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-top: 130px;
    }

    .dashboard-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        padding: 40px;
        max-width: 700px;
        width: 100%;
        text-align: center;
        transition: all 0.4s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
    }

    .dashboard-card h3 {
        color: #0d6efd;
        font-weight: 600;
        font-size: 28px;
        margin-bottom: 10px;
    }

    .dashboard-card p {
        color: #555;
        margin-bottom: 30px;
    }

    .custom-btn {
        display: block;
        width: 100%;
        background: linear-gradient(45deg, #0d6efd, #00bcd4);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 12px 0;
        margin: 10px 0;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .custom-btn:hover {
        transform: translateY(-3px);
        background: linear-gradient(45deg, #00bcd4, #0d6efd);
        box-shadow: 0 8px 18px rgba(13, 110, 253, 0.3);
    }

    .alert {
        text-align: center;
        max-width: 700px;
        margin: 20px auto;
    }

    .welcome-text {
        color: #0d47a1;
        font-weight: 600;
        text-align: center;
        margin-top: 20px;
        font-size: 30px;
        letter-spacing: 1px;
    }

    @media (max-width: 768px) {
        .dashboard-card {
            padding: 25px;
        }

        .custom-btn {
            font-size: 15px;
        }
    }
</style>


<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}">
            <i class="bi bi-speedometer2"></i> Admin Dashboard
        </a>

        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item"><a class="nav-link" href="{{ url('/users') }}">Patients</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/doctors') }}">Doctors</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/nurses') }}">Nurses</a></li>
                <li class="nav-item ms-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>


<div class="dashboard-container fade-in">
    <h1 class="welcome-text">Welcome, Admin 👋</h1>

    @if (session('status'))
        <div class="alert alert-success fade-in">{{ session('status') }}</div>
    @endif

    @if (session('message'))
        <div class="alert alert-success alert-dismissible fade show fade-in" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="dashboard-card fade-in">
        <h3>Dashboard Management</h3>
        <p>Select a section below to manage system data efficiently.</p>

        <a href="{{ url('/users') }}">
            <button class="custom-btn">👥 Manage Patients</button>
        </a>
        <a href="{{ url('/doctors') }}">
            <button class="custom-btn">🩺 Manage Doctors</button>
        </a>
        <a href="{{ url('/nurses') }}">
            <button class="custom-btn">💉 Manage Nurses</button>
        </a>
    </div>
</div>
@endsection
