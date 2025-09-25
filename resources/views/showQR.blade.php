<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ExpoASI - Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    </head>

<header>
    <nav class="navbar bg-light bg-opacity-75">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('index') }}">
                {{-- <img src="{{ asset('img/logo-expoasi.png') }}" alt="Logo" width="10%"
                    class="d-inline-block align-text-top"> --}}
                ExpoASI - Registro
            </a>
        </div>
    </nav>
</header>

<body class="bg-secondary bg-opacity-50">

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header">
                        Registro exitoso - ExpoASI
                    </div>
                    <div class="card-body text-center">
                        <h2>¡Registro exitoso! Tu QR es el siguiente:</h2>

                        {{-- <img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(200)->errorCorrection('H')->generate('string')) !!}"> --}}
                        <a href="data:image/png;base64, {{ $data['qrcode'] }}" download="codigoQR-ExpoASI"><img
                                src="data:image/png;base64, {{ $data['qrcode'] }}"></a>
                        {{-- {!! $data['qrcode'] !!} --}}
                        <br><br>
                        <p><a href="data:image/png;base64, {{ $data['qrcode'] }}" download="codigoQR-ExpoASI"><button
                                    type="button" class="btn btn-success">Descargar</button></a></p>
                        <p>Úsalo al ingresar a los eventos de ExpoASI para que tu asistencia quede registrada.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <footer class="text-lg-start bg-light bg-opacity-75 text-muted mt-5">

        <div class="row text-center align-items-center" style="margin: auto">
            <div class="col-lg-6 col-md-6">
                <img src="https://images.credly.com/images/d57ca793-0499-419a-a5a8-8a56699c6c6c/blob.png"
                    class="img-fluid" width="40%">
            </div>
            <div class="col-lg-6 col-md-6">
                <img src="{{ asset('img/gaia.png') }}" class="img-fluid" width="40%">
            </div>
        </div>

        <div class="text-center p-4 mt-2" style="background-color: rgba(0, 0, 0, 0.05);">
            © 2023 Copyright:
            <a class="text-reset fw-bold" href="http://gaia.manizales.unal.edu.co/">Grupo GAIA</a>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous">
    </script>
</body>

</html>
