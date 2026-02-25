<?php
    isset( $_POST['name'] ) ? $name = $_POST['name'] : $name = "";
    if( !empty( $name ) ) echo "สวัสดี ยินดีต้อนรับ คุณ ".htmlspecialchars( $name );
?>