<?php

// 🔥 Allow session ID from URL (for hijacking demo)
if (isset($_GET['PHPSESSID'])) {
    session_id($_GET['PHPSESSID']);
}

// Start session ONLY once
session_start();

// Function to generate random session ID
function generateSessionID($length = 16) {
    return bin2hex(random_bytes($length));
}

$message = "";

// Generate new session
if (isset($_GET['generate'])) {

    session_destroy();

    $new_session = generateSessionID();

    session_id($new_session);
    session_start();

    $_SESSION['user'] = "admin";

    $message = "<p class='success'>New Session Created</p>
                <p>Session ID: <b>" . session_id() . "</b></p>";
}

$current_session = session_id();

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
    width: 400px;
    box-shadow: 0 0 15px rgba(0,0,0,0.5);
    text-align: center;
}

/* Button */
.btn {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 15px;
    background: #38bdf8;
    color: black;
    border-radius: 8px;
    text-decoration: none;
}

/* Text styles */
.success {
    color: lightgreen;
}

.session-box {
    background: #020617;
    padding: 10px;
    border-radius: 8px;
    margin-top: 10px;
    word-wrap: break-word;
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

<div class="card">
<h2>Session Lab</h2>

<h4>Current Session ID</h4>
<div class="session-box"><?php echo $current_session; ?></div>

<?php echo $message; ?>

<a class="btn" href="?generate=1">Generate New Session</a>


</div>

</body>
</html>