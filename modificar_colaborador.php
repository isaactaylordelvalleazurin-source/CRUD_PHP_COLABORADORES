<?php
include "modelo/conexion.php";
$id = $_GET["id"];
$sql = $conexion->query("select * from colaboradores where id=$id");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>
    <form class="col-4 p-3 m-auto" method="POST">
        <h3 class="text-center text-secondary">Modificar Colaboradores</h3>
        <input type="hidden" name="id" value="<?= $_GET["id"]?>">
        <?php
        include "controlador/editar_colaborador.php";

        while ($datos = $sql->fetch_object()) { ?>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre" value="<?= $datos->Nombre?>">
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Cargo</label>
                <input type="text" class="form-control" name="cargo" value="<?= $datos->Cargo?>">
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Edad</label>
                <input type="number" class="form-control" name="edad" value="<?= $datos->Edad?>">

            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Puesto</label>
                <select class="form-select" name="puesto" value="<?= $datos->Puesto?>">
                    <option value="">Seleccione un puesto</option>
                    <option value="Diseno web">Diseño Web</option>
                    <option value="Diseno grafico">Diseño Gráfico</option>
                    <option value="Community manager">Community Manager</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Fecha de Ingreso</label>
                <input type="date" class="form-control" name="fecha" value="<?= $datos->Fecha_Ingreso?>">
            </div>


        <?php }

        ?>


        <button type="submit" class="btn btn-primary" name="btnregistrar" value="OK">Editar</button>

    </form>
</body>

</html>