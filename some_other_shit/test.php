<?php
function checkAndecho($value, $text) {
    var_dump($value);
    echo($text . $value);
    echo("<br></br>");
}

// 1. Integer
$age = 25;
checkAndecho($age, "Age: ");

// 2. Float
$price = 19.99;
checkAndecho($price, "Price: ");

// 3. Boolean
$isStudent = true;
checkAndecho($isStudent, "Is Student: ");

// 4. Array
$colors = array("Red","Green","Blue");
checkAndecho($colors, "Colors: ");

// 5. Null
$address = NULL;
checkAndecho($address, "Address: ");

// 6. String
$name = "John Doe";
checkAndecho($name," Name: ");


/////Auto Conversion
$numberString = "25";
checkAndecho($numberString, "Number String: ");
checkAndecho((int) $numberString,"Number String to Integer: ");

?>
<form method="POST">
    <input type="text" name="numberString" placeholder="Enter number as string">
    <input type="text" name="age" placeholder="Enter your age">
    <input type="submit" value="Submit">
</form>
<?php
if (isset($_POST['numberString']) && isset($_POST['age'])) {
    $numberString = $_POST['numberString'];
    $age = $_POST['age'];

    echo("Вы ввели: " . $numberString);
    echo("<br></br>");
    
    echo("Ваш возраст: " . $age);
    echo("<br></br>");
}
?>