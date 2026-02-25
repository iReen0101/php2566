<?php
   $cookieName = "user";
   $cookieValue = "banyen";
	/*The expiration to be in another 1 hour (60 minutes * 60 seconds*/
   setcookie($cookieName, $cookieValue, time()+3600);

   echo $_COOKIE[$cookieName] . "<br>";
   
   print_r($_COOKIE);
?>
