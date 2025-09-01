<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$ADMIN_PASSWORD = "password123";
$loggedIn = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if ($_POST['password'] === $ADMIN_PASSWORD) {
        $_SESSION['loggedin'] = true;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Incorrect password.";
    }
}


if ($loggedIn && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $db = new PDO('sqlite:blog.sqlite');
    $stmt = $db->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
    $stmt->execute([$_POST['title'], $_POST['content']]);
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <nav>
            <a href="index.php">Home</a>
            <a href="admin.php">Admin Panel</a>
        </nav>

        <?php if ($loggedIn): ?>
            <h1>Add New Post</h1>
            <form method="post" action="admin.php">
                <input type="text" name="title" placeholder="Post Title" required style="margin-bottom: 10px; width: 100%; box-sizing: border-box;">
                <textarea name="content" rows="10" placeholder="Post Content" required style="margin-bottom: 10px; width: 100%; box-sizing: border-box;"></textarea>
                <button type="submit" style="background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">Publish Post</button>
            </form>
        <?php else: ?>
            <h1>Admin Panel Login</h1>
            <form method="post" action="admin.php">
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" style="background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">Login</button>
                <?php if (isset($error)) echo "<p style='color: red;'>$error</p>"; ?>
            </form>
            <p>Default password: <code>password123</code></p>
        <?php endif; ?>
    </div>
</body>
</html>