<?php
include("../config/db.php");

// Avoid undefined key
$id = $_GET['id'] ?? "";

$output = "";

// Run query only if ID provided
if ($id !== "") {

    // ⚠️ Vulnerable query
    $query = "SELECT * FROM users WHERE id=$id";
    $result = mysqli_query($conn, $query);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $output .= $row['username'] . "<br>";
        }
    } else {
        $output = "Query Error: " . mysqli_error($conn);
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
    width: 380px;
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

/* Output box */
.output {
    margin-top: 15px;
    padding: 10px;
    background: #020617;
    border-radius: 8px;
    text-align: left;
    max-height: 200px;
    overflow-y: auto;
    font-size: 14px;
    color: #22c55e;
}

/* Error */
.error {
    color: red;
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
<h2>SQL Injection Lab</h2>

<form>
<input name="id" placeholder="Enter ID" value="<?php echo htmlspecialchars($id); ?>">
<button>Search</button>
</form>

<?php if ($output): ?>
<div class="output">
<?php echo $output; ?>
</div>
<?php endif; ?>


</div>

</body>
</html>