<?php

include "../db.php";
include "header.php";


$cakes =
mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) n
         FROM cakes"
    )
)['n'];


$orders =
mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) n
         FROM orders1"
    )
)['n'];

?>


<div class="admin-top">

<h1>
Dashboard
</h1>

</div>


<div class="dashboard">


<div>

<span>🎂</span>

<h3>
Total Cakes
</h3>

<b>
<?php echo $cakes; ?>
</b>

</div>


<div>

<span>📦</span>

<h3>
Total Orders
</h3>

<b>
<?php echo $orders; ?>
</b>

</div>


<div>

<span>⭐</span>

<h3>
Project
</h3>

<b>
WFS
</b>

</div>


</div>


<div class="box">
    <a href="orders.php" class="admin-order-btn">
    📦 View Customer Orders
</a>



<?php

include "footer.php";

?>