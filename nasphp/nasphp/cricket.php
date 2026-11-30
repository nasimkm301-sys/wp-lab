<html>
<head>
 <title>Student Details</title>
</head>
<body>
<h2>List of Cricket Players</h2>
<?php
$students = array("cptain rushaid", " batsman nafi", "bowler fadi", "imp-nihad");
echo "<table border='1'>";
echo "<tr>";
echo "<th>Sl. No</th>";
echo "<th>player Name</th>";
echo "</tr>";
for ($i = 0; $i < count($students); $i++)
{
 echo "<tr>";
 echo "<td>" . ($i + 1) . "</td>";
 echo "<td>" . $students[$i] . "</td>";
 echo "</tr>";
}
echo "</table>";
?>
</body>
</html>