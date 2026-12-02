<html>
<head>
<title>Student Details</title>
</head>
<body>
<h2>List of S1 MCA Students</h2>
<?php
$students= array("Abinav","Nafi","Rushaid", "Avanthika", "Labeeba");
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