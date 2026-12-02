<html>
<body >
<table border=1>
   <tr>
	<th>Cunsumed Unit</th>
	<th>Rate/Unit</th>
   </tr>
   <tr>
	<td>0-100</td>
        <td>1.5</td>
   </tr>
   <tr>
	<td>101-200</td>
        <td>2.5</td>
   </tr>
   <tr>
	<td>201-300</td>
        <td>4</td>
   </tr>
   <tr>
	<td>300 above</td>
        <td>5</td>
   </tr>
  
</table><br>
<form method="post"action="">
Cunsumer Name   <input type="text" name="name" required>   <br><br>

Cunsumed Unit   <input type="number" name="cu" min="0" required>
<button type ="submit">Send</button>
</form>

<?php
if($_SERVER['REQUEST_METHOD']=='POST'){

$name=$_POST['name'];
$eb=(int)$_POST['cu'];


	if ($eb <= 100) {
        $bill = $eb * 1.5;
        }
	elseif ($eb <= 200) {
        $bill = (100 * 1.5)+ ($eb-100) * 2.5;
}
	elseif ($eb <= 300) {
        $bill = (100 * 1.5) + (100 * 2.5) + ($eb-200) * 4;
}
	else  {
        $bill = (100 * 1.5) + (100 * 2.5) + (100 * 4) + ($eb-300) * 5;
}

	echo "<center><div style='border:2px solid black; width:300px; padding:10px; text-align:center; background-color:tomato;'> KERALA STATE ELECTRICITY BOARD<br>
<br>
	 Cunsumer Name : " .$name; 
	echo"<br> Cunsumed Unit : " .$eb;
	echo"<br> Electricity Bill: Rs. " . $bill."</center></div>";
}
?>
</body>
</html>
