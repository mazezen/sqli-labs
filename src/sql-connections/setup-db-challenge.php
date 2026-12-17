<html>

<head>
</head>

<body bgcolor="#000000">
    <?php
    echo "<br><br>\n";
    echo "[*]................... setup db challenge ...................[*]";
    echo "<br><br>\n";
    // including the MySQL connection parameters
    include('./db-creds.inc');

    @error_reporting(0);
    if (isset($_GET['id']))
        $id = $_GET['id'];
    echo $id;
    echo "<br><br>\n";

    // check connection
    @$conn = mysql_connect($host, $dbuser, $dbpass);
    if (!$conn) {
        echo "Failed to connect to MySQL: " . mysql_error();
    }

    echo "dbname1: " . $dbname1;
    echo "<br><br>\n";
    // purging old database for challenges
    $sql = "DROP DATABASE IF EXISTS $dbname1";
    if (mysql_query($sql)) {
        echo "[*]...................Old database purged if exists.";
        echo "<br><br>\n";
    } else {
        echo "[*]...................Error purging database: " . mysql_error();
        echo "<br><br>\n";
    }

    // Creating new database for challenges
    $sql = "CREATE DATABASE $dbname1 CHARACTER set `gbk` ";
    if (mysql_query($sql)) {
        echo "[*]...................Creating new database successfully";
        echo "<br><br>\n";
    } else {
        echo "[*]...................Error Creating database: " . mysql_error();
        echo "<br><br>\n";
    }

    include('./functions.php');

    echo "table: " . $table;
    echo "<br><br>\n";
    // Creating table
    $sql = "CREATE TABLE IF NOT EXISTS $dbname1.$table
    (
        id int(2) UNSIGNED NOT NULL DEFAULT 1,
        sessid CHAR(32) PRIMARY KEY NOT NULL,
        $secret_key CHAR(32) NOT NULL,
        tryy INT(11) UNSIGNED NOT NULL DEFAULT 0
    )";
    if (mysql_query($sql)) {
        echo "[*]...................Creating New Table '$table' successfully";
        echo "<br><br>\n";
    } else {
        echo "[*]...................Error Creating Table: " . mysql_error();
        echo "<br><br>\n";
    }

    // Creating random key
    // characterset for generating random data
    $characters = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
    $sec_key = num_gen(24, $characters);
    $hash = md5(rand(0, 100000));

    // inserting Dumy data into table
    $sql = "INSERT INTO $dbname1.$table VALUES(1, '$hash', '$sec_key', 0)";
    if (mysql_query($sql)) {
        echo "[*]...................Inseted data correctly into table '$table'";
        echo "<br><br>\n";
    } else {
        echo "[*]...................Error inserting data: " . mysql_error();
        echo "<br><br>\n";
    }

    echo "[*]...................Insert secret key '$secret_key' into table";
    echo "<br><br>\n";

    if (isset($id))
        header("refresh:0;url=$id");
    ?>
</body>

</html>
