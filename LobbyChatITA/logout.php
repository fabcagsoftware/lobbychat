<?php
session_start();
session_destroy();
header('Location: index.php?success=' . urlencode('Logout effettuato con successo'));
exit;
?>