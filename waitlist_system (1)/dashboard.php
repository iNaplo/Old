
<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $users = json_decode(file_get_contents("users.json"), true);

    if (isset($users[$username]) && $users[$username] === $password) {
        $_SESSION["user"] = $username;
        header("Location: waitlist.php");
        exit();
    } else {
        echo "بيانات الدخول غير صحيحة.";
    }
}
?>
