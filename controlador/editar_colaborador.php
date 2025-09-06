<?php
if (!empty($_POST["btnregistrar"])) {
    if (!empty($_POST["nombre"]) and !empty($_POST["cargo"]) and !empty($_POST["edad"]) and !empty($_POST["puesto"]) and !empty($_POST["fecha"])) {
        $id = $_POST["id"];
        $nombre = $_POST["nombre"];
        $cargo = $_POST["cargo"];
        $edad = $_POST["edad"];
        $puesto = $_POST["puesto"];
        $fecha = $_POST["fecha"];
        $sql=$conexion->query("update colaboradores set Nombre='$nombre',Cargo='$cargo',Edad='$edad',Puesto='$puesto',Fecha_Ingreso='$fecha' where id=$id ");
        if ($sql==1) {
            header("location:index.php");
            # code...
        } else {
            echo "<div class='alert alert-danger'>Erro al modificar</div>";
            
        }
        
    } else {
        echo "<div class='alert alert-warning'>campos vacios</div>";
    }
}
