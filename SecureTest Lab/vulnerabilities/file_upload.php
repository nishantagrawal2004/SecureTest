<?php

$message = "";

if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {

    // Create uploads folder if not exists
    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }

    $filename = $_FILES['file']['name'];
    $tempname = $_FILES['file']['tmp_name'];

    $upload_path = "uploads/" . $filename;

    move_uploaded_file($tempname, $upload_path);

    // Show only path
    $message = "<p class='success'>File uploaded at: <b>$upload_path</b></p>";
}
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
    height: 100vh;
}

/* Card */
.card {
    background: #1e293b;
    padding: 25px;
    border-radius: 12px;
    width: 360px;
    box-shadow: 0 0 15px rgba(0,0,0,0.5);
    text-align: center;
}

/* Input & Button */
input, button {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 8px;
    border: none;
}

input[type="file"] {
    background: #0f172a;
    color: #cbd5f5;
}

button {
    background: #38bdf8;
    color: black;
    cursor: pointer;
}

/* Message */
.success {
    color: lightgreen;
    margin-top: 10px;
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

<div class="card">
<h2>File Upload Lab</h2>

<form method="POST" enctype="multipart/form-data">
<input type="file" name="file">
<button>Upload</button>
</form>

<?php echo $message; ?>


</div>

</body>
</html>