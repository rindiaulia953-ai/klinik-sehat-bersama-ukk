@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Ganti Password</h1>
</div>

<div style="max-width: 500px;">
    
    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Password Lama</label>
            <input type="password" name="current_password" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Password Baru</label>
            <input type="password" name="password" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-dark">Simpan Password</button>
            <a href="{{ url()->previous() }}" class="btn">Batal</a>
        </div>
    </form>
</div>
@endsection