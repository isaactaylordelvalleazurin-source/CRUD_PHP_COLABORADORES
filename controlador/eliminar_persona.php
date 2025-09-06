<?php

if (!empty($_GET["id"])) {
    $id = $_GET["id"];
    $sql = $conexion->query("delete from colaboradores where id=$id ");
    if ($sql == 1) {
        echo  '
<div id="alerta" class="alert alert-success p-2 text-center small" role="alert" style="max-width:300px; margin:10px auto;">
    Eliminado correctamente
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
        echo '<div>Error al eliminar</div>';
        # code...
    }
}
