<?php

session_start();

$error = "";


if (isset($_POST['login'])) {

$email =
$_POST['email'];

$password =
$_POST['password'];


if (
    $email == "admin@gmail.com"
    &&
    $password == "admin123"
) {

$_SESSION['admin'] = true;

header(
    "Location: admin/index.php"
);

exit;

} else {

$error =
"Invalid email or password.";

}

}


include "header.php";

?>


<div class="login-page">

<div class="login-card">

<div>
🍰
</div>

<h1>
Welcome Back
</h1>

<p>
Login to your admin account
</p>


<?php

if ($error) {

echo "<div class='error'>
$error
</div>";

}

?>


<form method="post">


<input
type="email"
name="email"
placeholder="Enter your email"
required>


<input
type="password"
name="password"
placeholder="Enter your password"
required>


<button
class="btn full"
name="login">

Login

</button>


</form>


<small>

Demo:

admin@gmail.com

/

admin123

</small>

</div>

</div>


<?php

include "footer.php";

?>