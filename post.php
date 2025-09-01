<?php
$db = new PDO('sqlite:blog.sqlite');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    $stmt = $db->prepare("INSERT INTO comments (post_id, author, comment) VALUES (?, ?, ?)");
    $stmt->execute([$_GET['id'], $_POST['author'], $_POST['comment']]);
    header("Location: post.php?id=" . $_GET['id']);
    exit();
}

if (!isset($_GET['id'])) {
    die("Post not found.");
}
$post_id = $_GET['id'];

$post = $db->query("SELECT * FROM posts WHERE id = " . $post_id)->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Post not found.");
}

$comments = $db->query("SELECT * FROM comments WHERE post_id = $post_id ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($post['title']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <nav>
            <a href="index.php">Home</a>
            <a href="admin.php">Admin Panel</a>
        </nav>

        <h1><?= htmlspecialchars($post['title']) ?></h1>
        <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>

        <hr>

        <h3>Comments</h3>
        <?php if (empty($comments)): ?>
            <p>No comments yet.</p>
        <?php else: ?>
            <?php foreach ($comments as $comment): ?>
                <div class="comment">
                    <strong><?= htmlspecialchars($comment['author']) ?>:</strong>
                    <p><?= $comment['comment'] ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <h3>Leave a Comment</h3>
        <form class="comment-form" method="post" action="post.php?id=<?= $post['id'] ?>">
            <input type="text" name="author" placeholder="Your Name" required>
            <textarea name="comment" rows="5" placeholder="Your Comment..." required></textarea>
            <button type="submit">Submit Comment</button>
        </form>

    </div>
</body>
</html>