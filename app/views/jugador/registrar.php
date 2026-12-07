
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Enlace de Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Registrar jugador</title>
</head>

<body>

    <div class="container vh-100 d-flex justify-content-center align-items-center">

        <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">

            <h2 class="text-center mb-4">Bienvenido nuevo jugador</h2>

            <!-- Formulario de registro -->
            <form action="../../app/controller/FrontController.php" method="post">

                <div class="mb-3">
                    <label class="form-label" for="name">Ingrese su nombre</label>
                    <input class="form-control" type="text" name="name" id="name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Ingrese su contraseña</label>
                    <input class="form-control" type="password" name="password" id="password" required>
                </div>

                <div class="d-grid">
                    <input type="hidden" name="type" value="registrarse">
                    <button type="submit" class="btn btn-secondary">Registrarse</button>
                </div>

            </form>

            <!-- Formulario para regresar al inicio -->
            <div class="d-grid mt-2">

                <form action="../../app/controller/FrontController.php" method="post">
                    <input type="hidden" name="type" value="inicio">
                    <button class="btn btn-outline-secondary" type="submit">Inicio</button>
                </form>

            </div>

        </div>

    </div>

    <!-- Enlace de Bootstrap JS y dependencias -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
