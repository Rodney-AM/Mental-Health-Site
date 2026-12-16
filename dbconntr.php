<?php

// Reads settings from environment variables (Docker / Codespaces).
// Falls back to the usual XAMPP/WAMP defaults, so it still works there too.
$server     = getenv('DB_HOST') ?: "localhost";
$dbname     = getenv('DB_NAME') ?: "trial";
$dbuser     = getenv('DB_USER') ?: "root";
$dbpassword = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : "";

$connection = mysqli_connect($server, $dbuser, $dbpassword, $dbname);

if(mysqli_connect_error()){
	echo "Server connection error".mysqli_connect_errno();
}

?>
