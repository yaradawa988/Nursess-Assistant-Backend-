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

    .edit-container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding-top: 80px;
        flex-direction: column;
        animation: fadeIn 1s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        width: 100%;
        max-width: 600px;
        padding: 40px;
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(13, 110, 253, 0.25);
    }

    .card h3 {
        text-align: center;
        color: #0d6efd;
        font-weight: 600;
        margin-bottom: 25px;
    }

    label {
        font-weight: 500;
        color: #333;
        margin-bottom: 6px;
        display: block;
    }

    .form-control {
        border-radius: 10px;
        border: 1px solid #ccc;
        padding: 10px 12px;
        transition: border-color 0.3s ease;
    }

    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 6px rgba(13, 110, 253, 0.3);
    }

    textarea.form-control {
        min-height: 100px;
    }

    .custom-btn {
        display: block;
        width: 100%;
        background: linear-gradient(45deg, #0d6efd, #00bcd4);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 12px 0;
        margin-top: 20px;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .custom-btn:hover {
        background: linear-gradient(45deg, #00bcd4, #0d6efd);
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(13, 110, 253, 0.3);
    }

    .alert {
        text-align: center;
        max-width: 600px;
        margin: 20px auto;
    }
</style>

<div class="container edit-container">
    <div class="card">
        <h3>Edit Patient</h3>

        @if (session('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('updatePatient', $patient->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label for="name">Patient Name</label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    class="form-control" 
                    value="{{ old('name', $patient->name) }}" 
                    required>
            </div>

            <div class="form-group mb-3">
                <label for="email">Email Address</label>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    class="form-control" 
                    value="{{ old('email', $patient->email) }}" 
                    required>
            </div>

            <div class="form-group mb-3">
                <label for="medical_history">Medical History</label>
                <textarea 
                    name="medical_history" 
                    id="medical_history" 
                    class="form-control">{{ old('medical_history', $patient->medical_history) }}</textarea>
            </div>

            <button type="submit" class="custom-btn">Update Patient</button>
        </form>
    </div>
</div>
@endsection
