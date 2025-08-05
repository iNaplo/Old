
<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: index.html");
    exit();
}

$user = $_SESSION["user"];
$waitlist = json_decode(file_get_contents("waitlist.json"), true);

if (isset($_POST["action"])) {
    if ($_POST["action"] == "join" && !in_array($user, $waitlist)) {
        $waitlist[] = $user;
    } elseif ($_POST["action"] == "done" && in_array($user, $waitlist)) {
        $waitlist = array_values(array_diff($waitlist, [$user]));
    }
    file_put_contents("waitlist.json", json_encode($waitlist));
    header("Location: waitlist.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>الانتظار</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>أهلاً، <?php echo htmlspecialchars($user); ?>!</h2>
    <form method="POST">
        <button name="action" value="join">انضم للانتظار</button>
        <button name="action" value="done">DONE</button>
    </form>
</div>
</body>
</html>
