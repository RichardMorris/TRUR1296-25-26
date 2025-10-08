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
$hours = array( "9:00", "10:00","11:00","12:00","13:00","14:00","15:00","16:00","17:00","18:00","19:00","20:00","21:00");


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

   foreach ($days as $day) {

      // use a query to find entries for that slot
      $res2 = $result = $mysqli->query(" SELECT `Activity` FROM `timetable` WHERE `Day` = '" . $day . "' AND `TIME` ='" . $hour . "'");
      
      $numrows = $res2->num_rows;
      if($numrows==0) { // if nothing is found
         echo "<td>&nbsp;</td>\n";
      } else { 
         // if one or more activities is found 
         echo "<td>"; 
         for($i=0; $i<$numrows;++$i) {
            $row = $result->fetch_assoc();
            echo $row['Activity'];
            // If there are multiple activies have each on a separate line
            // Won't actually happen here as (Day,Time) is a primary key preventing duplicates
            if($i<$numrows-1) echo "<br/>"; 
         }
         echo "</td>\n";
      }

   }
   echo "</tr>\n";

}

echo "</table>\n";
?>
   </div>
 </body>
</html>