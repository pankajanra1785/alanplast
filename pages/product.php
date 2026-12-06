<?php
$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: ../product-details.php' . ($query ? '?' . $query : ''));
exit;
