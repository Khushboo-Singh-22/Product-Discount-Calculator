
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get product names
    $p1 = htmlspecialchars($_POST['p1']);
    $p2 = htmlspecialchars($_POST['p2']);
    $p3 = htmlspecialchars($_POST['p3']);

    // Get product prices
    $price1 = (float)$_POST['price1'];
    $price2 = (float)$_POST['price2'];
    $price3 = (float)$_POST['price3'];

    // Get coupon value
    $p4 = $_POST['p4'];

    if ($p4 != "0" && $p4 != "1") {
        die("Invalid Coupon! Enter 0 or 1.");
    }

    if ($price1 <= 0 || $price2 <= 0 || $price3 <= 0) {
        die("Product prices must be greater than zero.");
    }

    // Calculate total price
    $total = $price1 + $price2 + $price3;

    // Calculate discount
    if ($p4 == 1) {
        $discount = $total * 10 / 100;
    }
    else {
        $discount = 0;
    }

    // Calculate final price
    $finalPrice = $total - $discount;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Discount Result</title>

    <style>
        body {
            font-family: Arial;
            background: #eef1ff;
            padding: 30px;
        }

        .result {
            background: white;
            max-width: 450px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 15px gray;
        }

        h2 {
            text-align: center;
            color: #4b5fc7;
        }

        p {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        .final {
            color: green;
            font-size: 22px;
            font-weight: bold;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            background: #667eea;
            color: white;
            padding: 12px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="result">

    <h2>Product Details</h2>

    <p><?php echo $p1; ?> : ₹<?php echo number_format($price1, 2); ?></p>

    <p><?php echo $p2; ?> : ₹<?php echo number_format($price2, 2); ?></p>

    <p><?php echo $p3; ?> : ₹<?php echo number_format($price3, 2); ?></p>

    <p>Total Price : ₹<?php echo number_format($total, 2); ?></p>

    <p>Coupon:
        <?php
        if ($p4 == 1) {
            echo "Applied";
        }
        else {
            echo "Not Applied";
        }
        ?>
    </p>

    <p>Discount (10%) : ₹<?php echo number_format($discount, 2); ?></p>

    <p class="final">
        Final Price : ₹<?php echo number_format($finalPrice, 2); ?>
    </p>

    <a href="test1.html">Back to Calculator</a>

</div>

</body>
</html>

<?php
}
?>
