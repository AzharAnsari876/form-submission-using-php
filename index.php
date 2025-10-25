<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form action="" method="POST">
    Enter Your Name: <input type="text" name="fullname">
    <br><br>
    Enter Your Number: <input type="number" name="number">
    <br><br>
    Enter Email Address: <input type="email" name="email">
    <br><br>
    <button type="submit" name="submit">Submit</button>
    <br><br><br>
    <h1>Upload Image</h1>

</form>
<?php
if (isset($_POST['submit'])){
    $name = $_POST['fullname'];
    $num = $_POST['number'];
    $emil = $_POST['email'];


    echo "Your name is: " . $name;
    echo "<br>";
    echo "Your number is: " . $num;
    echo "<br>";
    echo "Your email is: " . $emil;
    echo "<br>";
}
?>



</div>

</body>
</html>