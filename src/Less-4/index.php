<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Less - 4 **Error Based - DoubleQuotes String**</title>
</head>

<body bgcolor="#000000">
    <div style=" margin-top:60px;color:#FFF; font-size:23px; text-align:center">Welcome&nbsp;&nbsp;&nbsp;<font color="#FF0000"> Dhakkan </font><br>
        <font size="3" color="#FFFF00">

            <?php
            include("../sql-connections/sql-connect.php");
            error_reporting(0);

            if (isset($_GET["id"])) {
                $id = $_GET['id'];
                // logging the connectin parameters to a file for analysis.
                $fp = fopen('result.txt', 'a');
                fwrite($fp, 'ID:' . $id . "\n");
                fclose($fp);

                // connectivity
                $id = '"' . $id . '"';
                $sql = "SELECT * FROM users WHERE id=($id) LIMIT 0,1";
                $result = mysql_query($sql);
                $row = mysql_fetch_array($result);


                if ($row) {
                    echo "<font size = '5' color = '#99ff00'>";
                    echo "Your Login Name: " . $row['username'];
                    echo "<br>";
                    echo "Your Password: " . $row['password'];
                    echo "</font>";
                } else {
                    echo "<font color='#ffff00'>";
                    print_r(mysql_error());
                    echo "</font>";
                }
            } else {
                echo "Please input the ID as parameter with numeric value";
            }

            ?>
        </font>
    </div></br></br></br>
    <center>
        <img src="../images/Less-4.jpg" />
    </center>
</body>

</html>
