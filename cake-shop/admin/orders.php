
<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

include "../db.php";
include "header.php";

$sql = "
    SELECT
        o.id,
        o.customer_name,
        o.phone,
        o.cake_id,
        o.quantity,
        o.delivery_date,
        o.address,
        o.total_amount,
        o.payment,
        o.order_status,
        c.name AS cake_name
    FROM orders1 AS o
    LEFT JOIN cakes AS c ON o.cake_id = c.id
    ORDER BY o.id DESC
";

$result = mysqli_query($conn, $sql);
?>

<div class="admin-main">

    <div class="admin-top">
        <div>
            <h1>Customer Orders</h1>
            <p>View all cake orders placed by customers</p>
        </div>

        <a href="index.php" class="btn">Dashboard</a>
    </div>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Cake</th>
                    <th>Qty</th>
                    <th>Delivery Date</th>
                    <th>Address</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
            <?php if ($result && mysqli_num_rows($result) > 0): ?>

                <?php while ($order = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>#<?= (int)$order['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($order['customer_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['phone']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['cake_name'] ?? 'Unknown Cake') ?>
                        </td>

                        <td><?= (int)$order['quantity'] ?></td>

                        <td>
                            <?= htmlspecialchars($order['delivery_date'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['address']) ?>
                        </td>

                        <td>
                            ₹<?= number_format((float)$order['total_amount'], 2) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['payment'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['order_status']) ?>
                        </td>
                    </tr>
                <?php endwhile; ?>

            <?php else: ?>
                <tr>
                    <td colspan="10" class="no-orders">
                        No orders found.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include "footer.php"; ?>
```
