<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning PHP</title>
</head>
<body>
    <?php
        //Function
        function show(){
            echo "Hello World!<br>";
        }
        show(); //Calling a function

        //Function to add two numbers
        function sum($a, $b){
            echo "Sum of a + b is: ", $a + $b;
        }
        sum(5, 7);

        //Function to print odd numbers between 1 to 20
        function odds(){
            for ($i=1; $i <= 20; $i++) { 
                if (!($i%2==0)) {
                    echo "<br>", $i;
                }
            }
        }
        odds();

    ?>
</body>
</html>