<?php
session_start();
 if($_SESSION[userid]==$_REQUEST[puser]){  } else {?> <script>
parent.location = "index.php"
</script><?php } ?>
