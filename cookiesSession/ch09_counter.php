<?php
if (isset($_COOKIE['counter'])) {
	$cnt = $_COOKIE['counter'];
	$cnt++;
	setcookie("counter", $cnt , time()+3600);
} else {
	setcookie("counter", 1, time()+3600);
}

echo "Page visited count : ", $_COOKIE['counter'],"<br>";

//PHP old version >> echo "Page visited count : ", $HTTP_COOKIE_VARS['counter'];
print_r($_COOKIE);
?>
