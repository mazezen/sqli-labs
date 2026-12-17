<?php
include 'db-creds.inc';
include 'sql-connect-1.php';
include 'functions.php';

$tab = table_name();
echo $tab;
echo "<br><br>\n";
$col = column_name(2);
print_r($col);
echo "<br><br>\n";
$data = data($tab, $col);
print_r($data);
echo "<br><br>\n";

next_try();

$data = view_attempts();
print_r($data);
