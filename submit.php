<?php
$primes = [];
$limit = "";

if (isset($_POST["submit"])) {
    $limit = (int) $_POST["number"];

    for ($i = 2; $i <= $limit; $i++) {
        $isPrime = true;

        for ($j = 2; $j < $i; $j++) {
            if ($i % $j == 0) {
                $isPrime = false;
                break;
            }
        }

        if ($isPrime) {
            $primes[] = $i;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Prime Numbers</title>
</head>
<body>
    <h2>Prime Number Finder</h2>

    <form method="post">
        <label>Enter your number:</label>
        <input type="number" name="number" value="<?php echo $limit; ?>" required>
        <button type="submit" name="submit">Submit</button>
    </form>

    <?php if (isset($_POST["submit"])): ?>
        <h3>Prime numbers up to <?php echo $limit; ?>:</h3>
        <p>
            <?php
            if (count($primes) == 0) {
                echo "No prime numbers found.";
            } else {
                echo implode(", ", $primes);
            }
            ?>
        </p>
    <?php endif; ?>
</body>
</html>