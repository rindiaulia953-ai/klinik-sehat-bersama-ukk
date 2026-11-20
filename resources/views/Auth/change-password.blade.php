@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Ganti Password</h1>
</div>

<div class="card narrow-card">
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.password.update') }}" method="POST" class="form-stack">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Password Lama</label>
            <input type="password" name="current_password" required>
        </div>

        <div class="form-group">
            <label>Password Baru</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Simpan Password</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection