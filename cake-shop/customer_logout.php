```php
<?php

session_start();

/* Remove customer login session */

unset($_SESSION["customer_id"]);
unset($_SESSION["customer_name"]);
unset($_SESSION["customer_email"]);

/* Keep any unrelated session data */

session_regenerate_id(true);

header("Location: index.php");
exit;

?>
```
