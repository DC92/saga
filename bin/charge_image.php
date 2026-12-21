<?PHP // Syntaxe : charge_image.php?site=site&img=fichier&ff=format_fichier&fz=format_zone
	// Pour appeler à l'intérieur d'un iFRAME

//	$_POST ['meme serveur'] = true;
	require_once ("../bin_/fonctions.php");

	html_head_body ("#c0c0c0", false);
///////////////////////////////////////////////////////////////////////////////////////////////////////////////

	$im = new Image ($A_img);
	$im->lien = str_replace ("&acute;", "'", $A_lien);

//dump($_GET);

//	print ($im->affiche ($A_ff));
$im->optim ($A_ff);
		print $im->balise ($A_fz);


//	$im->bulle    = $A_bulle;
//	$im->attribut = "target=_parent";
//	print (str_replace ('<', '', $im->affiche ($A_l ['x'], $A_l ['y'])));

//$u = new URL ("../bin/trace.dat");
//$u ->ajoute ("\n$A_lien\n");

?>

</BODY>
</HTML>
