<?php
	header('Content-Type: application/json');
	require_once './db.php';
	
	//mysqli_query("SET NAMES UTF8");
	
	$sqlQuery = "SELECT * FROM location";
	$result = mysqli_query($conn, $sqlQuery);
	$data = array();

	while($obResult = mysqli_fetch_array($result))
	{
		array_push($data,$obResult);
	}
	
	mysqli_close($conn);
	
	echo json_encode($data);
?>