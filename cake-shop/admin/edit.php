<?php

include "../db.php";
include "header.php";


$id =
(int)$_GET['id'];


$result =
mysqli_query(
    $conn,
    "SELECT * FROM cakes
     WHERE id=$id"
);


$cake =
mysqli_fetch_assoc(
    $result
);


if (isset($_POST['update'])) {


$name =
$_POST['name'];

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

    "UPDATE cakes SET

    name=?,

    price=?,

    category=?,

    description=?,

    image=?

    WHERE id=?"
);


mysqli_stmt_bind_param(
    $stmt,
    "sdsssi",
    $name,
    $price,
    $category,
    $description,
    $image,
    $id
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
Update Cake
</h1>


<form method="post">


<label>
Cake Name
</label>

<input
name="name"
value="<?php

echo htmlspecialchars(
    $cake['name']
);

?>"
required>


<label>
Price
</label>

<input
type="number"
name="price"
value="<?php
echo $cake['price'];
?>"
required>


<label>
Category
</label>

<input
name="category"
value="<?php

echo htmlspecialchars(
    $cake['category']
);

?>"
required>


<label>
Description
</label>

<textarea
name="description"
required><?php

echo htmlspecialchars(
    $cake['description']
);

?></textarea>


<label>
Image
</label>

<select name="image">

<?php

$images = [

"chocolate.svg",

"redvelvet.svg",

"blackforest.svg",

"butterscotch.svg",

"pineapple.svg",

"blueberry.svg",

"strawberry.svg"

];


foreach (
    $images as $image
) {

$selected =
$cake['image'] ==
$image
? "selected"
: "";

echo "
<option
$selected>
$image
</option>
";

}

?>

</select>


<button
class="btn"
name="update">

Update Cake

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