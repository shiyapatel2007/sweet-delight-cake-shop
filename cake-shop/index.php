<?php
include 'header.php';
?>

<!-- =========================
     HOME HERO
========================= -->

<section class="home-hero">

    <div class="home-hero-content">

        <div class="hero-text">

            <span class="hero-small">
                FRESHLY BAKED WITH LOVE
            </span>

            <h1>
                Delicious Cakes
            </h1>

            <h2>
                <i>For Every Occasion</i>
            </h2>

            <p>
                Freshly baked cakes made with love.
                <br>
                Order your favorite cake now!
            </p>

            <a href="cakes.php" class="home-btn">
                Order Now
            </a>

        </div>


        <div class="hero-image">

            <img
                src="image/strawberrycake.jpg"
                alt="Strawberry Cake"
            >

        </div>

    </div>

</section>


<!-- =========================
     SERVICES
========================= -->

<section class="services-home">

    <div class="service-card">

        <div class="service-icon">
            🚚
        </div>

        <div>
            <h3>Fast Delivery</h3>

            <p>
                We deliver at your doorstep
            </p>
        </div>

    </div>


    <div class="service-card">

        <div class="service-icon">
            🎂
        </div>

        <div>
            <h3>Fresh Cakes</h3>

            <p>
                100% Fresh and Tasty
            </p>
        </div>

    </div>


    <div class="service-card">

        <div class="service-icon">
            🛡️
        </div>

        <div>
            <h3>Best Quality</h3>

            <p>
                Premium ingredients only
            </p>
        </div>

    </div>

</section>


<!-- =========================
     BEST SELLERS
========================= -->

<section class="best-sellers">

    <div class="home-title">

        <span>OUR SPECIAL COLLECTION</span>

        <h2>
            Our Best Sellers
        </h2>

        <p>
            Loved by our customers
        </p>

    </div>


    <div class="seller-grid">


        <!-- CHOCOLATE -->

        <div class="seller-card">

            <div class="seller-image">

                <img
                    src="image/chocolatecake.jpg"
                    alt="Chocolate Cake"
                >

                <span>BEST SELLER</span>

            </div>

            <h3>
                Chocolate Cake
            </h3>

            <div class="seller-price">
                ₹500
            </div>

            <p>
                Rich chocolate cake with creamy
                chocolate frosting.
            </p>

            <div class="seller-stars">
                ★★★★★
            </div>

            <a
                href="order.php?cake_id=1"
                class="seller-btn"
            >
                Order Now
            </a>

        </div>


        <!-- RED VELVET -->

        <div class="seller-card">

            <div class="seller-image">

                <img
                    src="image/redvelvetcake.jpg"
                    alt="Red Velvet Cake"
                >

                <span>POPULAR</span>

            </div>

            <h3>
                Red Velvet Cake
            </h3>

            <div class="seller-price">
                ₹550
            </div>

            <p>
                Soft red velvet cake with
                delicious cream cheese frosting.
            </p>

            <div class="seller-stars">
                ★★★★★
            </div>

            <a
                href="order.php?cake_id=2"
                class="seller-btn"
            >
                Order Now
            </a>

        </div>


        <!-- BLACK FOREST -->

        <div class="seller-card">

            <div class="seller-image">

                <img
                    src="image/blackforestcake.jpg"
                    alt="Black Forest Cake"
                >

                <span>FAVOURITE</span>

            </div>

            <h3>
                Black Forest Cake
            </h3>

            <div class="seller-price">
                ₹600
            </div>

            <p>
                Classic chocolate cake with
                cherries and fresh cream.
            </p>

            <div class="seller-stars">
                ★★★★★
            </div>

            <a
                href="order.php?cake_id=3"
                class="seller-btn"
            >
                Order Now
            </a>

        </div>


        <!-- BUTTERSCOTCH -->

        <div class="seller-card">

            <div class="seller-image">

                <img
                    src="image/butterscotchcake.jpg"
                    alt="Butterscotch Cake"
                >

                <span>NEW</span>

            </div>

            <h3>
                Butterscotch Cake
            </h3>

            <div class="seller-price">
                ₹500
            </div>

            <p>
                Creamy butterscotch cake with
                crunchy caramel.
            </p>

            <div class="seller-stars">
                ★★★★★
            </div>

            <a
                href="order.php?cake_id=4"
                class="seller-btn"
            >
                Order Now
            </a>

        </div>

    </div>


    <div class="view-all">

        <a href="cakes.php">
            View All Cakes →
        </a>

    </div>

</section>


<!-- =========================
     SMALL QUOTE
========================= -->

<section class="home-quote">

    <h2>
        "Every celebration deserves
        a little sweetness."
    </h2>

    <p>
        Fresh cakes • Beautiful moments • Sweet memories
    </p>

</section>


<?php
include 'footer.php';
?>