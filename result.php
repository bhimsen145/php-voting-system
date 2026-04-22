<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Results</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>📊 Live Results</h2>

    <?php
    $result = $conn->query("SELECT * FROM candidates");

    while ($row = $result->fetch_assoc()) {
        echo "<p>🏆 <strong>{$row['name']}</strong> — {$row['votes']} votes</p>";
    }
    ?>

    <a href="index.php">
        <button class="btn result-btn" type="submit">Back</button>
    </a>
</div>

</body>
</html>
