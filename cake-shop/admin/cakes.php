
<?php

include "../db.php";
include "header.php";

/* GET ALL CAKES */

$result = mysqli_query(
    $conn,
    "SELECT * FROM cakes ORDER BY id DESC"
);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

?>

<div class="admin-main">

    <div class="admin-top">

        <div>
            <h1>Manage Cakes</h1>
            <p>Add, edit and delete cake records.</p>
        </div>

        <a class="btn" href="add.php">
            + Add Cake
        </a>

    </div>

    <div class="table-box">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php if (mysqli_num_rows($result) > 0): ?>

                <?php while ($cake = mysqli_fetch_assoc($result)): ?>

                    <tr>

                        <td>
                            <?= (int)$cake['id'] ?>
                        </td>

                        <td>

                            <img
                                class="table-img"
                                src="../image/<?= htmlspecialchars($cake['image'] ?? '') ?>"
                                alt="<?= htmlspecialchars($cake['name']) ?>"
                                width="80"
                                onerror="this.style.display='none';"
                            >

                        </td>

                        <td>
                            <?= htmlspecialchars($cake['name']) ?>
                        </td>

                        <td>
                            ₹<?= number_format((float)$cake['price'], 2) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($cake['category'] ?? 'Other') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($cake['description'] ?? '') ?>
                        </td>

                        <td>

                            <a
                                class="edit"
                                href="edit.php?id=<?= (int)$cake['id'] ?>"
                            >
                                Edit
                            </a>

                            <a
                                class="delete"
                                href="delete.php?id=<?= (int)$cake['id'] ?>"
                                onclick="return confirm('Delete this cake?')"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7">
                        No cakes found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include "footer.php"; ?>

