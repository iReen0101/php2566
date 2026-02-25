<?php   
   session_start();
   
   echo "Session Id: ",session_id(),"<br>";
   if(isset($_COOKIE['user'])) {
       $name = $_COOKIE['user'];
       echo "Welcome Back " . $name;       
    } else { 
        echo "Welcome to our Website!";

        $cookieName = "user";        
        $cookieValue = "banyen";         
        setcookie($cookieName, $cookieValue, time()+3600);
    }     
?>