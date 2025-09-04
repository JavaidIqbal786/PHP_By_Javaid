<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning PHP</title>
</head>
<body>
    <?php
        $str = "I am learning php";
        echo $str;
        echo "<br>Length of string is: ". strlen($str); //returns string length
        echo "<br>Number of words in string is: ". str_word_count($str); //returns number of words
        echo "<br>Reverse of string is: ". strrev($str); // reverse the string
        echo "<br>Search for php in string is: ". strpos($str, "php"); //returns position of word in string
        echo "<br>Replacing php with laravel. ". str_replace("php", "laravel", $str);
    ?>
</body>
</html>