<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    
    echo "<h2>User Information:</h2>";
    echo "Name: " . $first . " " . $last . "<br>";
    echo "City: " . $_POST['user_country'] . "<br>";
    echo "Sex: " . $_POST['sex'] . "<br>";
    
    if(isset($_POST['hobbies'])) {
        echo "Experience: " . implode(", ", $_POST['hobbies']) . "<br>";
    }
    echo "Login: " . $_POST['username'] . "<br>";
    echo "Dept: " . $_POST['department'] . "<hr>";
}
?>

<form action="D lab1 part2.php" method="POST">
    <label>First Name:</label> <input type="text" name="first_name"><br>
    <label>Last Name:</label> <input type="text" name="last_name"><br>
    <label>Address:</label> <br>
    <textarea name="addr_info" rows="3"></textarea><br>
    
    Country: 
    <select name="user_country">
        <option>Egypt</option>
        <option>Germany</option>
    </select><br>

    Gender: 
    <input type="radio" name="sex" value="Male"> Male
    <input type="radio" name="sex" value="Female"> Female <br>

    Skills: 
    <input type="checkbox" name="hobbies[]" value="PHP"> PHP
    <input type="checkbox" name="hobbies[]" value="J2SE"> J2SE <br>

    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    Department: <input type="text" name="department" value="OpenSource" readonly><br>

    <button type="submit">Send</button>
    <button type="reset">Clear</button>
</form>