<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Laravel - Form Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style> 
        body { padding-top: 56px; } 
    </style>
</head>
<body>

<nav class="navbar navbar-light bg-light fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">UTS Laravel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

<div class="container mt-5">
    <h1 class="mt-4 mb-4">Form Tambah Produk</h1>

    <form action="/produk/store" method="POST">
        <div class="row mb-3">
            
            <div class="col-md-4">
                <label for="kode_produk" class="form-label">Kode Produk</label>
                <input type="text" class="form-control" id="kode_produk" placeholder="Input Kode Produk" name="kode_produk">
            </div>

            <div class="col-md-4">
                <label for="nama_produk" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" id="nama_produk" placeholder="Input Nama Produk" name="nama_produk">
            </div>

            <div class="col-md-4">
                <label for="jenis_produk" class="form-label">Jenis Produk</label>
                <select class="form-select" id="jenis_produk" name="jenis_produk">
                    <option selected disabled>Pilih Produk</option>
                    
                    @if(isset($jenis_produk))
                        @foreach ($jenis_produk as $jenis)
                            <option value="{{ $jenis }}">{{ $jenis }}</option>
                        @endforeach
                    @endif
                    </select>
            </div>
        </div>

        <div class="row align-items-end">
            
            <div class="col-md-4">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" class="form-control" id="harga" placeholder="Input Harga" name="harga">
            </div>

            <div class="col-md-8 mt-4 mt-md-0 d-grid">
                <button type="submit" class="btn btn-success btn-lg">Simpan</button>
            </div>
            
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>