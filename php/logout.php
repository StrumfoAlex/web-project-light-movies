<?php

require_once 'includes/sessions.php';

logoutUser();

header("Location: ../login.html?logout=success");
exit();
?>