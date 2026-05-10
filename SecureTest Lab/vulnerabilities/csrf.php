<?php

$message = "";

if (isset($_POST['password']) && isset($_POST['confirm_password'])) {

    $newpass = $_POST['password'];
    $confirmpass = $_POST['confirm_password'];

    if ($newpass === $confirmpass) {
        $message = "<p class='success'>Password changed to $newpass</p>";
    } else {
        $message = "<p class='error'>Passwords do not match</p>";
    }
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
    width: 350px;
    box-shadow: 0 0 15px rgba(0,0,0,0.5);
    text-align: center;
}

/* Inputs */
input, button {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 8px;
    border: none;
}

/* Button */
button {
    background: #38bdf8;
    color: black;
    cursor: pointer;
}

/* Messages */
.success {
    color: lightgreen;
}
.error {
    color: red;
}

/* Label */
label {
    font-size: 14px;
    color: #cbd5f5;
    display: block;
    text-align: left;
    margin-top: 10px;
}
</style>
</head>

<body>

<div class="card">
<h2>CSRF Lab - Change Password</h2>

<form method="POST">

<label>New Password</label>
<input type="password" name="password" placeholder="Enter new password">

<label>Confirm Password</label>
<input type="password" name="confirm_password" placeholder="Confirm password">

<button>Change Password</button>

</form>

<?php echo $message; ?>

</div>

</body>
</html>