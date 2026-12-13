
<?php

$amount = 0;
$dis = 0;
$typed = "";
$eligible = false;

if (isset($_POST['submit'])) {

    $amount = (float) $_POST['a1'];
    $typed = $_POST['a2'];

    if ($amount <= 0) {
        $error = "Please enter a valid order amount.";
    } else {

        if ($typed == "gold") {
            $dis = $amount - ($amount * 20) / 100;

        } elseif ($typed == "silver") {
            $dis = $amount - ($amount * 10) / 100;

        } else {
            $dis = $amount;
        }

        if ($dis >= 10000) {
            $eligible = true;
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Membership Discount System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Membership Discount System</h1>

    <form method="POST">

        <label>Enter Order Amount:</label>

        <input type="number" name="a1"
        placeholder="Enter order amount"
        min="0.01" step="0.01" required>

        <label>Select Membership Type:</label>

        <select name="a2" required>
            <option value="gold">Gold Membership</option>
            <option value="silver">Silver Membership</option>
        </select>

        <button type="submit" name="submit">
            Calculate Discount
        </button>

    </form>

    <?php if (isset($error)) { ?>

        <p class="error"><?php echo $error; ?></p>

    <?php } elseif (isset($_POST['submit'])) { ?>

        <div class="result">

            <h2>Membership Summary</h2>

            <p>Order Amount: ₹<?php echo number_format($amount, 2); ?></p>

            <p>Membership: <?php echo ucfirst($typed); ?></p>

            <p>Discount:
                <?php
                if ($typed == "gold") {
                    echo "20%";
                } else {
                    echo "10%";
                }
                ?>
            </p>

            <p>Discounted Amount:
                ₹<?php echo number_format($dis, 2); ?>
            </p>

            <?php if ($eligible) { ?>

                <h3 class="success">
                    Congratulations! You are eligible for a Free Gift!
                </h3>

            <?php } else { ?>

                <h3 class="error">
                    Sorry! You are not eligible for a Free Gift.
                </h3>

            <?php } ?>

        </div>

    <?php } ?>

</div>

</body>
</html>
