<?php
$url = "http://localhost/php2566/LAB_AJAX/json_list_dept.php";
//  Initiate curl
$ch = curl_init($url);
// Will return the response, if false it print the response
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// Execute
$json_content=curl_exec($ch);
// Closing
curl_close($ch);

// removes the BOM utf8
$json_content = str_replace("\xEF\xBB\xBF",'',$json_content); 
//Decode JSON to object
$json_obj = json_decode($json_content);
//Print data for object
//print_r($json_obj);
//echo $json_obj[0]->dept_no;

echo "<p> json OBJECT <br>";
foreach ($json_obj as $key => $obj) {
    echo $obj->dept_no, "--";
    echo $obj->dept_name;
    echo "<br>";
}
echo "<hr>";

//Decode JSON to array
$json_array = json_decode($json_content,true);
//Print data for array
//print_r($json_array);
//echo $json_array[0]['dept_no'];
echo "<p> json ARRAY <br>";
foreach ($json_array as $key => $value) {      
    echo $value['dept_no'], "--";
    echo $value['dept_name'];
    echo "<br>";
}

?>