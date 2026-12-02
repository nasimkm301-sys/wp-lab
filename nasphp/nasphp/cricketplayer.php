<html>
<head>
<title>Cricket player Details</title>
</head>
<body>
<h2>List of Cricket Players</h2>
<?php
$students= array("Kohli","Sanju","Doni", "Hardik", "Rohith");
echo "<table border='1'>";

echo"<tr>";
echo"<th>Sl.No</th>";
echo"<th>Students Name</th>";
echo"</tr>";

for ($i=0;$i<count($students);$i++)
{
 echo"<tr>";
 echo"<td>".($i+1)."</td>";
 echo"<th>".$students[$i]."</td>";
 echo"</tr>";
}
echo"</table>"
?>
</body>
</html>