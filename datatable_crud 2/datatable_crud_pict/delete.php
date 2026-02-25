<?php

include('db.php');
include("function.php");

if(isset($_POST["user_id"]))
{
	$image = get_image_name($_POST["user_id"]);
	if($image != '')
	{
		unlink("upload/" . $image);
	}
	$stmt = $connection->prepare(
		"DELETE FROM tbl_users WHERE id = :bp_id"
	);

	$stmt->bindParam(':bp_id', $_POST["user_id"]);
	$result = $stmt->execute();
  	
	if(!empty($result))
	{
		echo 'Data Deleted';
	}
}

?>