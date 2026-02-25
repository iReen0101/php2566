<?php 
	// this starts the sessios
	session_start();
	// this sets variables in the session 
	$_SESSION['color']='red';
	$_SESSION['size']='small';
    $_SESSION['shape']='round';
    
	print_r($_SESSION);
?> 