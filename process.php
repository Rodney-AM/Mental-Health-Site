<?php

require "dbconntr.php";

if (isset($_POST['create_account'])) {

	$fname = $_POST['fname'];
	$lname = $_POST['lname'];
	$contact = $_POST['contact'];
	$email = $_POST['email'];
	$gender = $_POST['gender'];
	$username = $_POST['username'];
	$dob = date("Y-m-d", strtotime($_POST['dob']));
	$password = md5($_POST['password']);

	$sql = $connection->prepare("INSERT INTO users(fname,lname,contact,email,gender,username,dob,password)
		VALUES(?,?,?,?,?,?,?,?)");
	$sql->bind_param("ssssssss",$fname,$lname,$contact,$email,$gender,$username,$dob,$password);

	$result = $sql->execute();

	if ($result === true) {
		echo"<script> window.alert('Account created successfully. Go to Login');
		window.location.href = 'login.php'; 

		</script>";

	}
	else{
		echo"<script> window.alert('Something went wrong please try again'); 
		window.location.href = 'createacount.php';
		</script>";
	}

}


if (isset($_POST['loginbtn'])){

	$username = $_POST['username'];
	$password = md5($_POST['password']);

$sql = $connection->prepare("SELECT id,fname,lname,email,username FROM users WHERE username=? AND password=?");
$sql->bind_param("ss",$username,$password);
$sql->execute();
$sql->bind_result($id,$fname,$lname,$email,$username);
$sql->store_result();

$row = $sql->fetch();

if(!empty($row)){

		session_start();
	$_SESSION['login'] = true;
	$_SESSION['id'] = $id;
	$_SESSION['uname'] = $username;
	$_SESSION['email'] = $email;
	$_SESSION['names'] = $fname." ".$lname;

echo"<script> window.alert('Login successful!');
		window.location.href = 'home.php';

		</script>";
	exit; // stop here so the admin login check below doesn't override this redirect
	}

else{
		echo"<script> window.alert('Account not found please register first! or password and username are wrong '); 
		window.location.href = 'login.php';
		</script>";
	}

}

if (isset($_POST['create_account'])) {

	$fname = $_POST['fname'];
	$lname = $_POST['lname'];
	$contact = $_POST['contact'];
	$email = $_POST['email'];
	$gender = $_POST['gender'];
	$username = $_POST['username'];
	$dob = date("Y-m-d", strtotime($_POST['dob']));
	$password = md5($_POST['password']);

	$sql = $connection->prepare("INSERT INTO createaccount(fname,lname,contact,email,gender,username,dob,password)
		VALUES(?,?,?,?,?,?,?,?)");
	$sql->bind_param("ssssssss",$fname,$lname,$contact,$email,$gender,$username,$dob,$password);

	$result = $sql->execute();

	if ($result === true) {
		echo"<script> window.alert('Account created successfully. Go to Login');
		window.location.href = 'login.php'; 

		</script>";

	}
	else{
		echo"<script> window.alert('Something went wrong please try again'); 
		window.location.href = 'createacount.php';
		</script>";
	}

}


if (isset($_POST['loginbtn'])){

	$username = $_POST['username'];
	$password = md5($_POST['password']);

$sql = $connection->prepare("SELECT id,fname,lname,email,username FROM createaccount WHERE username=? AND password=?");
$sql->bind_param("ss",$username,$password);
$sql->execute();
$sql->bind_result($id,$fname,$lname,$email,$username);
$sql->store_result();

$row = $sql->fetch();

if(!empty($row)){

		session_start();
	$_SESSION['login'] = true;
	$_SESSION['id'] = $id;
	$_SESSION['uname'] = $username;
	$_SESSION['email'] = $email;
	$_SESSION['names'] = $fname." ".$lname;

echo"<script> window.alert('Login successful!');
		window.location.href = 'dashboard.php';

		</script>";
	exit;
	}

else{
		echo"<script> window.alert('Account not found please register first! or password and username are wrong '); 
		window.location.href = 'login.php';
		</script>";
	}

}

if (isset($_POST['psychaitrists_btn'])){

	$names = $_POST['names'];
	$contact = $_POST['contact'];
	$email = $_POST['email'];
	$gender = $_POST['gender'];
	$rcenter = $_POST['rcenter'];
	$expertise = $_POST['expertise'];
	$location = $_POST['location'];

	$stmt = $connection->prepare("INSERT INTO psychiatrists(names,contact,email,gender,rcenter,expertise,location) VALUES(?,?,?,?,?,?,?)");
	$stmt->bind_param("sssssss",$names,$contact,$email,$gender,$rcenter,$expertise,$location);
	$sql = $stmt->execute();

	if ($sql === true) {
		echo"<script> window.alert('Psychiatrist added successfully!');
		window.location.href = 'dashboard.php'; 

		</script>";

	}
	else{
		echo"<script> window.alert('Something went wrong please try again'); 
		window.location.href = 'add_psychaitrists.php';
		</script>";
	}
}

if (isset($_POST['users_btn'])) {
	$names = $_POST['names'];
	$contact = $_POST['contact'];
	$email = $_POST['email'];
	$gender = $_POST['gender'];
	$age = $_POST['age'];
	$dor = $_POST['dor'];
	$concern = $_POST['concern'];
	$location = $_POST['location'];

	$stmt = $connection->prepare("INSERT INTO users(names,contact,email,gender,age,dor,concern,location) VALUES(?,?,?,?,?,?,?,?)");
	$stmt->bind_param("ssssssss",$names,$contact,$email,$gender,$age,$dor,$concern,$location);
	$sql = $stmt->execute();

	if ($sql === true) {
		echo"<script> window.alert('User added successfully!');
		window.location.href = 'dashboard.php';

		</script>";
	}
	else{
		echo"<script> window.alert('Something went wrong please try again');
		window.location.href = 'add_users.php';
		</script>";
	}
}

if (isset($_POST['rcenters_btn'])) {
	$names = $_POST['names'];
	$contact = $_POST['contact'];
	$email = $_POST['email'];
	$dol = $_POST['dol'];
	$address = $_POST['address'];

	$stmt = $connection->prepare("INSERT INTO rcenters(rnames,contact,email,dol,address) VALUES(?,?,?,?,?)");
	$stmt->bind_param("sssss",$names,$contact,$email,$dol,$address);
	$sql = $stmt->execute();

	if ($sql === true) {
		echo "<script> window.alert('Rehabilitation center aded successfully!');
		window.location.href = 'dashboard.php';
		</script>";
	}
	else{
		echo "<script> window.alert('Something went wrong please try again');
		window.location.href = 'add_rcenters.php';
		</script>";
	}
}

if (isset($_POST['users_edit'])) {
	
	$names = $_POST['names'];
	$contact = $_POST['contact'];
	$email = $_POST['email'];
	$gender = $_POST['gender'];
	$age = $_POST['age'];
	$dor = $_POST['dor'];
	$concern = $_POST['concern'];
	$location = $_POST['location'];
	$id = $_POST['id'];

	$id = (int) $id;
	$stmt = $connection->prepare("UPDATE users SET names=?,contact=?,email=?,gender=?,age=?,dor=?,concern=?,location=? WHERE id=?");
	$stmt->bind_param("ssssssssi",$names,$contact,$email,$gender,$age,$dor,$concern,$location,$id);
	$sql = $stmt->execute();

	if ($sql === true) {
		echo"<script> window.alert('User updated successfully!');
		window.history.back();

		</script>";
	}
	else{
		echo"<script> window.alert('Something went wrong please try again');
		window.history.back();
		</script>";
	}


	}

// Appointment requests (requestappointment.php)
if (isset($_POST['submit'])) {

	$fname   = $_POST['fname'] ?? '';
	$lname   = $_POST['lname'] ?? '';
	$contact = $_POST['contact'] ?? '';
	$email   = $_POST['email'] ?? '';
	$gender  = $_POST['gender'] ?? '';
	$dob     = !empty($_POST['dob']) ? date("Y-m-d", strtotime($_POST['dob'])) : null;
	$date    = $_POST['date'] ?? '';
	$time    = $_POST['time'] ?? '';
	$reason  = $_POST['reason'] ?? '';

	$stmt = $connection->prepare("INSERT INTO appointments(fname,lname,contact,email,gender,dob,appt_date,appt_time,reason) VALUES(?,?,?,?,?,?,?,?,?)");
	$stmt->bind_param("sssssssss",$fname,$lname,$contact,$email,$gender,$dob,$date,$time,$reason);

	if ($stmt->execute()) {
		echo "<script> window.alert('Appointment request sent! We will contact you to confirm.');
		window.location.href = 'index.php';
		</script>";
	}
	else{
		echo "<script> window.alert('Something went wrong please try again');
		window.location.href = 'requestappointment.php';
		</script>";
	}
}
?>
