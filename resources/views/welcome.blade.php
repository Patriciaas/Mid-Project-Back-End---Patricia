<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
    :root {
        --purple-main: #6f42c1;
        --purple-hover: #5a32a3;
        --purple-soft: #f3eefc;
        --purple-light: #d5c1f2;
    }

    body {
        background-image: url("/images/bg-purple.png");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        font-family: 'Poppins', sans-serif;
    }

    .table-purple thead th {
        background-color: var(--purple-light);
        border-bottom: none;
    }

    .table-purple thead th:first-child {
        border-top-left-radius: 10px;
    }

    .table-purple thead th:last-child {
        border-top-right-radius: 10px;
    }

    .table-purple tbody tr:hover {
        background-color: #f1eaff;
    }

    .btn-purple {
        background-color: var(--purple-main);
        border-color: var(--purple-main);
        color: #fff;
    }

    .btn-purple:hover {
        background-color: var(--purple-hover);
        border-color: var(--purple-hover);
        color: #fff;
    }

    .text-purple {
        color: var(--purple-main);
    }

    .card {
        border: none;
        border-radius: 12px;
    }

    .bg-overlay {
        background-color: rgba(243, 238, 252, 0.88);
        min-height: 100vh;
    }

</style>

    <title>Main Menu</title>
</head>
<body>

    <div class="container py-5">

        {{-- Card --}}
        <div class="card shadow-sm">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-purple mb-1">PT ECOAS</h2>
                        <p class="fs-5 text-muted mb-0">Daftar Karyawan</p>
                    </div>
                    <a href="{{ route('showCreate') }}" class="btn btn-purple">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Karyawan
                    </a>
                </div>
                
                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-hover align-middle table-purple">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Umur</th>
                                <th>Alamat</th>
                                <th>No. Telp</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($itemList as $item)
                                <tr>
                                    {{-- <td>{{$item->id}}</td> --}}
                                    <td class="fw-semibold">{{ $item->name }}</td>
                                    <td>{{$item->age}}</td>
                                    <td>{{$item->address}}</td>
                                    <td>{{$item->phone}}</td>
                                    <td class="text-center">
    
                                        <a href="{{route('showUpdate', $item->id)}}" class="btn btn-sm btn-info me-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{route('delete', $item->id)}}", method="POST" class='d-inline'>
                                        @csrf
                                        @method("DELETE")
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($itemList->isEmpty())
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-1"></i>
                        <p class="mt-2">Belum ada data karyawan</p>
                    </div>
                @endif

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>