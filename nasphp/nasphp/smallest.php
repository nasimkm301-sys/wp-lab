<?php
$num1=2304;
$num2=2398;
$num3=2130;

if ($num1<=$num2 && $num1<=$num3)
{
	echo "Smallest Number is :" .$num1;
}
elseif ($num2<=$num1 && $num2<=$num3)
{
	echo "Smallest Number is :" .$num2;
}
else {
echo "Smallest Number is :" .$num3;
}
