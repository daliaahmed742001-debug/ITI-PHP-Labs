<?php
$text = "hello track iti track";


print("Text Backwards: " . strrev($text) . "<br>");

$countTrack = substr_count($text, "track");
print("Found track $countTrack times <br>");

print("Occurrences of 'a': " . substr_count($text, "a") . "<br>");
print("Index of 'a': " . strpos($text, "a") . "<hr>");

$numbers = [22, 25, 28, 15, 27, 19, 13, 10, 0, 2, 1]; 

asort($numbers);
echo "Arranged: ";
foreach($numbers as $n) { echo $n . " "; }
echo "<br>";

echo "Highest: " . max($numbers) . "<br>";
echo "Lowest: " . min($numbers) . "<br>";
$s = array_sum($numbers);
$avg = $s / count($numbers);
echo "Total: $s | Mean: $avg <br>";

$e = array_filter($numbers, function($var){ return($var % 2 == 0); });
$o = array_filter($numbers, function($var){ return($var % 2 != 0); });
echo "Top Even: " . max($e) . " | Top Odd: " . max($o) . "<hr>";


$students = ["mohammed", "ahmed", "mahmoud", "yousef", "omar"];
sort($students);

echo "<table border='2' style='border-collapse:collapse'>";
echo "<tr><td><b>Index</b></td><td><b>Full Name</b></td></tr>";
for($i=0; $i < count($students); $i++) {
    echo "<tr><td>$i</td><td>$students[$i]</td></tr>";
}
echo "</table><hr>";


$users = [
    ["name"=>"hazem", "age"=>24, "address"=>"cairo"],
    ["name"=>"david", "age"=>22, "address"=>"menia"],
    ["name"=>"mahmoud", "age"=>25, "address"=>"shebin"]
];

echo "<table border='1' cellspacing='0' width='50%'>";
echo "<thead><tr><th>#</th><th>Name</th><th>Age</th><th>City</th></tr></thead>";
foreach($users as $key => $val) {
    echo "<tr>
            <td>$key</td>
            <td>{$val['name']}</td>
            <td>{$val['age']}</td>
            <td>{$val['address']}</td>
          </tr>";
}
echo "</table>";
?>