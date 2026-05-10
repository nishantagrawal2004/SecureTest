<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

// 🔒 Prevent XSS execution (CSP)
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline';");
?>

<!DOCTYPE html>
<html>
<head>
<title>SecureTest Dashboard</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #0f172a;
    color: #fff;
}

/* Container */
.container {
    text-align: center;
    padding: 40px;
}

/* Logo */
.logo {
    font-size: 32px;
    font-weight: bold;
    color: #22c55e;
    margin-bottom: 10px;
}

/* Subtitle */
.subtitle {
    color: #94a3b8;
    margin-bottom: 30px;
}

/* Card */
.card {
    background: #1e293b;
    padding: 20px;
    border-radius: 12px;
    width: 300px;
    margin: auto;
    box-shadow: 0 0 20px rgba(0,0,0,0.4);
}

/* List */
ul {
    list-style: none;
    padding: 0;
}

ul li {
    margin: 10px 0;
}

/* Links */
a {
    text-decoration: none;
    color: #38bdf8;
    font-weight: 500;
}

a:hover {
    color: #22c55e;
}

/* Logout */
.logout {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 20px;
    background: #ef4444;
    color: white;
    border-radius: 6px;
}

.logout:hover {
    background: #dc2626;
}
</style>

</head>
<body>

<div class="container">

    <!-- LOGO -->
   <img src="assets/logo.png" alt="SecureTest Logo" width="200" height="150">
    <div class="subtitle">Penetration Testing Lab Dashboard</div>

    <h2>Welcome <?php echo htmlspecialchars($_SESSION['user']); ?></h2>

    <div class="card">
        <h3>Vulnerabilities</h3>
        <ul>

            <li><a href="vulnerabilities/brute_force.php">Brute Force</a></li>
            <li><a href="vulnerabilities/sqli.php">SQL Injection</a></li>
            <li><a href="vulnerabilities/xss_reflected.php">XSS Reflected</a></li>
            <li><a href="vulnerabilities/xss_stored.php">XSS Stored</a></li>
            <li><a href="vulnerabilities/csrf.php">CSRF</a></li>
            <li><a href="vulnerabilities/file_upload.php">File Upload</a></li>
            <li><a href="vulnerabilities/command_injection.php">Command Injection</a></li>
            <li><a href="vulnerabilities/session.php">Session Hijacking</a></li>
            
        </ul>
    </div>

    <a href="logout.php" class="logout">Logout</a>

</div>

</body>
</html>