<?php

// Get input safely (no warning)
$ip = $_GET['ip'] ?? "";

// Store output
$output = "";

// Only run command if input is provided
if ($ip !== "") {
    ob_start();

    // ⚠️ Intentionally vulnerable
    system("ping " . $ip);

    $output = ob_get_clean();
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

/* Main card */
.card {
    background: #1e293b;
    padding: 25px;
    border-radius: 12px;
    width: 420px;
    box-shadow: 0 0 15px rgba(0,0,0,0.5);
    text-align: center;
}

/* Input + button */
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

/* Output box */
.output {
    background: #020617;
    color: #22c55e;
    padding: 10px;
    border-radius: 8px;
    margin-top: 15px;
    text-align: left;
    max-height: 200px;
    overflow-y: auto;
    font-size: 13px;
}

/* Hint text */
.hint {
    font-size: 12px;
    color: #94a3b8;
    margin-top: 10px;
}
</style>
</head>

<body>

<div class="card">
<h2>Command Injection Lab</h2>

<form>
<input name="ip" placeholder="Enter IP (e.g. 127.0.0.1)" value="<?php echo htmlspecialchars($ip); ?>">
<button>Ping</button>
</form>

<?php if ($output): ?>
<div class="output">
<pre><?php echo htmlspecialchars($output); ?></pre>
</div>
<?php endif; ?>


</div>

</body>
</html>