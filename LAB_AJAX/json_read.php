<?php
/*
$json_string = '{"name": "Jeff", "age": 20, "active": true, "colors": ["red", "blue"]}';
$object = json_decode($json_string);
printf('Hello %s, You are %s years old.', $object->name, $object->age);
echo "<br>";
*/


$json_url = 'http://localhost/php2566/LAB_AJAX/json_list_dept.php';
$json_content = file_get_contents($json_url); // put the contents of the file into a variable
// echo $json_content . "<br>";
// removes the BOM utf8
$json_content = str_replace("\xEF\xBB\xBF",'',$json_content); 

//decode json to object
//$json_get = json_decode($json);

//decode json to OBJECT
$json_obj = json_decode($json_content);
//var_dump($json_obj);
echo "<p> json OBJECT <br>";
foreach ($json_obj as $key => $obj) {
	echo $obj->dept_no, "--";
	echo $obj->dept_name;
	echo "<br>";
}

//decode json to array
$json_array = json_decode($json_content, TRUE);
//var_dump($json_array);
echo "<p> json ARRAY <br>";
foreach ($json_array as $key => $value) {
	echo $value['dept_no'], "--";
	echo $value['dept_name'];
	echo "<br>";
}
/*
foreach ($json_get as $json_row) {
	echo $json_row->dept_name . '<br>';
}
*/
?>