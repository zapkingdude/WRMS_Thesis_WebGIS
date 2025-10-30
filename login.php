<?php
include_once("php_includes/check_login_status.php");
// If user is already logged in, header away
if($user_ok == true){
	header("location: index.php");
    exit();
}
?>
<?php
// AJAX CALLS THIS LOGIN CODE TO EXECUTE
if(isset($_POST["e"]))
{
	// CONNECT TO THE DATABASE
	include_once("php_includes/db_conx.php");
	// GATHER THE POSTED DATA INTO LOCAL VARIABLES AND SANITIZE
	$e = mysqli_real_escape_string($db_conx, $_POST['e']);
	$p = md5(base64_encode($_POST['p']));
	// GET USER IP ADDRESS
    $ip = preg_replace('#[^0-9.]#', '', getenv('REMOTE_ADDR'));
	// FORM DATA ERROR HANDLING
	if($e == "" || $p == ""){
		echo "login_failed";
        exit();
	} 
	else 
	{
	// END FORM DATA ERROR HANDLING
		$sql = "SELECT id, username, password FROM users WHERE email='$e' LIMIT 1";
        $query = mysqli_query($db_conx, $sql);
        $row = mysqli_fetch_row($query);
		$db_id = $row[0];
		$db_username = $row[1];
        $db_pass_str = $row[2];
		if($p != $db_pass_str)
		{
			echo "login_failed";
            exit();
		} 
		else 
		{
			// CREATE THEIR SESSIONS AND COOKIES
			$_SESSION['userid'] = $db_id;
			$_SESSION['username'] = $db_username;
			$_SESSION['password'] = $db_pass_str;
			setcookie("id", $db_id, strtotime( '+30 days' ), "/", "", "", TRUE);
			setcookie("user", $db_username, strtotime( '+30 days' ), "/", "", "", TRUE);
    		setcookie("pass", $db_pass_str, strtotime( '+30 days' ), "/", "", "", TRUE); 
			// UPDATE THEIR "IP" AND "LASTLOGIN" FIELDS
			$sql = "UPDATE users SET ip='$ip', lastlogin=now() WHERE username='$db_username' LIMIT 1";
            $query = mysqli_query($db_conx, $sql);
			echo "success";
		    exit();
		}
	}
	exit();
}
?>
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
function emptyElement(x){
	_(x).innerHTML = "";
}
function login(){
	var e = _("email").value;
	var p = _("password").value;
	if(e == "" || p == ""){
		_("status").innerHTML = "Fill out all of the form data";
	} else {
		_("loginbtn").style.display = "none";
		_("status").innerHTML = 'please wait ...';
		var ajax = ajaxObj("POST", "login.php");
        ajax.onreadystatechange = function() 
		{
	        if(ajaxReturn(ajax) == true) 
			{
				var response = ajax.responseText;
	            if(response == "login_failed")
				{
					_("status").innerHTML = "Login unsuccessful, please try again.";
					_("loginbtn").style.display = "block";
				} 
				if (response == "success")
				{
					 window.location = "index.php";
				}
				else 
				{
//					_("status").innerHTML = "Login unsuccessful, please try again.";
					_("status").innerHTML = response;
					_("loginbtn").style.display = "block";
				}
	        }
        }
        ajax.send("e="+e+"&p="+p);
	}
}
</script>
</head>

<body>
<div id="wrap">
			<div id="top">
				<h1><a href="index.php">Water Resource Monitoring System.</a></h1>
				<div class="topLinks">
					<ul>
						<li><a href="index.php">Home</a></li>
						<li></li>
						<li><a href="#">About Us</a></li>
						<li></li>
						<li><a href="#">Contact Us</a></li>
						<li></li>
					</ul>
				</div>
			</div>
			<div id="middle" class="others">
				<div id="loginFrame">
				<!-- LOGIN FORM -->
				
					<table cellspacing="0" cellpadding="0" id="loginCtrls" class="center">
						<tr>
							<th colspan="2"><h3>Log In Here</h3></th>
						</tr>
						<tr>
							<td><form id="loginform" onSubmit="return false">Email Address:</td><td><input type="text" id="email" onFocus="emptyElement('status')" maxlength="88"/></td></tr>
						<tr>
							<td>Password:</td><td><input type="password" id="password" onFocus="emptyElement('status')" maxlength="100"/></td>
						</tr>
						<tr>
							<td colspan="2" align="center"><button id="loginbtn" onClick="login()">Log In</button> </td>
						</tr>
						<tr>
							<td colspan="2"><p id="status"></p><a href="#">Forgot Your Password?</a></form></td>
						</tr>
						<tr>
							<td colspan="2" style="padding:5px 0px 5px 5px">Don't have an account? <a href="signup.php">Sign Up</a> in seconds for in detail access to the statistics.</td>
						</tr>
					</table>
				</div>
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
	</div>
</body>
</html>