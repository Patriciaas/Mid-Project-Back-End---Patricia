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
        }

        body {
            background-color: var(--purple-soft);
            background-image: url("/images/bg-purple.png");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            font-family: 'Poppins', sans-serif;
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

        .form-control:focus {
            border-color: var(--purple-main);
            box-shadow: 0 0 0 0.2rem rgba(111, 66, 193, 0.25);
        }
    </style>

    <title>Edit Karyawan</title>
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="card shadow-sm">
            <div class="card-body">

                {{-- Header --}}
                <div class="mb-4">
                    <h2 class="fw-bold text-purple mb-1">Edit Karyawan</h2>
                    <p class="text mb-0">Perbarui data <strong>{{ $item->name }}</strong></p>
                </div>

                {{-- Form --}}
                <form action="{{ route('update', $item->id) }}" method="POST">
                    @csrf
                    @method("PATCH")

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Karyawan</label>
                        <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Umur Karyawan</label>
                        <input type="number" name="age" class="form-control" value="{{ $item->age }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Alamat Karyawan</label>
                        <input type="text" name="address" class="form-control" value="{{ $item->address }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control" value="{{ $item->phone }}" required>
                    </div>

                    {{-- Action buttons --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('mainMenu') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancel
                        </a>
                        <button class="btn btn-purple">
                            <i class="bi bi-check-circle"></i> Update
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>