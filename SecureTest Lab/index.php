<!DOCTYPE html>
<html>
<head>
<title>SecureTest Login</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #0f172a;
    color: white;

    /* Center everything */
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Main container */
.container {
    text-align: center;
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
    margin-bottom: 20px;
}

/* Card */
.card {
    background: #1e293b;
    padding: 30px;
    border-radius: 12px;
    width: 300px;
    box-shadow: 0 0 20px rgba(0,0,0,0.4);
}

/* Inputs */
input {
    width: 90%;
    padding: 10px;
    margin: 10px 0;
    border: none;
    border-radius: 6px;
}

/* Button */
button {
    width: 95%;
    padding: 10px;
    background: #22c55e;
    border: none;
    color: white;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

button:hover {
    background: #16a34a;
}
</style>

</head>
<body>

<div class="container">

    <!-- LOGO -->
    <img src="assets/logo.png" width="150" alt="SecureTest Logo">
    <div class="subtitle">Penetration Testing Lab</div>

    <div class="card">
        <h2>Login</h2>

        <form action="login.php" method="POST">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
        </form>
    </div>

</div>

</body>
</html>