<?php

session_start();

include "db.php";

/* =================================
   CUSTOMER LOGIN CHECK
================================= */

if (!isset($_SESSION['customer_id'])) {

    $cake_id = (int)($_GET['cake_id'] ?? 0);

    $redirect = "order.php";

    if ($cake_id > 0) {
        $redirect .= "?cake_id=" . $cake_id;
    }

    header("Location: user_login.php?redirect=" . urlencode($redirect));
    exit;
}


$error = "";
$success = "";


/* =================================
   GET SELECTED CAKE
================================= */

$cake_id = isset($_GET['cake_id'])
    ? (int)$_GET['cake_id']
    : 0;

$selectedCake = null;

if ($cake_id > 0) {

    $stmt = $conn->prepare(
        "SELECT * FROM cakes WHERE id = ?"
    );

    $stmt->bind_param("i", $cake_id);
    $stmt->execute();

    $result = $stmt->get_result();

    $selectedCake = $result->fetch_assoc();

    $stmt->close();
}


/* =================================
   ORDER SUBMIT
================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');

    $phone = trim($_POST['phone'] ?? '');

    $cake_id = (int)($_POST['cake_id'] ?? 0);

    $quantity = (int)($_POST['quantity'] ?? 0);

    $delivery_date = $_POST['delivery_date'] ?? '';

    $address = trim($_POST['address'] ?? '');

    $payment = $_POST['payment'] ?? '';


    /* =================================
       VALIDATION
    ================================= */

    if (
        $name === '' ||
        $phone === '' ||
        $cake_id <= 0 ||
        $quantity < 1 ||
        $quantity > 5 ||
        $delivery_date === '' ||
        $address === '' ||
        $payment === ''
    ) {

        $error = "Please fill in all fields correctly.";

    } elseif (!preg_match('/^[0-9+\-\s]{10,15}$/', $phone)) {

        $error = "Please enter a valid phone number.";

    } elseif (
        !in_array($payment, ['Cash on Delivery', 'UPI'], true)
    ) {

        $error = "Please select a valid payment method.";

    } elseif ($delivery_date < date('Y-m-d')) {

        $error = "Please select today or a future delivery date.";

    } else {


        /* =================================
           GET CAKE PRICE
        ================================= */

        $stmt = $conn->prepare(
            "SELECT price FROM cakes WHERE id = ?"
        );

        $stmt->bind_param("i", $cake_id);

        $stmt->execute();

        $result = $stmt->get_result();

        $cake = $result->fetch_assoc();

        $stmt->close();


        if (!$cake) {

            $error = "Please select a valid cake.";

        } else {

            /* =================================
               CUSTOMER DETAILS
            ================================= */

            $user_id = (int)$_SESSION['customer_id'];

            $email = $_SESSION['customer_email'] ?? '';

            $status = "Pending";


            /* =================================
               CALCULATE TOTAL
            ================================= */

            $total = (float)$cake['price'] * $quantity;


            /* =================================
               INSERT ORDER
            ================================= */

            $stmt = $conn->prepare(
                "INSERT INTO orders1
                (
                    user_id,
                    customer_name,
                    email,
                    phone,
                    address,
                    total_amount,
                    order_status,
                    cake_id,
                    quantity,
                    delivery_date,
                    payment
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );


            if (!$stmt) {

                $error = "Database error: " . $conn->error;

            } else {

                $stmt->bind_param(
                    "issssdsiiss",
                    $user_id,
                    $name,
                    $email,
                    $phone,
                    $address,
                    $total,
                    $status,
                    $cake_id,
                    $quantity,
                    $delivery_date,
                    $payment
                );


                if ($stmt->execute()) {

                    $stmt->close();

                    header("Location: order_success.php");

                    exit;

                } else {

                    $error = "Order failed: " . $stmt->error;

                    $stmt->close();

                }

            }

        }

    }

}


/* =================================
   GET ALL CAKES
================================= */

$cakes = $conn->query(
    "SELECT * FROM cakes ORDER BY id ASC"
);


/* =================================
   HEADER
================================= */

include "header.php";

?>


<!-- =================================
     ORDER PAGE
================================= -->

<section class="banner">

    <h1>Place Your Order</h1>

    <p>Order your favourite cake today</p>

</section>


<section class="order-section">

    <div class="order-container">


        <!-- ORDER FORM -->

        <div class="order-box">

            <h2>Order Details</h2>


            <?php if ($error !== ''): ?>

                <div class="error">

                    <?= htmlspecialchars($error) ?>

                </div>

            <?php endif; ?>


            <form method="POST" action="order.php">


                <!-- CUSTOMER NAME -->

                <label>Full Name</label>

                <input
                    type="text"
                    name="name"
                    placeholder="Enter your name"
                    maxlength="100"
                    value="<?= htmlspecialchars(
                        $_POST['name'] ?? $_SESSION['customer_name'] ?? ''
                    ) ?>"
                    required
                >


                <!-- PHONE -->

                <label>Phone Number</label>

                <input
                    type="text"
                    name="phone"
                    placeholder="Enter your phone number"
                    maxlength="15"
                    value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                    required
                >


                <!-- SELECT CAKE -->

                <label>Select Cake</label>

                <select name="cake_id" required>

                    <option value="">-- Select Cake --</option>


                    <?php if ($cakes): ?>

                        <?php while ($row = $cakes->fetch_assoc()): ?>

                            <option
                                value="<?= (int)$row['id'] ?>"
                                <?= (
                                    (int)$row['id'] ===
                                    (int)($_POST['cake_id'] ?? $cake_id)
                                ) ? 'selected' : '' ?>
                            >

                                <?= htmlspecialchars($row['name']) ?>

                                - ₹<?= number_format(
                                    (float)$row['price'],
                                    2
                                ) ?>

                            </option>

                        <?php endwhile; ?>

                    <?php endif; ?>

                </select>


                <!-- QUANTITY -->

                <label>Quantity</label>

                <select name="quantity" required>

                    <?php for ($i = 1; $i <= 5; $i++): ?>

                        <option
                            value="<?= $i ?>"
                            <?= (
                                (int)($_POST['quantity'] ?? 1) === $i
                            ) ? 'selected' : '' ?>
                        >

                            <?= $i ?>

                        </option>

                    <?php endfor; ?>

                </select>


                <!-- DELIVERY DATE -->

                <label>Delivery Date</label>

                <input
                    type="date"
                    name="delivery_date"
                    min="<?= date('Y-m-d') ?>"
                    value="<?= htmlspecialchars(
                        $_POST['delivery_date'] ?? ''
                    ) ?>"
                    required
                >


                <!-- ADDRESS -->

                <label>Delivery Address</label>

                <textarea
                    name="address"
                    placeholder="Enter full delivery address"
                    required
                ><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>


                <!-- PAYMENT -->

                <label>Payment Method</label>

                <select name="payment" required>

                    <option value="">-- Select Payment --</option>

                    <option
                        value="Cash on Delivery"
                        <?= (
                            ($_POST['payment'] ?? '') === 'Cash on Delivery'
                        ) ? 'selected' : '' ?>
                    >

                        Cash on Delivery

                    </option>

                    <option
                        value="UPI"
                        <?= (
                            ($_POST['payment'] ?? '') === 'UPI'
                        ) ? 'selected' : '' ?>
                    >

                        UPI

                    </option>

                </select>


                <!-- SUBMIT BUTTON -->

                <button
                    type="submit"
                    class="btn full"
                >

                    Place Order

                </button>


            </form>

        </div>


        <!-- ORDER SUMMARY -->

        <div class="order-summary">

            <h2>Sweet Delight</h2>

            <div class="summary-icon">

                🎂

            </div>

            <h3>Fresh & Delicious Cakes</h3>

            <p>

                Choose your favourite cake and
                get it delivered to your doorstep.

            </p>

            <div class="summary-item">

                🚚 Fast Delivery

            </div>

            <div class="summary-item">

                🎂 Fresh Cakes

            </div>

            <div class="summary-item">

                ⭐ Best Quality

            </div>

        </div>


    </div>

</section>


<?php include "footer.php"; ?>