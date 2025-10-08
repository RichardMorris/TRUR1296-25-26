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

// build a php array of days
// An agregate query, ordering comes form the enum datatype, 
// it will be wrong if days are sorted alphabetically
$result = $mysqli->query(" SELECT `Day` FROM `timetable` GROUP BY `Day` ORDER BY `Day` ");
$days = array();
foreach ($result as $row) {
   array_push($days,$row['Day']);
}
// Build an array of  hours
$hours = array( "09:00", "10:00","11:00","12:00","13:00","14:00","15:00","16:00","17:00","18:00","19:00","20:00","21:00","22:00");

// use a php 2D array to hold all the data

$activities = array();
foreach($hours as $hour) {
   $activities[$hour] = array();
}

// get all the activities in a single query
// needs to use a function to format time correctly
// we use AS to define an alias for the element
$result = $mysqli->query(" SELECT TIME_FORMAT(`Time`,'%H:%i') AS HM, Day, `Activity`  FROM `timetable`");

foreach($result as $row) {
   $activities[$row['HM']][$row['Day']] = $row['Activity'];
}

// start the table
echo "<table border=1>\n";
// generate the header row
echo "<td>&nbsp;</td>\n"; // first header blank
foreach($days as $day) {
   echo "<th>" . $day . "</th>\n";
}
echo "</tr>\n";

// now generate a row for each hour
foreach($hours as $hour) {

   echo "<tr>\n";
   echo "<th>" . $hour . "</th>\n";

   $time_arr = $activities[$hour];
   foreach($days as $day) {
      if(empty($time_arr[$day])) {
         echo "<td>&nbsp;</td>\n";
      } else {
         echo "<td>" . $time_arr[$day] . "</td>\n";
      }
   }
   echo "</tr>\n";

}

echo "</table>\n";
?>
   </div>
 </body>
</html>