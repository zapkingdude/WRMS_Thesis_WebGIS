<?php
// If user is logged in, header them away
if(isset($_SESSION["username"])){
	header("location: index.php");
    exit();
}
?>

<?php
// Ajax calls this NAME CHECK code to execute
if(isset($_POST["usernamecheck"])){
	include_once("php_includes/db_conx.php");
	$username = preg_replace('#[^a-z0-9]#i', '', $_POST['usernamecheck']);
	$sql = "SELECT id FROM users WHERE username='$username' LIMIT 1";
    $query = mysqli_query($db_conx, $sql); 
    $uname_check = mysqli_num_rows($query);
    if (strlen($username) < 3 || strlen($username) > 16) {
	    echo '<strong style="color:#F00;">3 - 16 characters please</strong>';
	    exit();
    }
	if (is_numeric($username[0])) {
	    echo '<strong style="color:#F00;">Usernames must begin with a letter</strong>';
	    exit();
    }
    if ($uname_check < 1) {
	    echo '<strong style="color:#009900;">' . $username . ' is OK</strong>';
	    exit();
    } else {
	    echo '<strong style="color:#F00;">' . $username . ' is taken</strong>';
	    exit();
    }
}
?>

<?php
// Ajax calls this REGISTRATION code to execute
if(isset($_POST["u"])){
	// CONNECT TO THE DATABASE
	include_once("php_includes/db_conx.php");
	// GATHER THE POSTED DATA INTO LOCAL VARIABLES
	$u = preg_replace('#[^a-z0-9]#i', '', $_POST['u']);
	$e = mysqli_real_escape_string($db_conx, $_POST['e']);
	$p = $_POST['p'];
	$g = preg_replace('#[^a-z]#', '', $_POST['g']);
	// GET USER IP ADDRESS
    $ip = preg_replace('#[^0-9.]#', '', getenv('REMOTE_ADDR'));
	// DUPLICATE DATA CHECKS FOR USERNAME AND EMAIL
	$sql = "SELECT id FROM users WHERE username='$u' LIMIT 1";
    $query = mysqli_query($db_conx, $sql); 
	$u_check = mysqli_num_rows($query);
	// -------------------------------------------
	$sql = "SELECT id FROM users WHERE email='$e' LIMIT 1";
    $query = mysqli_query($db_conx, $sql); 
	$e_check = mysqli_num_rows($query);
	// FORM DATA ERROR HANDLING
	if($u == "" || $e == "" || $p == "" || $g == ""){
		echo "The form submission is missing values.";
        exit();
	} else if ($u_check > 0){ 
        echo "The username you entered is alreay taken";
        exit();
	} else if ($e_check > 0){ 
        echo "That email address is already in use in the system";
        exit();
	} else if (strlen($u) < 3 || strlen($u) > 16) {
        echo "Username must be between 3 and 16 characters";
        exit(); 
    } else if (is_numeric($u[0])) {
        echo 'Username cannot begin with a number';
        exit();
    } else {
	// END FORM DATA ERROR HANDLING
	    // Begin Insertion of data into the database
		// Hash the password and apply your own mysterious unique salt
		$p_hash = md5(base64_encode($p));;

		// Add user info into the database table for the main site table
		$sql = "INSERT INTO users (username, email, password, gender, ip, signup, lastlogin)       
		        VALUES('$u','$e','$p_hash','$g','$ip',now(),now())";
		$query = mysqli_query($db_conx, $sql); 
		$uid = mysqli_insert_id($db_conx);
		echo "Sign Up Successful. ";
		echo '<h3><a href="login.php">Please Login</a></h3>';
		exit();
	}
	exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
		<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
		
		<title>WRMS</title>
		<style type="text/css">
				@import url('./Resources/css/chk.css');
		</style>
	<script type="text/javascript" src="./Resources/Js/jquery-1.10.1.min.js"></script>

<script src="js/main.js"></script>
<script src="js/ajax.js"></script>
<script>
function restrict(elem){
	var tf = _(elem);
	var rx = new RegExp;
	if(elem == "email"){
		rx = /[' "]/gi;
	} else if(elem == "username"){
		rx = /[^a-z0-9]/gi;
	}
	tf.value = tf.value.replace(rx, "");
}
function emptyElement(x){
	_(x).innerHTML = "";
}
function checkusername(){
	var u = _("username").value;
	if(u != ""){
		_("unamestatus").innerHTML = 'checking...';
		var ajax = ajaxObj("POST", "signup.php");
        ajax.onreadystatechange = function() {
	        if(ajaxReturn(ajax) == true) {
	            _("unamestatus").innerHTML = ajax.responseText;
	        }
        }
        ajax.send("usernamecheck="+u);
	}
}
function signup(){
	var u = _("username").value;
	var e = _("email").value;
	var p1 = _("pass1").value;
	var p2 = _("pass2").value;
	var g = _("gender").value;
	var status = _("status");
	if(u == "" || e == "" || p1 == "" || p2 == "" || g == ""){
		status.innerHTML = "Fill out all of the form data";
	} else if(p1 != p2){
		status.innerHTML = "Your password fields do not match";
	} else if( _("terms").style.display == "none"){
		status.innerHTML = "Please view the terms of use";
	} else {
		_("signupbtn").style.display = "none";
		status.innerHTML = 'please wait ...';
		var ajax = ajaxObj("POST", "signup.php");
        ajax.onreadystatechange = function() {
	        if(ajaxReturn(ajax) == true) {
	            if(ajax.responseText != "signup_success"){
					status.innerHTML = ajax.responseText;
					_("signupbtn").style.display = "block";
				} 
	        }
        }
        ajax.send("u="+u+"&e="+e+"&p="+p1+"&g="+g);
	}
}
function openTerms(){
	_("terms").style.display = "block";
	emptyElement("status");
}
/* function addEvents(){
	_("elemID").addEventListener("click", func, false);
}
window.onload = addEvents; */
</script>
</head>
<body>
<div id="wrap">
			<div id="top">
				<h1>Water Resource Monitoring System.</h1>
				<div class="topLinks">
					<ul>
						<li><a href="#">About Us</a></li>
						<li></li>
						<li><a href="#">Contact Us</a></li>
						<li></li>
						<li class="afterLogin"><a href="#">Profile Settings</a></li>
					</ul>
				</div>
				<div class="userDets">
					Welcome <span class="userName">XYZ!</span>
				</div>
			</div>
			<div id="middle" class="signUp">
<div id="pageMiddle">
			<form name="signupform" id="signupform" onsubmit="return false;">
			<table cellspacing="0" cellpadding="0" id="loginCtrls" class="center">
						<tr>
							<th colspan="2"><h3>Sign Up Here</h3></th>
						</tr>
						<tr>
							<td><form id="loginform" onSubmit="return false">Username:</td><td> <input id="username" type="text" onblur="checkusername()" onkeyup="restrict('username')" maxlength="16"/></td><td>
    <span id="unamestatus"></span></td></tr>
						<tr>
							<td>Email Address:</td><td colspan="2"><input id="email" type="text" onfocus="emptyElement('status')" onkeyup="restrict('email')" maxlength="88"/></td>
						</tr>
						<tr>
							<td>Create Password:</td><td colspan="2"><input id="pass1" type="password" onfocus="emptyElement('status')" maxlength="16"/></td>
						</tr>
						<tr>
							<td>Confirm Password:</td><td colspan="2"><input id="pass2" type="password" onfocus="emptyElement('status')" maxlength="16"/></td>
						</tr>
						<tr>
							<td>Gender:</td><td colspan="2">
							<select id="gender" onfocus="emptyElement('status')">
								<option value=""></option>
								<option value="m">Male</option>
								<option value="f">Female</option>
							</select></td>
						</tr>
						<tr>
							<td colspan="3"><a href="#" onclick="return false" onmousedown="openTerms()">
        View the Terms Of Use
      </a></td>
						</tr>
						<tr>
							<td colspan="3"></td>
						</tr>
					</table>
     <div id="terms" style="display:none; width:500px; margin:10px auto;">
      <h3>WRMS Terms Of Use</h3>
      <p>This is purely private owned website. The data projected in this are the authentic government data. The logging in person's IP address are monitored for the future references. By clicking on "Create Account" you accept for monitoring the IP address.</p>
		</div>		
		<div class="center" style="width:130px">
    <button id="signupbtn" onclick="signup()" >Create Account</button>
    <span id="status"></span>
		</div>
  </form>
</div>
<div id="footer">
			Created and maintained by Department Of Remote Sensing, Birla Institute Of Technology.
            <br/><br/>
			Valid CSS!
			<p>
			<a href="http://jigsaw.w3.org/css-validator/check/referer">
				<img style="border:0;width:88px;height:31px"
					src="http://jigsaw.w3.org/css-validator/images/vcss-blue"
					alt="Valid CSS!" />
			</a>
			</p>
		</div>
</body>
</html>