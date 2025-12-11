<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="https://id.pikbest.com/png-images/school-vector-design-logo-14_10855581.html"
        type="image/x-icon">
    <title>SMK IDAMAN BANGSA BANDUNG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

    <div class="card shadow p-4" style="width: 360px; border-radius: 12px;">
        <h6 class="text-center mb-4 fw-semibold">Masuk untuk memulai</h6>

        <form class="w-100 d-block mx-auto my-5" method="POST" action="{{ route('login.auth') }}">
            @csrf
            @if (Session::get('success'))
                <div class="alert alert-success my-3">{{ Session::get('success') }}</div>
            @endif
            @if (Session::get('failed'))
                <div class="alert alert-danger my-3">{{ Session::get('failed') }}</div>
            @endif
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="form1Example" class="form-control @error('email') is-invalid @enderror"
                    name="email" placeholder="Ketik Email" />
            </div>

            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>


            <button type="submit" class="btn btn-primary w-100 fw-semibold" style="background-color: #1337A9;">Login</button>
            <div class="text-center mt-3">
                <a href="{{ route('home') }}">Kembali</a>
            </div>
        </form>
    </div>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/3.6.0/mdb.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous">
    </script>
</body>

</html>
