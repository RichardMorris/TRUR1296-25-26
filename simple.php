<!DOCTYPE html>
<html>
 <head>
   <title>This is a title</title>
 </head>
<?php
$mysqli = mysqli_connect("localhost:3306","webserver","Password1%","test") 
    or die("Could not connect to mySQL database");
?>
 <body>
   <div>



<?php

// 
$result = $mysqli->query(" SELECT * FROM `timetable`");

echo "<ul>\n";
foreach ($result as $row) {
   
   echo "<li>" . $row['Day'] .  " " . $row['Time'] . " " . $row['Activity'] . "</li>\n";
}

echo "</ul>\n";

?>
   </div>
 </body>
</html>