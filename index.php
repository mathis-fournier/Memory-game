<?php
$pairnumber = $_POST['pairnumber'] ?? 0;
echo $pairnumber;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Card Game</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <form method="post">
        <input type="number" name="pairnumber" placeholder="Enter number of pairs" required>
        <button type="submit">Submit</button>
    </form>

<div class="container">
    <div class="card" data-id="1">
    </div>

    <div class="card" data-id="2">
    </div>

    <div class="card" data-id="3">
    </div>

    <div class="card" data-id="4">
    </div>

    <div class="card" data-id="5">
    </div>

    <div class="card" data-id="6">
    </div>

    <div class="card" data-id="7">
    </div>

    <div class="card" data-id="8">
    </div>

</div>

    <script src="scripts.js"></script>
</body>
</html>