@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('content')
    <div style="background-color: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <h2>Detail Pengguna</h2>
        
        <div style="margin-top: 20px;">
            <p><strong>Nama:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Telepon:</strong> {{ $user->phone ?? '-' }}</p>
        </div>

        <div style="margin-top: 30px;">
            <a href="{{ route('users.edit', $user->id) }}" style="padding: 8px 16px; font-size: 14px; border-radius: 5px; background-color: #ffa500; color: white; border: none; cursor: pointer; text-decoration: none; transition: background-color 0.3s ease;">Edit</a>
            <a href="{{ route('users.index') }}" style="padding: 8px 16px; font-size: 14px; border-radius: 5px; background-color: #2196F3; color: white; border: none; cursor: pointer; text-decoration: none; transition: background-color 0.3s ease; margin-left: 10px;">Kembali</a>
            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" style="padding: 8px 16px; font-size: 14px; border-radius: 5px; background-color: #f44336; color: white; border: none; cursor: pointer; text-decoration: none; transition: background-color 0.3s ease; margin-left: 10px;" onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
        </div>
    </div>
@endsection
