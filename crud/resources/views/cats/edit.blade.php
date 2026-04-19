@extends('layouts.app')

@section('title', 'Edit Data Kucing')

@section('content')
    <h2>Edit Data Kucing</h2>
    
    <form action="{{ route('cats.update', $cat->id) }}" method="POST">
        @csrf
        @method('PUT')

        <table cellpadding="5">
            <tr>
                <td><label for="name">Nama Kucing</label></td>
                <td>: <input type="text" id="name" name="name" value="{{ old('name', $cat->name) }}" required></td>
            </tr>
            <tr>
                <td><label for="breed">Ras</label></td>
                <td>: <input type="text" id="breed" name="breed" value="{{ old('breed', $cat->breed) }}"></td>
            </tr>
            <tr>
                <td><label for="age">Umur</label></td>
                <td>: <input type="number" id="age" name="age" value="{{ old('age', $cat->age) }}"></td>
            </tr>
            <tr>
                <td><label for="description">Deskripsi</label></td>
                <td>: <textarea id="description" name="description" rows="4" cols="30">{{ old('description', $cat->description) }}</textarea></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit">Update Data</button>
                    <a href="{{ route('cats.index') }}">Batal</a>
                </td>
            </tr>
        </table>
    </form>
@endsection
