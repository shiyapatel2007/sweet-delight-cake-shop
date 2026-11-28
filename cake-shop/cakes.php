<?php

session_start();

include "db.php";

// Get selected category
$category = trim($_GET['category'] ?? '');

if ($category != '') {

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM cakes WHERE category=? ORDER BY id DESC"
    );

    mysqli_stmt_bind_param($stmt, "s", $category);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

} else {

    $result = mysqli_query(
        $conn,
        "SELECT * FROM cakes ORDER BY id DESC"
    );

}

include "header.php";

?>


<!-- BANNER -->

<div class="banner">

    <h1>Our Cakes</h1>

    <p>Choose from a variety of delicious cakes</p>

</div>


<section class="wrap section">


    <!-- CATEGORIES -->

    <div class="cats">

        <a href="cakes.php">All Cakes</a>

        <a href="?category=Chocolate">Chocolate</a>

        <a href="?category=Red Velvet">Red Velvet</a>

        <a href="?category=Black Forest">Black Forest</a>

        <a href="?category=Butterscotch">Butterscotch</a>

        <a href="?category=Pineapple">Pineapple</a>

        <a href="?category=Blueberry">Blueberry</a>

    </div>


    <!-- CAKE CARDS -->

    <div class="grid three">

        <?php if ($result && mysqli_num_rows($result) > 0): ?>

            <?php while ($cake = mysqli_fetch_assoc($result)): ?>

                <div class="card">

                    <img
                        src="image/<?php echo htmlspecialchars($cake['image']); ?>"
                        alt="<?php echo htmlspecialchars($cake['name']); ?>"
                    >

                    <span class="tag">

                        <?php echo htmlspecialchars($cake['category']); ?>

                    </span>


                    <h3>

                        <?php echo htmlspecialchars($cake['name']); ?>

                    </h3>


                    <h4>

                        ₹<?php echo number_format(
                            (float)$cake['price'],
                            2
                        ); ?>

                    </h4>


                    <p>

                        <?php echo htmlspecialchars($cake['description']); ?>

                    </p>


                    <div class="stars">

                        ★★★★★

                    </div>


                    <!-- ORDER BUTTON -->

                    <a
                        class="btn full order-btn"
                        href="order.php?cake_id=<?php echo (int)$cake['id']; ?>"
                    >

                        Order Now

                    </a>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No cakes available.</p>

        <?php endif; ?>

    </div>

</section>



<!-- =================================
     CUSTOMER LOGIN POPUP
================================= -->

<div id="loginPopup" class="login-popup">

    <div class="popup-box">

        <span
            class="close-popup"
            onclick="closeLoginPopup()"
        >

            &times;

        </span>


        <h2>Welcome to Sweet Delight! 🎂</h2>

        <p>Please login to continue your order.</p>


        <!-- LOGIN BUTTON -->

        <a
            id="loginLink"
            href="user_login.php"
            class="btn full"
        >

            Login

        </a>


        <!-- REGISTER BUTTON -->

        <a
            id="registerLink"
            href="register.php"
            class="register-btn"
        >

            Create New Account

        </a>


        <!-- CANCEL BUTTON -->

        <button
            onclick="closeLoginPopup()"
            class="cancel-btn"
        >

            Maybe Later

        </button>

    </div>

</div>



<!-- =================================
     JAVASCRIPT
================================= -->

<script>

// Check customer login status

const isLoggedIn = <?php
    echo isset($_SESSION['customer_id']) ? 'true' : 'false';
?>;


// Order button click

document.querySelectorAll('.order-btn').forEach(function(button) {

    button.addEventListener('click', function(event) {

        if (!isLoggedIn) {

            event.preventDefault();

            // Get cake ID

            const cakeId = new URL(this.href).searchParams.get('cake_id');

            // Create redirect URL

            const redirectUrl = 'order.php?cake_id=' + cakeId;


            // Show login popup

            document.getElementById('loginPopup').style.display = 'flex';


            // Login link

            document.getElementById('loginLink').href =
                'user_login.php?redirect=' + encodeURIComponent(redirectUrl);


            // Register link

            document.getElementById('registerLink').href =
                'register.php?redirect=' + encodeURIComponent(redirectUrl);

        }

    });

});


// Close popup

function closeLoginPopup() {

    document.getElementById('loginPopup').style.display = 'none';

}


// Close popup when clicking outside

document.getElementById('loginPopup').addEventListener('click', function(event) {

    if (event.target === this) {

        closeLoginPopup();

    }

});

</script>


<?php

include "footer.php";

?>