<?php
    // set the cookies
    setcookie("cookie[three]", "cookiethree");
    setcookie("cookie[two]", "cookietwo");
    setcookie("cookie[one]", "cookieone");    
   
    
    // after the page reloads, print them out
    if (isset($_COOKIE['cookie'])) {
        print_r($_COOKIE['cookie']);
        echo "<br>";
        foreach ($_COOKIE['cookie'] as $name => $value) {
            echo "$name : $value <br>";            
        }
        
        echo "Cookie-one : ",$_COOKIE['cookie']['one'];
    } else {
        echo "No cookie";
    }
?> 