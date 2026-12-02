<?php
$num1=12;
$num2=34;
$num3=22;

if ($num1>=$num2 && $num1>=$num3)
{
	echo "Greatest Number is :" .$num1;
}
elseif ($num2>=$num1 && $num2>=$num3)
{
	echo "Greatest Number is :" .$num2;
}
else {
echo "Greatest Number is :" .$num3;
}
