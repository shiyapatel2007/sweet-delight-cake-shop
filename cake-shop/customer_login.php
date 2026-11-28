<?php

session_start();

include "db.php";

$error = "";
$success = "";

// Registration success message
if (isset($_GET["registered"])) {
    $success = "Registration successful! Please login.";
}


// LOGIN PROCESS

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");

    $password = $_POST["password"] ?? "";

    $redirect = $_POST["redirect"] ?? "";


    // Check empty fields

    if ($email === "" || $password === "") {

        $error = "Please enter your email and password.";

    } else {

        // Find customer in database

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, name, email, password
             FROM users1
             WHERE email = ?"
        );


        if (!$stmt) {

            $error = "Database error: " . mysqli_error($conn);

        } else {

            mysqli_stmt_bind_param($stmt, "s", $email);

            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            $user = mysqli_fetch_assoc($result);

            mysqli_stmt_close($stmt);


            // Verify password

            if ($user && password_verify($password, $user["password"])) {

                // Create secure session

                session_regenerate_id(true);

                $_SESSION["customer_id"] = $user["id"];

                $_SESSION["customer_name"] = $user["name"];

                $_SESSION["customer_email"] = $user["email"];


                // Redirect after successful login

                if (
                    preg_match(
                        '/^order\.php\?cake_id=[1-9][0-9]*$/',
                        $redirect
                    )
                ) {

                    header("Location: " . $redirect);

                    exit;

                } else {

                    header("Location: index.php");

                    exit;

                }

            } else {

                $error = "Invalid email or password.";

            }

        }

    }

}


// HEADER

include "header.php";

?>


<!-- CUSTOMER LOGIN PAGE -->

<section class="login-page">

    <div class="login-card">

        <div>🍰</div>

        <h1>Customer Login</h1>

        <p>Welcome back to Sweet Delight!</p>


        <!-- SUCCESS MESSAGE -->

        <?php if ($success !== ""): ?>

            <div class="success-message">

                <?= htmlspecialchars($success) ?>

            </div>

        <?php endif; ?>


        <!-- ERROR MESSAGE -->

        <?php if ($error !== ""): ?>

            <div class="error">

                <?= htmlspecialchars($error) ?>

            </div>

        <?php endif; ?>


        <!-- LOGIN FORM -->

        <form method="POST" action="user_login.php">

            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                required
            >


            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >


            <!-- REDIRECT URL -->

            <input
                type="hidden"
                name="redirect"
                value="<?= htmlspecialchars(
                    $_POST['redirect'] ?? $_GET['redirect'] ?? ''
                ) ?>"
            >


            <button type="submit" class="btn full">

                Login

            </button>

        </form>


        <p>

            Don't have an account?

            <a href="register.php">Register Here</a>

        </p>


    </div>

</section>


<?php include "footer.php"; ?>