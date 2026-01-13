<?php
session_start();
session_destroy();

// Redirigir a la página pública principal
header("Location: /paw_resort/index.php");
exit;
