<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning PHP</title>
</head>
<body>
    <?php
        //Array in PHP
        $languages = array("python", "c++", "php", "java", "kotlin");
        echo $languages[2]; //print php
        echo "<br>";
        echo count($languages); //Count number of elements in array
        echo "<br>";
        echo var_dump($languages); //Print all elements with datatype
        echo "<br>";
        echo print_r($languages, true); //Print all elements in array
        echo "<br>";
        $str = "I am Great!";
        $arr = explode(" ", $str); //Convert string to array
        echo print_r($arr, true);
        echo "<br>";

        //Loops in PHP
        //1. For Loop
        echo"<br><b>Using For Loop</b>";
        for($i = 0; $i <=4; $i++){
            echo "<br>", $languages[$i];
        }

        //2. While Loop
        echo"<br><b>Using While Loop</b>";
        $a = 0;
        while ($a < count($languages)) {
            echo "<br>", $languages[$a];
            $a++;
        }

        //3. Do While Loop
        echo"<br><b>Using Do While Loop</b>";
        $a = 0;
        do {
            echo "<br>", $languages[$a];
            $a++;
        } while ($a < count($languages));

        //4. For Each Loop
        echo"<br><b>Using For Each Loop</b>";
        foreach($languages as $key => $values){ //key is index and values is element
            echo "<br>",$key, " ", $values;
        }
    ?>
</body>
</html>