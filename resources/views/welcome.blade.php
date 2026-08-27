<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2 class="text-center mb-4">
        Buku Tamu Digital
    </h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="/simpan" method="POST">

        @csrf

        <!-- Nama -->
        <div class="mb-3">
            <label class="form-label">
                Nama
            </label>

            <input type="text" 
                   name="nama" 
                   class="form-control"
                   placeholder="Masukkan nama">
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">
                Email
            </label>

            <input type="email" 
                   name="email" 
                   class="form-control"
                   placeholder="Masukkan email">
        </div>

        <!-- Nomor HP -->
        <div class="mb-3">
            <label class="form-label">
                Nomor HP
            </label>

            <input type="text" 
                   name="no_hp" 
                   class="form-control"
                   placeholder="Masukkan nomor HP">
        </div>

        <!-- Pesan -->
        <div class="mb-3">

            <label class="form-label">
                Pesan
            </label>

            <textarea name="pesan" 
                      class="form-control"
                      rows="4"
                      placeholder="Tulis pesan"></textarea>

        </div>

        <button type="submit" class="btn btn-primary">
            Kirim
        </button>

    </form>

</div>

</body>
</html>