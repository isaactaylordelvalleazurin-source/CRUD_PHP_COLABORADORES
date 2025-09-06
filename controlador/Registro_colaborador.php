<?php

if (!empty($_POST["btnregistrar"])){
    if(!empty($_POST["nombre"]) and !empty($_POST["cargo"]) and !empty($_POST["edad"]) and !empty($_POST["puesto"]) and !empty($_POST["fecha"])){
       $nombre=$_POST["nombre"];
       $cargo=$_POST["cargo"];
       $edad=$_POST["edad"];
       $puesto=$_POST["puesto"];
       $fecha=$_POST["fecha"];

       $sql=$conexion->query("insert into colaboradores(Nombre,Cargo,Edad,Puesto,Fecha_Ingreso)values('$nombre','$cargo','$edad','$puesto','$fecha') ");
       if ($sql==1) {
            echo  '
<div id="alerta" class="alert alert-success p-2 text-center small" role="alert" style="max-width:300px; margin:10px auto;">
    Se registro correctamente
</div>

<script>
    setTimeout(function(){
        var alerta = document.getElementById("alerta");
        if(alerta){
            alerta.style.display = "none";
        }
    }, 5000); // 54 segundos
</script>
';
        # code...
       } else {
            echo '<div class="alert alert-danger">Error al Resgistrar</div>';
        # code...
       }
       
        

    }else{
        echo '<div class="alert alert-warning">Algun campo esta vacio</div>';
    }

}

?>