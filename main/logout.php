<?php
session_start();           
session_unset();          
session_destroy(); 

header("Location: ../pagedsffds/index.php");
exit();
