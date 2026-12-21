<?PHP // Syntaxe : cree_remarque.php?site=site&id=123456789&cle=cle&retour=http:...

	$A_id = date ("YmdHis"); // Valeur de l'identifiant si création
	$A_cle = "";
	$_POST ['meme serveur'] = true;
	$niveau_autorise = 1;
	require_once ("../bin_/fonctions.php");

	html_head_body ();

///////////////////////////////////////////////////////////////////////////////////////////////////////////////

	$paragraphe = table ("paragraphe");

	print ("<P class=menu_titre>Faire une remarque sur :</P>"
		  ."<TABLE><TR><TD class=paragraphe_" .is ($paragraphe [$A_id], "Classe") .">"
		  .image (is ($paragraphe [$A_id], "Image"), 200, "style=FLOAT:left") 
		  .is ($paragraphe [$A_id], "Texte") .is ($paragraphe [$A_id], "Classe")
		  ."</TD></TR><TR><TD><BR>");
	
	for ( // Recherche de l'identifiant suivant
		$id_rem = $A_id; 
		isset ($paragraphe ["$id_rem"]); 
		$id_rem++);

	$menu = new Menu ('paragraphe', $id_rem);
	$menu->ligne ('Pospar',		"", 'hidden', '', "Suite texte");
	$menu->ligne ('Createur',	"", 'hidden', '', $user);
	$menu->ligne ('Cle',		"", 'hidden', '', $A_cle);
	$menu->ligne ('Texte',		"", "100:10", '', "Remarque de $user le " .date ("d/m/Y H:i:s") ."<BR>");
	$menu->boutons ();
	$menu->fin ();
?>
<?PHP html_fin_layout (); ?>
</BODY>
</HTML>
