
<html>
<body>

<form style="border:2px solid black; width:300px; padding:20px; text-align:center;"
method="post" action="">

<h1>STUDENTS REGISTRATION</h1>

<label for="name">Name:</label>
<input type="text" id="name" name="name" required><br><br>

<label for="number">Mobile:</label>
<input type="number" id="number" name="mobile" required><br><br>

<label for="email">Email:</label>
<input type="email" id="email" name="email" required><br><br>

<input type="submit" id="submit" value="Submit">
<input type="reset" id="reset" value="Reset">

</form>

<?php

if($_SERVER['REQUEST_METHOD']=='POST'){

$name=$_POST['name'];
$mobile=$_POST['mobile'];
$email=$_POST['email'];

$valid=true;

if(!preg_match("/^[a-zA-Z ]+$/",$name))
{
    echo "<br>Enter a valid name";
    $valid=false;
}

if(!preg_match("/^[0-9]{10}$/",$mobile))
{
    echo "<br>Enter a valid number";
    $valid=false;
}

if(!filter_var($email,FILTER_VALIDATE_EMAIL))
{
    echo "<br>Invalid Email Address";
    $valid=false;
}

if($valid)
{
    echo "<br>Registration Successful!";
}

}

?>

</body>
</html>
