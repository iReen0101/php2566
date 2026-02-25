<?php
    session_start();        
    echo "1: Print SESSION before unset shape <BR>";
    print_r($_SESSION);
    echo "<br><br>";

    unset($_SESSION['shape']);
    echo "2: Print SESSION after unset shape <BR>";
    print_r($_SESSION);
    echo "<br><br>";

    //$_SESSION = array(); //reset session array
    /*    session_unset(); 
    echo "3: Print SESSION after session_unset() <BR>";
    */
    $_SESSION = array();
    print_r($_SESSION);        
    echo "<BR>Session Id : " . session_id(). "<BR><br>";
    
    // this would destroy the session variables 
    session_destroy();
    echo "4: Print session_id() after session_destroy() <BR>";
    echo "Session Id : " . session_id(). "<BR>";
?>