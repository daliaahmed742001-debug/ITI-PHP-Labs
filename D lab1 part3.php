<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $f_name = $_POST['first_name'];
    $l_name = $_POST['last_name'];
    
    $prefix = "Mr/Miss"; 
    if($_POST['sex'] == "Male") { $prefix = "Mr"; } 
    else if($_POST['sex'] == "Female") { $prefix = "Miss"; }

    echo "<h2>Thanks " . $prefix . " " . $f_name . " " . $l_name . "</h2>";
    echo "<p>Please Review Your Information:</p>";
    echo "Name: " . $f_name . " " . $l_name . "<br>";
    echo "Address: " . $_POST['addr'] . "<br>";
    
    echo "Your Skills: <br>";
    if(isset($_POST['hobbies'])) {
        foreach($_POST['hobbies'] as $item) {
            echo "- " . $item . "<br>";
        }
    }
    
    echo "Department: " . $_POST['department'];
} else {
?>
    <form action="lab1 part3.php" method="POST">
        First Name: <input type="text" name="first_name"><br>
        Last Name: <input type="text" name="last_name"><br>
        Address: <input type="text" name="addr"><br>
        Gender: 
        <input type="radio" name="sex" value="Male"> Male
        <input type="radio" name="sex" value="Female"> Female<br>
        Skills: 
        <input type="checkbox" name="hobbies[]" value="PHP"> PHP
        <input type="checkbox" name="hobbies[]" value="J2SE"> J2SE<br>
        Dept: <input type="text" name="department" value="OpenSource" readonly><br>
        <button type="submit">Submit Data</button>
    </form>
<?php
}
?>