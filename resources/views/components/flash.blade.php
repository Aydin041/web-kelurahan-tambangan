@if (session('sukses'))
    <div class="alert alert-success" role="status">
        {{ session('sukses') }}
    </div>
@endif

@if (session('galat'))
    <div class="alert alert-danger" role="alert">
        {{ session('galat') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Periksa kembali isian berikut:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
