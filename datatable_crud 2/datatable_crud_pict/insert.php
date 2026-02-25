<?php
include('db.php');
include('function.php');
if(isset($_POST["operation"]))
{
	if($_POST["operation"] == "Add")
	{
		$image = '';
		if($_FILES["user_image"]["name"] != '')
		{
			$image = upload_image();
		}
		$stmt = $connection->prepare("
			INSERT INTO tbl_users (first_name, last_name, image) 
			VALUES (:bp_first_name, :bp_last_name, :bp_image)
		");

		$stmt->bindParam(':bp_first_name', $_POST["first_name"]);
		$stmt->bindParam(':bp_last_name', $_POST["last_name"]);
		$stmt->bindParam(':bp_image', $image);
		$result = $stmt->execute();
	
		if(!empty($result))
		{
			echo 'Data Inserted';
		}
	}
	if($_POST["operation"] == "Edit")
	{
		$image = '';
		if($_FILES["user_image"]["name"] != '')
		{
			$image = upload_image();
		}
		else
		{
			$image = $_POST["hidden_user_image"];
		}
		$stmt = $connection->prepare(
			"UPDATE tbl_users 
			SET first_name = :bp_first_name, last_name = :bp_last_name, image = :bp_image  
			WHERE id = :bp_id
			"
		);

		$stmt->bindParam(':bp_first_name', $_POST["first_name"]);
		$stmt->bindParam(':bp_last_name', $_POST["last_name"]);
		$stmt->bindParam(':bp_image', $image);
		$stmt->bindParam(':bp_id', $_POST["user_id"]);
		$result = $stmt->execute();

		if(!empty($result))
		{
			echo 'Data Updated';
		}
	}
}

?>