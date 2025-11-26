<?php
session_start();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userInput = trim($_POST['captcha'] ?? '');
    if (isset($_SESSION['captcha']) && strcasecmp($userInput, $_SESSION['captcha']) === 0) {
        $message = "Корректно!";
    } else {
        $message = "Некорректно!";
    }
    unset($_SESSION['captcha']);
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Пример CAPTCHA</title>
</head>
<body>
<h2>Введите текст с картинки:</h2>
<form method="post">
    <img src="captcha.php" alt="CAPTCHA"><br><br>
    <input type="text" name="captcha" required>
    <button type="submit">Проверить</button>
</form>

<p><?php echo $message; ?></p>
</body>
</html>
