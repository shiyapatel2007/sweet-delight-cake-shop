<?php
include 'header.php';
?>

<section class="banner">

    <h1>Contact Us</h1>

    <p>
        We would love to hear from you
    </p>

</section>


<section class="contact-section">

    <div class="contact-box">

        <h2>Get In Touch</h2>

        <p>
            Have a question or need help with
            your order? Contact us.
        </p>


        <div class="contact-info">

            <div>
                📞
                <strong>Phone</strong>
                <br>
                +91 9328154449
            </div>


            <div>
                ✉️
                <strong>Email</strong>
                <br>
                sweetdelight@gmail.com
            </div>


            <div>
                📍
                <strong>Address</strong>
                <br>
                Gujarat, India
            </div>

        </div>


        <form method="post">

            <label>Your Name</label>

            <input
                type="text"
                name="name"
                placeholder="Enter your name"
                required
            >


            <label>Email</label>

            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                required
            >


            <label>Message</label>

            <textarea
                name="message"
                placeholder="Enter your message"
                required
            ></textarea>


            <button
                type="submit"
                class="btn"
            >
                Send Message
            </button>

        </form>

    </div>

</section>


<?php
include 'footer.php';
?>