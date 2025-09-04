
<?php
$insert = false;

if (isset($_POST['name'])) {
    $server = "localhost";
    $username = "root";
    $password = "";
    $database = "travel_form"; // ✅ new database name

    $con = mysqli_connect($server, $username, $password, $database);

    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $description = $_POST['description'] ?? '';

    $sql = "INSERT INTO `travel` (`name`, `age`, `gender`, `address`, `contact`, `other`, `dt`) 
            VALUES ('$name', '$age', '$gender', '$address', '$contact', '$description', current_timestamp());";

    if ($con->query($sql) === true) {
        $insert = true;
    } else {
        echo "ERROR: $sql <br>" . $con->error;
    }

    $con->close();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Soon Valley Trip Registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1 class="main-heading">Welcome to Soon Valley!</h1>
  <p class="sub-heading">Enter your details and submit the form to confirm your participation in the trip.</p>

  <?php if ($insert) {
      echo '<div class="success-message">Thank you! Your form has been submitted successfully.</div>';
  }
  ?>
  <div class="form-box">
    <form action="index.php" method="post">
      <input type="text" name="name" placeholder="Enter your name" required>
      <input type="number" name="age" placeholder="Enter your age" required>
      <input type="text" name="gender" placeholder="Enter your gender" required>
      <input type="text" name="address" placeholder="Enter your address" required>
      <input type="tel" name="contact" placeholder="Enter your contact number" required>
      <textarea name="details" placeholder="Enter other details here"></textarea>
      <button type="submit">Submit</button>
    </form>
  </div>
</body>
</html>
