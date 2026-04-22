<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Vote Your Candidate</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>

<div class="container">
    <h2>🗳️ Cast Your Vote</h2>

    <form action="vote.php" method="POST" class="vote-form">
        <?php
        $result = $conn->query("SELECT * FROM candidates");
        while ($row = $result->fetch_assoc()) {
        ?>
            <label class="candidate">
                <input type="radio" name="candidate" value="<?php echo $row['id']; ?>" required />
                <span class="candidate-name"><?php echo $row['name']; ?></span>
            </label>
        <?php } ?>

        <button type="submit" class="btn submit-btn">Submit Vote</button>
    </form>

    <form action="result.php" method="GET">
        <button class="btn result-btn" type="submit">View Results</button>
    </form>
</div>

</body>
</html>
