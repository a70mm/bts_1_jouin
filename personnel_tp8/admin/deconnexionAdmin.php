<?php
session_start();


session_destroy();
header('Location: formConnAdmin.php?message=' . urlencode('Vous êtes déconnecté'));
exit;
?>