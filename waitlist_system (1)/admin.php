
<?php
session_start();
$waitlist = json_decode(file_get_contents("waitlist.json"), true);
$users = json_decode(file_get_contents("users.json"), true);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["action"] == "remove" && isset($_POST["username"])) {
        $waitlist = array_values(array_diff($waitlist, [$_POST["username"]]));
        file_put_contents("waitlist.json", json_encode($waitlist));
    } elseif ($_POST["action"] == "add_user") {
        $users[$_POST["new_username"]] = $_POST["new_password"];
        file_put_contents("users.json", json_encode($users));
    }
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>لوحة الإدارة</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>قائمة الانتظار</h2>
    <ul>
        <?php foreach ($waitlist as $w): ?>
            <li><?php echo htmlspecialchars($w); ?>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="username" value="<?php echo $w; ?>">
                    <button name="action" value="remove">إزالة</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>

    <h3>إضافة مستخدم جديد</h3>
    <form method="POST">
        <input type="text" name="new_username" placeholder="اسم المستخدم" required>
        <input type="text" name="new_password" placeholder="كلمة المرور" required>
        <button name="action" value="add_user">إضافة</button>
    </form>
</div>
</body>
</html>
