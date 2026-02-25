<?php

//ExchangeRate-API url
$url = "https://v6.exchangerate-api.com/v6/63392542d9992c4cda8e6387/latest/THB";

//call api
$json = file_get_contents($url);
$json = json_decode($json);
echo "API result : " ,$json->result,"</br>";
echo "USD rate : ", $json->conversion_rates->USD,"</br>";
echo "JPY rate : ", $json->conversion_rates->JPY,"</br>";

?>
