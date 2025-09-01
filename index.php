<?php
$db = new PDO('sqlite:blog.sqlite');
$posts = $db->query("SELECT * FROM posts ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>My Blog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <nav>
            <a href="index.php">Home</a>
            <a href="admin.php">Admin Panel</a>
        </nav>

        <h1>Blog Posts</h1>
        
        <?php if (empty($posts)): ?>
            <p>No posts have been published yet. Add a new post from the admin panel.</p>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <div class="post">
                    <h2><a href="post.php?id=<?= $post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a></h2>
                    <p><?= nl2br(htmlspecialchars(substr($post['content'], 0, 200))) ?>...</p>
                    <a href="post.php?id=<?= $post['id'] ?>">Read more &raquo;</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>
</body>
</html>