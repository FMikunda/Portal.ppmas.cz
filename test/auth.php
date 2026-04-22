<?php
include ("security.php");


// Start Login process
if (@$_GET['action'] == 'login'){
   oAuthDoAuthorize();
}





?>