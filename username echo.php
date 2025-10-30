<?php echo $_SESSION['username']; ?>



<?php
session_start();
include_once("php_includes/check_login_status.php");
// If user is not logged in.
if($user_ok == false){
	header("location: login.php");
    exit();
}
?>