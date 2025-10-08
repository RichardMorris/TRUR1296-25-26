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
   <ul>
   <li><a href="simple.php">Simple version</a>
   <li><a href="slow.php">Slow version</a>
     <li><a href="safe.php">Safer verions with prepare statment</a>
     <li><a href="fast.php">Faster version with fewer queries</a>
   </ul>
 </body>
</html>