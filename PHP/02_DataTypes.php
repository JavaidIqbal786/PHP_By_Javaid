<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning PHP</title>
</head>
<body>
    <?php
        //Constant is a value that does not change. Constant is an identifier in php
        define('PI', 3.14);     //defining Constant in php

        //Primery Data types in PHP
        // Integer, String, Float, Boolean, Array, Object
        echo "<h3>Data Types</h3>";
        $var = "This is a string";
        echo var_dump($var);
        echo"<br>";
        $var = 67;
        echo var_dump($var);
        echo"<br>";
        $var = 7.125;
        echo var_dump($var);
        echo"<br>";
        $var = true;
        echo var_dump($var);
        echo"<br>";
        echo PI;
    ?>
</body>
</html>