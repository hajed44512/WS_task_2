<?php
session_start();

$result = "";

function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'];

    if (isset($_POST['hash'])) {
        $hashedPassword = hash_password($password);
        $_SESSION['hashedPassword'] = $hashedPassword;
        $result = $hashedPassword;

    } elseif (isset($_POST['verify'])) {
        if (isset($_SESSION['hashedPassword'])) {
            $isMatch = verify_password($password, $_SESSION['hashedPassword']);
            $result = $isMatch ? "Match" : "No Match"; // condition if 

        } else {
            $result = "No hashed password stored. Please hash a password first.";
        }
    }
}


?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Form Password Hashing</title>
</head>
<body>

    <h2>PHP Password Hashing Assignment 2</h2>

    <form action="" method="post">
        <label>password: </label><br>
        <input type="password" name="password" required><br>
        <input type="submit" name="hash" value="hash">
        <input type="submit" name="verify" value="verify">
    </form>

    <div class="result">
       <?php echo $result; ?>
    </div>

</body>
</html>
