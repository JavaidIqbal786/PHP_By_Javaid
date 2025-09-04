<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Introduction to PHP</title>
</head>
<body>
    <div class="container">
        <?php
            //Echo is used to print something on screen
            echo "This is my first php website. PHP is an open source scripting language. PHP is not case sensitive.";
            echo "<br>"; // <br> is html tag used for line break
            
            //$ sign is used to declare variable
            $a = 50; // Each line of code must end with semi colon ;
            $b = 10;
            $x = "10" + 5; //In PHP +  acts as add operator not concatination operator
            echo "The value of x is: ", $x; 
            $x = "10" . 5; // . acts as concatination operator in php
            echo "<br>";
            echo "The value of x is: ", $x; 
            echo "<br>";

            //Operators in PHP
            echo "<h3>Arithematic Operators</h3>"; // html Heading tag used in php
            echo "The value of a + b is: ", $a + $b;
            echo "<br>";
            echo "The value of a - b is: ", $a - $b;
            echo "<br>";
            echo "The value of a * b is: ", $a * $b;
            echo "<br>";
            echo "The value of a / b is: ", $a / $b;
            echo "<br>";
            echo "The value of a % b is: ", $a % $b;

            //Note: you must have to put $ with varible where it comes otherwise error occours

            //Ternary Operator
            echo "<br>";
            echo "<h3>Ternary Operator</h3>";
            echo "The value of a==b is: ", ($a==$b) ? "True" : "False"; //if a==b is true then it will print true otherwise false

            echo "<h3>Assignment Operators</h3>";
            $var1 = $b; //assigning value of b to var1
            echo "Value of var1 is: ", $var1;
            echo "<br>";
            echo "Value of var1  += 1 is: ", $var1  += 1;
            echo "<br>";
            echo "Value of var1  -= 2 is: ", $var1  -= 2;
            echo "<br>";
            echo "Value of var1  *= 2 is: ", $var1  *= 2;
            echo "<br>";
            echo "Value of var1  /= 3 is: ", $var1  /= 3;
            echo "<br>";
            echo "Value of var1  %= 2 is: ", $var1  %= 2;
            echo "<br>";
            $greeting = "Hello ";
            echo "Value of greeting .= 'World' is: ", $greeting .= "World"; //concatination assignment operator
            echo "<br>";

            echo "<h3>Comparison Operators</h3>";
            echo"The value of a==b is: "; 
            echo var_dump($a==$b);    //var_dump() is a function used to return variable type and its vlaue
            echo "<br>";
            echo"The value of a!=b is: "; 
            echo var_dump($a!=$b);
            echo "<br>";
            echo"The value of a<=b is: "; 
            echo var_dump($a<=$b);
            echo "<br>";
            echo"The value of a>=b is: "; 
            echo var_dump($a>=$b);

            echo "<h3>Increment/Decrement Operators</h3>";
            echo "The vlaue of var1 is: ", $var1; //6
            echo "<br>";
            //Pre Increment/Decrement
            echo "The vlaue of ++var1 is: ", ++$var1; //7
            echo "<br>";
            echo "The vlaue of --var1 is: ", --$var1; //6
            echo "<br>";
            //Post Increment/Decrement
            echo "The vlaue of var1++ is: ", $var1++; //6 because it first prints old value then increment
            echo "<br>";
            echo "The vlaue of var1 is: ", $var1; //7
            echo "<br>";
            echo "The vlaue of var1-- is: ", $var1--; //7 because it first prints old value then decrement
            echo "<br>";
            echo "The vlaue of var1 is: ", $var1; //6

            echo "<h3>Logical Operators</h3>";
            /*
            and (&&)
            or (||)
            xor
            !
            */
            echo var_dump(5<=10 and 8>=12); //return true only if both conditions are true otherwise false
            echo "<br>";
            echo var_dump(5<=10 or 8>=12); //return true if any of conditions is true
            echo "<br>";
            echo var_dump(!(5<=10 and 8>=12)); // ! reverse the result
            echo "<br>";
            //xor return true if conditions result are different and false if conditions result are same
            echo var_dump(true xor true); // return false
            echo "<br>";
            echo var_dump(true xor false); // return true
            echo "<br>";
            echo var_dump(false xor false); // return false
            echo "<br>";
            echo var_dump(false xor true); // return true
            echo "<br>";
        ?>
    </div>
</body>
</html>