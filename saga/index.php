<?PHP 	// Syntaxe : ../site/?principale=url
		// Modéle à recopier dans le répertoire de base du site
	header ("Content-Type: text/html; charset=windows-1252");
	$_GET ['site'] = 'saga';
	require_once ("../bin_/fonctions.php");
	$f = table ("format");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<HTML>
	<HEAD>
		<TITLE>La saga des familles Cavailhez et Rouanet</TITLE>
		<META http-equiv="Content-Type" content="text/html; charset=windows-1252">
		<META http-equiv="Content-Language" content="fr">
		<META name="robots" content="noindex, nofollow">
		<META Indentifier-URLcontent="http://"> 
		<LINK rel="shortcut icon" href="http://cavailhez.fr/favicon/saga.ico">
		<META name="Copyright" content="Dominique Cavailhez 2007"> 
		<META name=description content="<?PHP print(is2 ($f, 'META description', 'Valeur', ''));?>">
		<META name=keywords    content="<?PHP print(is2 ($f, 'META keywords', 'Valeur', ''));?>">
	</HEAD>

	<FRAMESET rows=<?PHP print (is2 ($f, 'Hauteur banière', 'Valeur', 60));?>,* border="0" frameborder="0" frameSpacing="0">
		<FRAME
			name="banniere" 
			noresize 
			scrolling="no" 
			target="sommaire" 
			src=<?PHP print (fichier ("banniere.php") ."?site=$site")?>
		>
		<FRAMESET cols=<?PHP print (is2 ($f, 'Largeur sommaire', 'Valeur', 180));?>,*>
			<FRAME 
				name="sommaire" 
				noresize 
				target="principale" 
				src=<?PHP print (fichier ("sommaire.php") ."?site=$site&ouvre=1")?>
			>
			<FRAME 
				name="principale" 
				src=<?PHP print (isset ($A_principale) ? $A_principale : premiere_page ()); ?>
			>
		</FRAMESET>

		<NOFRAMES>
			<BODY>
				Cette page contient des FRAMES que votre navigateur ne peut pas afficher.
			</BODY>
		</NOFRAMES>
	</FRAMESET>
</HTML>
