<?php
$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: ../category-details.php' . ($query ? '?' . $query : ''));
exit;
