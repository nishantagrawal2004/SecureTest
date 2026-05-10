<?php
$file = "comments.txt";

// Create file if not exists
if (!file_exists($file)) {
    file_put_contents($file, "");
}

// 🔥 Clear history when back button clicked
if (isset($_GET['clear'])) {
    file_put_contents($file, "");
    header("Location: ../dashboard.php");
    exit();
}

// Store comment (⚠️ vulnerable)
if (isset($_POST['comment'])) {
    file_put_contents($file, $_POST['comment'] . "\n", FILE_APPEND);
}

// Read content
$content = file_get_contents($file);
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #0f172a;
    color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

/* Container */
.container {
    width: 420px;
}

/* Card */
.card {
    background: #1e293b;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,0,0,0.5);
    margin-bottom: 15px;
}

/* Input & Button */
input, button {
    width: 100%;
    padding: 10px;
    margin: 6px 0;
    border-radius: 8px;
    border: none;
}

button {
    background: #38bdf8;
    color: black;
    cursor: pointer;
}

/* Back button */
.back-btn {
    display: block;
    text-align: center;
    background: #ef4444;
    padding: 10px;
    border-radius: 8px;
    color: white;
    text-decoration: none;
    margin-top: 10px;
}

/* Comments */
.comments {
    background: #020617;
    padding: 10px;
    border-radius: 8px;
    max-height: 220px;
    overflow-y: auto;
    font-size: 14px;
}

/* Hint */
.hint {
    font-size: 12px;
    color: #94a3b8;
    margin-top: 10px;
}
</style>
</head>

<body>

<div class="container">

<!-- Input Card -->
<div class="card">
<h2>XSS Stored Lab</h2>

<form method="POST">
<input name="comment" placeholder="Enter comment">
<button>Post</button>
</form>



<!-- 🔙 Back + Clear -->
<a class="back-btn" href="?clear=1">⬅ Back </a>

</div>

<!-- Output Card -->
<div class="card">
<h3>Comments</h3>

<div class="comments">
<?php echo nl2br($content); ?>
</div>

</div>

</div>

</body>
</html>