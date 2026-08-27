   <!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buku Tamu Digital</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fbc2eb, #a6c1ee);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: auto;
        }

        h1 {
            text-align: center;
            color: white;
            font-size: 40px;
            margin-bottom: 30px;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.2);
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #444;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #d946ef;
            box-shadow: 0 0 5px rgba(217,70,239,0.3);
        }

        button {
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            background: linear-gradient(135deg, #ec4899, #8b5cf6);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139,92,246,0.4);
        }

        h2 {
            color: #444;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 14px;
            color: white;
            text-align: left;
            background: linear-gradient(135deg, #ec4899, #8b5cf6);
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background: #faf5ff;
        }

        tr:hover {
            background: #fce7f3;
        }

        .btn-hapus {
            background: linear-gradient(135deg, #ef4444, #ec4899);
            padding: 8px 18px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>BUKU TAMU DIGITAL</h1>

    {{-- Pesan berhasil --}}
    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif


    {{-- FORM TAMU --}}
    <div class="card">

        <form action="/tamu" method="POST">

            @csrf

            <label>Nama</label>
            <input
                type="text"
                name="nama"
                placeholder="Masukkan nama"
                required
            >

            <label>No. HP</label>
            <input
                type="text"
                name="no_hp"
                placeholder="Masukkan nomor HP"
                required
            >

            <label>Instansi</label>
            <input
                type="text"
                name="instansi"
                placeholder="Masukkan instansi"
                required
            >

            <label>Keperluan</label>
            <input
                type="text"
                name="keperluan"
                placeholder="Masukkan keperluan"
                required
            >

            <label>Pesan</label>
            <textarea
                name="pesan"
                rows="5"
                placeholder="Masukkan pesan"
                required
            ></textarea>

            <button type="submit">
                SIMPAN
            </button>

        </form>

    </div>


    {{-- DATA TAMU --}}
    <div class="card">

        <h2>Data Tamu</h2>

        <table>

            <tr>
                <th>Nama</th>
                <th>No. HP</th>
                <th>Instansi</th>
                <th>Keperluan</th>
                <th>Pesan</th>
                <th>Aksi</th>
            </tr>

            @foreach($tamus as $tamu)

            <tr>

                <td>{{ $tamu->nama }}</td>

                <td>{{ $tamu->no_hp }}</td>

                <td>{{ $tamu->instansi }}</td>

                <td>{{ $tamu->keperluan }}</td>

                <td>{{ $tamu->pesan }}</td>

                <td>

                    <form
                        action="/hapus/{{ $tamu->id }}"
                        method="POST"
                    >

                        @csrf

                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn-hapus"
                            onclick="return confirm('Yakin ingin menghapus data ini?')"
                        >
                            Hapus
                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </table>

    </div>

</div>

</body>
</html>