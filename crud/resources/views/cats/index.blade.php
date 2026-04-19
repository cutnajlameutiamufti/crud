@extends('layouts.app')

@section('title', 'Data Kucing')

@section('content')
    <h2>Daftar Kucing</h2>
    
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Ras</th>
                <th>Umur</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cats as $index => $cat)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $cat->name }}</td>
                    <td>{{ $cat->breed }}</td>
                    <td>{{ $cat->age }}</td>
                    <td>{{ $cat->description }}</td>
                    <td>
                        <a href="{{ route('cats.edit', $cat->id) }}">Edit</a>
                        |
                        <form action="{{ route('cats.destroy', $cat->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" align="center">Data kucing masih kosong.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
