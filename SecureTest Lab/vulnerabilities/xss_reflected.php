<?php
$name = isset($_GET['name']) ? $_GET['name'] : "";

$output = "";

if ($name !== "") {
    // ⚠️ Vulnerable output (no sanitization)
    $output = "Hello " . $name;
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

/* Input + Button */
input, button {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 8px;
    border: none;
}

button {
    background: #38bdf8;
    color: black;
    cursor: pointer;
}

/* Output */
.output {
    margin-top: 15px;
    padding: 10px;
    background: #020617;
    border-radius: 8px;
    color: #22c55e;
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
<h2>XSS Reflected Lab</h2>

<form>
<input name="name" placeholder="Enter your name" value="<?php echo htmlspecialchars($name); ?>">
<button>Submit</button>
</form>

<?php if ($output): ?>
<div class="output">
<?php echo $output; ?>
</div>
<?php endif; ?>


</div>

</body>
</html>