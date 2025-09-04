<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning PHP</title>
</head>
<style>
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    .container{
        max-width: 80%;
        color: white;
        Background-color: red;
        margin: auto;
        padding: 20px;
    }
</style>
<body>
    <div class="container">
        <p><b>Designation</b></p>
        <?php
            $age = 36;
            if($age >=25 && $age <= 35){
                echo "Lecturer!";
            }else if($age >= 36 && $age <= 45) {
                echo "Assestent Professor!";
            }else if($age >= 46 && $age <= 60) {
                echo "Professor";
            }else if($age >= 61){
                echo "Retired!";
            }else {
                echo "Invalid Age!";
            }
        ?>
    </div>
</body>
</html>