<?php
//connecting to database
include 'connection.php';

if (isset($_POST["btn"])) {
  //retrieving form data
  $email = $_POST["email"];
  $password = $_POST["password"];

  //db insertion
  $stmt = mysqli_prepare($con, "SELECT * FROM admin WHERE email=? AND password = ?");
  mysqli_stmt_bind_param($stmt, "ss", $email, $password);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  if (mysqli_num_rows($result) > 0) {
    //get the user data
    $user_data = [];
    while ($row = mysqli_fetch_assoc($result)) {
      if ($row["email"] == $email) {
        $user_data[0] = $row["email"];
        $user_data[1] = $row["name"];
        $user_data[2] = $row["src"];
        $user_data[3] = "admin";
        $user_data[4] = $row["date"];
      }
    }
    //save the cookies on browser
    setcookie("user_data", json_encode($user_data), time() + (86400 * 30), "/");

    // successfully redirect to hompage
    header("Location: http://localhost/eLibrary/index.php");
  } else {
    // error . redirect to login page again
    header("Location: http://localhost/eLibrary/admin_login.php");
  }
}
