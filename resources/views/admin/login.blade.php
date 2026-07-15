@extends('layouts.auth')

@section('content')
<div class="login-box">
    <div class="logo-box">
        <img src="{{ asset('images/jatimprov.png') }}" alt="Pemprov Jatim" />
        <img src="{{ asset('images/logo-melesat.svg') }}" alt="Jatim Melesat" />
    </div>
    
    <h3>Login Backend Admin</h3>

    <!-- Menampilkan pesan error jika login gagal -->
    @if(session('error'))
        <div class="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST">
        @csrf
        <div class="form-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" class="form-control" placeholder="Masukkan Alamat Email" required autofocus>
        </div>
        
        <div class="form-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
        </div>

        <button type="submit" class="btn-login">Masuk ke Dashboard</button>
    </form>
</div>
@endsection