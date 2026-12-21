<?PHP 	// Syntaxe : ../site/?principale=url
		// Modèle à recopier dans le répertoire de base du site
	header ("Content-Type: text/html; charset=windows-1252");
	$_GET ['site'] = 'saga';
	require_once ("../bin_/fonctions.php");
	$cible = isset ($A_principale) && $A_principale != '' ? $A_principale : premiere_page ();
	header ("Location: $cible");
	exit;
?>
