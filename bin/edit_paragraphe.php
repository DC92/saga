<?PHP // Syntaxe : edit_paragraphe.php?site=site&id=123456789&cle=cle&retour=http:...

	$A_id = date ("YmdHis"); // Valeur de l'identifiant si création
	$A_texte = '';
	$_POST ['meme serveur'] = true;
	$niveau_autorise = 5;
	require_once ("../bin_/fonctions.php");

	html_head_body ();

///////////////////////////////////////////////////////////////////////////////////////////////////////////////

//	$paragraphe = table ("paragraphe");

	print ("<P class=menu_titre>Edition du paragraphe $A_id :</P>");

	$menu = new Menu ('paragraphe', $A_id);
	$menu->ligne ('Createur',	"Créateur",									'Readonly',		 '', $user);
//	$menu->ligne ('Createur',	"Créateur",									'Readonly');
	$menu->ligne ('Texte',		"",											'100:10',		 '', $A_texte);
	$menu->ligne ('Image',		"",											'upload:60:100', '', '', 8);
	$menu->ligne ('Taille',		"Taille max de l'image", 					'',				 '', '', 8);
	$menu->ligne ('Pospar',		"Position du paragraphe dans la page", 		'',				 '', '', 8);
	$menu->ligne ('Posimg',		"Position de l´image par rapport au texte",	'',				 '', '', 8);
	$menu->ligne ('Posver',		"Position verticale dans la case", 			'',				 '', '', 8);
	$menu->ligne ('Classe',		'Présentations<BR>' .exemples_classe (), 	'',				 '', '', 8);
	if (isset ($A_cle))
		$menu->ligne ('Cle',	"",											'hidden',		 '', $A_cle);
	$menu->ligne ('Pospar',	"",												'hidden',		 '', 'Nouveau paragraphe');
	$menu->boutons ();
	$menu->fin ();

?>
<?PHP html_fin_layout (); ?>
</BODY>
</HTML>
