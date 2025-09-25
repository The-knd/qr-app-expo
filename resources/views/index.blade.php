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
                {{-- <img src="{{ asset('img/expoASI.png') }}" alt="Logo" width="10%"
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
                        Formulario de Registro - ExpoASI
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <img class="img-fluid h-100" src="{{ asset('img/expoASI-sello.jpg') }}" width="100%">
                        </div>
                        <form method="POST" action="{{ route('QR.create') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="identificationNumber" class="form-label">Número de documento</label>
                                <input type="number" class="form-control" id="identificationNumber"
                                    name="identificationNumber" min="0" value="{{ old('identificationNumber') }}"
                                    required>
                                <span class="text-danger">
                                    @error('identificationNumber')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre completo</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="{{ old('name') }}" required>
                                <span class="text-danger">
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo electrónico institucional</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ old('email') }}" required>
                                <span class="text-danger">
                                    @error('email')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            <div class="mb-3">
                                <label for="major" class="form-label">Programa curricular</label>
                                <select class="form-select" name="major">
                                    <option selected value="1">Administración de Sistemas Informáticos</option>
                                    <option value="11">Arquitectura</option>
                                    <option value="9">Administración de empresas</option>
                                    <option value="12">Ciencias de la Computación</option>
                                    <option value="10">Gestión Cultural y Comunicativa</option>
                                    <option value="5">Ingeniería Civil</option>
                                    <option value="2">Ingeniería Eléctrica</option>
                                    <option value="3">Ingeniería Electrónica</option>
                                    <option value="6">Ingeniería Física</option>
                                    <option value="7">Ingeniería Industrial</option>
                                    <option value="4">Ingeniería Química</option>
                                    <option value="8">Matemáticas</option>
                                    <option value="13">Posgrados</option>
                                    <option value="14">Otro</option>
                                </select>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="checkPoliticaDatos"
                                    name="checkPoliticaDatos">
                                <label class="form-check-label" for="checkPoliticaDatos">
                                    Acepto que he leído la
                                    <a class="" data-bs-toggle="collapse" href="#collapseDataTreatmentPolicy"
                                        role="button" aria-expanded="false"
                                        aria-controls="collapseDataTreatmentPolicy">
                                        Política de tratamiento de datos
                                    </a>
                                </label>
                            </div>
                            <span class="text-danger">
                                @error('checkPoliticaDatos')
                                    {{ $message }}
                                    <br>
                                @enderror
                            </span>

                            <div class="collapse" id="collapseDataTreatmentPolicy">
                                <div class="card card-body bg-light">
                                    La Universidad Nacional de Colombia, como el responsable del Tratamiento de Datos
                                    Personales, informa que los datos de carácter personal recolectados mediante este
                                    formulario, se encuentra bajo medidas que garantizan la seguridad, confidencialidad
                                    e integridad y su tratamiento se realiza de acuerdo a la Ley 1581 de 2012 y la
                                    Política de Tratamiento de Datos de la Universidad Nacional de Colombia (Resolución
                                    207 de 2021 de rectoría). Puede ejercer sus derechos como titular a conocer,
                                    actualizar, rectificar y revocar las autorizaciones dadas a las finalidades
                                    aplicables a través de los canales dispuestos y disponibles en www.unal.edu.co o
                                    e-mail: protecdatos_na@unal.edu.co. Autorizo además, en el marco de expoASI, a la
                                    Universidad Nacional de Colombia para que haga uso de mis derechos de imagen para
                                    incluirlos sobre fotografías y producciones audiovisuales (videos); así como de los
                                    Derechos de Autor; los Derechos conexos y en general todos aquellos derechos de
                                    propiedad intelectual que tengan que ver con el derecho de imagen. Las fotos/videos
                                    podrán ser utilizados con fines educativos.

                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary mt-3">Realizar Registro</button>
                        </form>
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
