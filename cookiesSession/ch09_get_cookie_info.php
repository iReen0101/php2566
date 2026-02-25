<?php
$cookieInfo = session_get_cookie_params();
print_r($cookieInfo);
echo session.cookie_lifetime();
?>