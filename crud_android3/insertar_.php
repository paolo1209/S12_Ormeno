<?php 

include 'conexion.php';

$nombre =$_POST['nombre'];
$apellido =$_POST['apellido'];
$ciclo =$_POST['ciclo'];
$descripcion =$_POST['descripcion'];
$urlimagen =$_POST['urlimagen'];
$latitud =$_POST['latitud'];
$longitud =$_POST['longitud'];


// aqui escribimos codigo sql
$query ="INSERT INTO estudiantes2(nombre,apellido,ciclo, descripcion,urlimagen,latitud,longitud) values('$nombre' ,'$apellido', '$ciclo', '$descripcion', '$urlimagen', '$latitud','$longitud') ";
$resultado =mysqli_query($conexion,$query);

if($resultado){
    echo "datos insertados";
}else{
    echo "datos error";
}
mysqli_close($conexion);

?>