<?php
session_start();
if($_SESSION[stype]=="1"){?>
		<script>parent.location = "admin/welcome.php"</script>
<?php }
else if($_SESSION[stype]=="2"){	?>
        <script>parent.location = "start.php"</script>
<?php }
else if($_SESSION[stype]=="3"){ ?>
        <script>parent.location = "location/home.php"</script>
<?php }
else if($_SESSION[stype]=="4"){?>
        <script>parent.location = "location/home.php"</script>
<?php }
else {?>
        <script>parent.location = "sessionExpire.php"</script>
<?php } ?>
