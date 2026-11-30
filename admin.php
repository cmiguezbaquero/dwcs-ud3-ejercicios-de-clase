<?php
session_start();
if (!isset($_SESSION["rol"])) {
    header("Location: login.php");
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container">
    <?php
    if ($_SESSION['rol'] !== 'admin') { ?>
        <div class="alert alert-danger mt-3" role="alert" >
            <p> Acceso denegado</p>

        </div>
        <?php
        exit();
    } else { ?>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="alert alert-success">
                    <h1 class="h4">Bienvenido/a, <?= htmlspecialchars($_SESSION['usuario']) ?> Rol:
                        <?= htmlspecialchars($_SESSION['rol']) ?></h1>
                    <p class="mb-0">Se ha iniciado sesión correctamente.</p>
                </div>

                <a href="logout.php" class="btn btn-outline-danger">Cerrar sesión</a>
            </div>
        </div>
        <?php
    }
    ?>
</body>

</html>