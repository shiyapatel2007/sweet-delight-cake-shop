<?php

include "auth.php";

include "../db.php";


$id =
(int)$_GET['id'];


$stmt =
mysqli_prepare(
    $conn,
    "DELETE FROM cakes
     WHERE id=?"
);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);


mysqli_stmt_execute($stmt);


header(
    "Location: cakes.php"
);

exit;

?>