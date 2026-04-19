@extends('layouts.app')

@section('title', 'Tambah Data Kucing')

@section('content')
    <h2>Tambah Data Kucing</h2>
    
    <form action="{{ route('cats.store') }}" method="POST">
        @csrf

        <table cellpadding="5">
            <tr>
                <td><label for="name">Nama Kucing</label></td>
                <td>: <input type="text" id="name" name="name" value="{{ old('name') }}" required></td>
            </tr>
            <tr>
                <td><label for="breed">Ras</label></td>
                <td>: <input type="text" id="breed" name="breed" value="{{ old('breed') }}"></td>
            </tr>
            <tr>
                <td><label for="age">Umur</label></td>
                <td>: <input type="number" id="age" name="age" value="{{ old('age') }}"></td>
            </tr>
            <tr>
                <td><label for="description">Deskripsi</label></td>
                <td>: <textarea id="description" name="description" rows="4" cols="30">{{ old('description') }}</textarea></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit">Simpan Data</button>
                    <a href="{{ route('cats.index') }}">Batal</a>
                </td>
            </tr>
        </table>
    </form>
@endsection
