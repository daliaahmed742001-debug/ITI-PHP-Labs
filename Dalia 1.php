<?php
echo "Welcome to php";
echo "<br>";

$val1 = 5;
$text = 'Welcome';
$status = True;

echo gettype($val1) . "<br>";
echo gettype($text) . "<br>";
echo gettype($status) . "<br>";

for ($num = 0; $num <= 15; $num++) {
    echo $num . " ";
}
echo "<br>";

$counter = 0;
while ($counter <= 15) {
    echo $counter . " ";
    $counter = $counter + 1;
}
echo "<br>";

define("MY_ITI", "ITI");
echo MY_ITI . "<br>";

echo isset($val1);
echo "<br>";
echo empty($text);
echo "<br>";

$num_a = 30;
$num_b = 30;
$result = $num_a + $num_b;

if ($result > 50) {
    echo "Accepted";
} else {
    echo "Not accepted";
}

echo "<br>";
echo "<table border='1'>
<tr><td>Salary of Mr. A is</td><td>1000$</td></tr>
<tr><td>Salary of Mr. B is</td><td>1200$</td></tr>
<tr><td>Salary of Mr. C is</td><td>1400$</td></tr>
</table>";
?>