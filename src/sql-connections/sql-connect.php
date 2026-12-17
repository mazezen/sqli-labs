<?php

// including the MySQL connect parameters.
include("../sql-connections/db-creds.inc");
@error_reporting(0);
@$conn = mysql_connect($host, $dbuser, $dbpass);

if (!$conn)
    echo "Faile to connect to MySQL: " . mysql_error();

@mysql_select_db($dbname, $conn) or die("Unable to connect to the database: $dbname");

$sql_connect = "SQL Connect included";

############################################
# For Less-24
$form_title_in = "Please Login to Continue";
$form_title_ns = "New User";
$feedback_title_ns = "New User";
$form_title_ns = "Less-24";

############################################
