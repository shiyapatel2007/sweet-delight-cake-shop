```php
<?php
session_start();

include "db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if ($name === "" || $email === "" ||
        $password === "" || $confirm_password === "") {

        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {

        $error = "Password must contain at least 8 characters.";

    } elseif ($password !== $confirm_password) {

        $error = "Passwords do not match.";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id FROM users1 WHERE email = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $existing_user = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        if ($existing_user) {

            $error = "This email is already registered.";

        } else {

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO users1 (name, email, password)
                 VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $name,
                $email,
                $hashed_password
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                header("Location: customer_login.php?registered=1");
                exit;

            } else {

                $error = "Registration failed. Please try again.";
                mysqli_stmt_close($stmt);
            }
        }
    }
}

include "header.php";
?>

<section class="login-page">

    <div class="login-card">

        <div>🎂</div>

        <h1>Create Account</h1>

        <p>Register with Sweet Delight</p>

        <?php if ($error !== ""): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">

            <input
                type="text"
                name="name"
                placeholder="Enter your full name"
                value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                maxlength="100"
                required
            >

            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                maxlength="150"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Create password (minimum 8 characters)"
                minlength="8"
                required
            >

            <input
                type="password"
                name="confirm_password"
                placeholder="Confirm password"
                minlength="8"
                required
            >

            <button type="submit" class="btn full">
                Create Account
            </button>

        </form>

        <p>
            Already have an account?
            <a href="customer_login.php">Login Here</a>
        </p>

    </div>

</section>

<?php include "footer.php"; ?>
```
