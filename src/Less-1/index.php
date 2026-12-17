<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Less-1 **Error Based - String**</title>
</head>

<body bgcolor="#000000">
    <div style="margin-top:70px;color:#FFF; font: size 23px; text-align:center">
        Welcome&nbsp;&nbsp;
        <font color="#FF0000"> Dhakkan </font><br>
        <font size="3" color="#FFFF00">
    </div>

    <?php
    include('../sql-connections/sql-connect.php');
    error_reporting(0);
    // take the variables
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        // logging the connection parameters to a file for analysis.
        $fp = fopen('result.txt', 'a');
        fwrite($fp, "ID: " . $id . "\n");
        fclose($fp);

        $sql = "SELECT * FROM users WHERE id='$id' LIMIT 0, 1";
        echo "SQL: " . $sql;
        echo "<br><br>\n";
        $result = mysql_query($sql);
        $row = mysql_fetch_array($result);

        if ($row) {
            echo "<font size='5' color='#99FF00'>";
            echo "Your Login name: " . $row['username'];
            echo "<br>";
            echo 'Your Password: ' . $row['password'];
            echo "</font>";
        } else {
            echo '<font color= "#FFFF00">';
            print_r(mysql_error());
            echo "</font>";
        }
    } else {
        echo "Please input the ID as parameter with numberic value";
    }
    ?>
    </font>
    </div></br></br></br>
    <center>
        <img src="../images/Less-1.jpg" />
    </center>
</body>

</html>
