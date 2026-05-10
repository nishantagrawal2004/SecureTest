<?php
// LOW SECURITY (INTENTIONALLY VULNERABLE)

$valid_user = "admin";
$valid_pass = "password123";

// Login check
$message = "";
if (isset($_GET['username']) && isset($_GET['password'])) {
    $username = $_GET['username'];
    $password = $_GET['password'];

    if ($username == $valid_user && $password == $valid_pass) {
        $message = "<p class='success'>Admin</p>";
    } else {
        $message = "<p class='error'>❌ Username and/or password incorrect</p>";
    }
}

// Load wordlists
$usernames = @file(__DIR__ . "/usernames.txt", FILE_IGNORE_NEW_LINES);
$passwords = @file(__DIR__ . "/passwords.txt", FILE_IGNORE_NEW_LINES);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Brute Force Lab</title>

    <style>
        body {
            background: #0b1b2b;
            font-family: Arial, sans-serif;
            color: white;
        }

        .container {
            width: 350px;
            margin: 80px auto;
        }

        .card {
            background: #1c2b3a;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0px 0px 20px rgba(0,0,0,0.5);
        }

        h2 {
            text-align: center;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 6px;
            border: none;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #3ba4d8;
            border: none;
            border-radius: 6px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #2c8cbf;
        }

        .success {
            color: lightgreen;
            text-align: center;
        }

        .error {
            color: red;
            text-align: center;
        }

        hr {
            margin: 20px 0;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        ul li {
            margin: 5px 0;
        }

        ul li a {
            color: #4fc3f7;
            text-decoration: none;
        }

        ul li a:hover {
            text-decoration: underline;
        }

        .wordlist-links {
            margin-top: 10px;
        }

        .wordlist-links a {
            display: block;
            color: #4fc3f7;
            margin-top: 5px;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card">

        <h2>Brute Force Lab</h2>

        <!-- Login Form -->
        <?php echo $message; ?>

        <form method="GET">
            <input name="username" placeholder="Username">
            <input name="password" placeholder="Password">
            <button type="submit">Login</button>
        </form>

        <hr>

        <!-- Wordlists -->
        <h3>Wordlists</h3>
        <div class="wordlist-links">
            <a href="usernames.txt" target="_blank">Users List</a>
            <a href="passwords.txt" target="_blank">Passwords List</a>
        </div>

        <hr>

        

       

    </div>
</div>

</body>
</html>