<?php 

include 'conexion.php';

$id =$_POST['id'];
$nombre =$_POST['nombre'];
$apellido =$_POST['apellido'];
$ciclo =$_POST['ciclo'];
$descripcion =$_POST['descripcion'];
$urlimagen =$_POST['urlimagen'];
$latitud =$_POST['latitud'];
$longitud =$_POST['longitud'];


$query ="UPDATE estudiantes2 SET nombre ='$nombre' ,apellido ='$apellido', ciclo ='$ciclo', descripcion ='$descripcion', urlimagen ='$urlimagen', latitud ='$latitud' , longitud ='$longitud'  WHERE id ='$id'";

$resultado =mysqli_query($conexion,$query);

if($resultado){
    echo "datos actualizados";
}else{
    echo "error en actualizacion";
}


mysqli_close($conexion);

?>