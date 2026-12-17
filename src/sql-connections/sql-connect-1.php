<?php

// including the MySQL connect parameters.
include('./db-creds.inc');
@error_reporting(0);
@$conn = mysql_connect($host, $dbuser, $dbpass);

// Check connection
if (!$conn) {
    echo "Failed to connect to MySQL: " . mysql_error();
    exit(0);
}

@mysql_select_db($dbname1, $conn) or die("Unable to connect to the database: $dbname1" . mysql_error());


$sql_connect_1 = "SQL Connect included";
