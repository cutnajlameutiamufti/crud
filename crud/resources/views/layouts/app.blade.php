<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'CRUD Kucing')</title>
</head>
<body>

    <div>
        <a href="{{ route('cats.create') }}">Tambah Data Kucing</a>
    </div>
    
    <hr>

    <div>
        @if(session('success'))
            <p style="color: green;">
                <b>Pesan:</b> {{ session('success') }}
            </p>
        @endif

        @if ($errors->any())
            <div style="color: red;">
                <b>Error:</b>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

</body>
</html>
