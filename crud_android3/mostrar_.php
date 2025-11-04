<?php 
include 'conexion.php';


$result= array();
$result['datos'] =array();
$query ="SELECT *FROM estudiantes2";
$responce = mysqli_query($conexion,$query);

while($row = mysqli_fetch_array($responce))
{
    $index['id'] =$row['0'];
    $index['nombre'] =$row['1'];
    $index['apellido'] =$row['2'];
    $index['ciclo'] =$row['3'];
	$index['descripcion'] =$row['4'];
	$index['urlimagen'] =$row['5'];
	$index['latitud'] =$row['6'];
	$index['longitud'] =$row['7'];
    

    array_push($result['datos'], $index);

}
$result["exito"]="1";
echo json_encode($result);

?>