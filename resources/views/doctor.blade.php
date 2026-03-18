@extends('layouts.app')

@section('content')
<style>


    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #e3f2fd, #bbdefb, #90caf9);
        background-attachment: fixed;
        min-height: 100vh;
        margin: 0;
        padding: 0;
    }

    h5 {
        font-weight: 600;
        color: #0d6efd;
        text-align: center;
        font-size: 28px;
        margin-bottom: 25px;
        letter-spacing: 1px;
        animation: fadeInDown 1s ease-in-out;
    }

    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
        transition: all 0.4s ease;
        padding: 20px;
        text-align: center;
        border: none;
    }

    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(13, 110, 253, 0.2);
    }

    .card-title {
        color: #333;
        font-weight: 600;
        font-size: 18px;
    }

    .card h6 {
        color: #666;
        font-weight: 400;
        font-size: 15px;
        margin-bottom: 15px;
    }

    .custom-btn {
        width: 100%;
        padding: 10px;
        margin-top: 8px;
        font-size: 15px;
        font-weight: 600;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        background: linear-gradient(45deg, #0d6efd, #00bcd4);
        color: white;
        transition: all 0.3s ease;
        letter-spacing: 0.5px;
    }

    .custom-btn:hover {
        background: linear-gradient(45deg, #00bcd4, #0d6efd);
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(13, 110, 253, 0.3);
    }

    .delete-btn {
        background: linear-gradient(45deg, #e53935, #ef5350);
    }

    .delete-btn:hover {
        background: linear-gradient(45deg, #ef5350, #e53935);
    }

    .alert {
        text-align: center;
        max-width: 700px;
        margin: 20px auto;
    }

    .fade-in {
        animation: fadeIn 1.2s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .no-doctors-message {
        text-align: center;
        font-size: 18px;
        color: #555;
        margin-top: 50px;
    }

    .add-doctor-btn {
        display: block;
        margin: 0 auto 30px;
        width: 200px;
        text-align: center;
        font-size: 16px;
        font-weight: 600;
        background: linear-gradient(45deg, #4caf50, #81c784);
        color: white;
        border: none;
        border-radius: 25px;
        padding: 10px;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .add-doctor-btn:hover {
        background: linear-gradient(45deg, #81c784, #4caf50);
        box-shadow: 0 6px 16px rgba(76, 175, 80, 0.3);
        transform: translateY(-3px);
    }

</style>

<div class="container py-5 fade-in">
    <h5>👨‍⚕️ Doctors Management</h5>

    

    @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
    @endif
    
    @if (session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (isset($message))
        <div class="alert alert-info">{{ $message }}</div>
    @endif
    
    <div class="row justify-content-center">
        @forelse ($users as $user)
            @if($user->role === 'doctor') 
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="card fade-in">
                        <div class="card-body">
                            <h5 class="card-title">{{ $user->name }}</h5>
                            <h6>{{ $user->email }}</h6>
                            
                            <a href="{{ route('editdoctor', $user->id) }}">
                                <button class="custom-btn" type="button">✏️ Edit</button>
                            </a>
                            
                            <form action="{{ route('doctors.destroy', $user->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="custom-btn delete-btn" type="submit">🗑️ Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @empty
            <div class="no-doctors-message fade-in">
                <p>No doctors found in the system yet.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
