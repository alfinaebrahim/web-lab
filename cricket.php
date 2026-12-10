
<?php 
$indianplayers = array( "M S Dhoni", "Sachin Tendulkar", "Virat Kohli", "Ravindra Jadeja", "Mohammed Shami" ); 
echo "<table border='1'> 
<tr> 
	<th>SL NO</th> 
	<th>Player</th> 
</tr>";
$i = 1; 
foreach ($indianplayers as $Player) 
{
	 echo "<tr>"; 
	 echo "<td>$i</td>"; 
	 echo "<td>$Player</td>"; 
	 echo "</tr>"; 
	 $i++; 
} 
echo "</table>"; 
?>
