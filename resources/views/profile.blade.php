@extends('layouts.app')

@section('content')

<div class="py-4"></div>

@if (session('status'))
    <div class="alert alert-success text-center fade-in">
        {{ session('status') }}
    </div>
@endif

@isset($message)
    <div class="alert alert-success alert-dismissible fade show text-center fade-in" role="alert">
        {{$message}}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endisset

<div class="profile-container fade-in">
    <div class="card profile-card mx-auto">
        <div class="card-body">
            <h3 class="text-center profile-title">👤 Profile Settings</h3>
            <p class="text-center text-muted mb-4">Update your personal information and secure your account.</p>
            
            <form action="{{ url('/users/'.$user->id) }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label custom-label">Full Name</label>
                    <input type="text" class="form-control form-control-sm custom-input" id="name" name="name" value="{{ $user->name }}" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label custom-label">Email Address</label>
                    <input type="email" class="form-control form-control-sm custom-input" id="email" name="email" value="{{ $user->email }}" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label custom-label">Current Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control form-control-sm custom-input" id="current_password" name="password" placeholder="Enter your current password">
                        <button type="button" id="show_password" class="btn btn-outline-secondary show-btn">Show</button>
                    </div>
                    @error('password')
                        <div class="small-alert">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="new_password" class="form-label custom-label">New Password</label>
                    <input type="password" class="form-control form-control-sm custom-input" id="new_password" name="new_password" placeholder="Enter your new password">
                    @error('new_password')
                        <div class="small-alert">{{ $message }}</div>
                    @enderror
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="custom-btn">💾 Update Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #e3f2fd, #bbdefb, #90caf9);
        background-attachment: fixed;
        min-height: 100vh;
        margin: 0;
        padding: 0;
    }

    .fade-in {
        animation: fadeIn 1.2s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }


    .profile-container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding-top: 60px;
    }

    .profile-card {
        background-color: rgba(255, 255, 255, 0.92);
        border-radius: 20px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.15);
        width: 100%;
        max-width: 700px;
        padding: 30px;
        transition: all 0.4s ease;
        backdrop-filter: blur(5px);
    }

    .profile-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.25);
    }

    .profile-title {
        color: #0d6efd;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .custom-label {
        font-weight: 600;
        color: #222;
    }

    .custom-input {
        border: 1px solid #ccc;
        border-radius: 8px;
        transition: all 0.3s ease;
        padding: 8px 12px;
    }

    .custom-input:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 5px rgba(13, 110, 253, 0.4);
    }

    
    .show-btn {
        background-color: #0d6efd;
        color: #fff;
        border: none;
        border-radius: 0 8px 8px 0;
        transition: background-color 0.3s ease;
    }

    .show-btn:hover {
        background-color: #0056b3;
    }

    .custom-btn {
        background: linear-gradient(45deg, #0d6efd, #00bcd4);
        color: #fff;
        border: none;
        padding: 10px 25px;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.4s ease;
        width: 50%;
    }

    .custom-btn:hover {
        background: linear-gradient(45deg, #00bcd4, #0d6efd);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    }

    .small-alert {
        font-size: 0.9rem;
        color: red;
        margin-top: 5px;
    }

    @media (max-width: 768px) {
        .profile-card {
            width: 90%;
            padding: 20px;
        }
        .custom-btn {
            width: 80%;
        }
    }
</style>

<script>
    const showBtn = document.getElementById('show_password');
    const oldPasswordInput = document.getElementById('current_password');

    showBtn.addEventListener('click', function() {
        if (oldPasswordInput.type === 'password') {
            oldPasswordInput.type = 'text';
            showBtn.textContent = 'Hide';
        } else {
            oldPasswordInput.type = 'password';
            showBtn.textContent = 'Show';
        }
    });
</script>

@endsection
