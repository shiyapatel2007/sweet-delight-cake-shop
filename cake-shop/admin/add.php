<?php

include "../db.php";
include "header.php";


if (isset($_POST['save'])) {


$name =
trim($_POST['name']);

$price =
(float)$_POST['price'];

$category =
$_POST['category'];

$description =
$_POST['description'];

$image =
$_POST['image'];


$stmt =
mysqli_prepare(
    $conn,

    "INSERT INTO cakes
    (
        name,
        price,
        category,
        description,
        image
    )
    VALUES
    (?, ?, ?, ?, ?)"
);


mysqli_stmt_bind_param(
    $stmt,
    "sdsss",
    $name,
    $price,
    $category,
    $description,
    $image
);


mysqli_stmt_execute($stmt);


header(
    "Location: cakes.php"
);

exit;

}

?>


<div class="admin-form">

<h1>
Add New Cake
</h1>


<form method="post">


<label>
Cake Name
</label>

<input
name="name"
required>


<label>
Price (₹)
</label>

<input
type="number"
name="price"
required>


<label>
Category
</label>

<select
name="category"
required>

<option>
Chocolate
</option>

<option>
Red Velvet
</option>

<option>
Black Forest
</option>

<option>
Butterscotch
</option>

<option>
Pineapple
</option>

<option>
Blueberry
</option>

<option>
Strawberry
</option>

</select>


<label>
Description
</label>

<textarea
name="description"
required>
</textarea>


<label>
Image
</label>

<select name="image">

<option>
chocolate.svg
</option>

<option>
redvelvet.svg
</option>

<option>
blackforest.svg
</option>

<option>
butterscotch.svg
</option>

<option>
pineapple.svg
</option>

<option>
blueberry.svg
</option>

<option>
strawberry.svg
</option>

</select>


<button
class="btn"
name="save">

Save Cake

</button>


<a
class="cancel"
href="cakes.php">

Cancel

</a>


</form>

</div>


<?php

include "footer.php";

?>