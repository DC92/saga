<?PHP
	header ("Content-Type: text/html; charset=windows-1252");
	$qs = isset ($_SERVER ['QUERY_STRING']) && $_SERVER ['QUERY_STRING'] != '' ? '?' . $_SERVER ['QUERY_STRING'] : '';
	header ("Location: saga/index.php" . $qs);
	exit;
?>
