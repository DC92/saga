<?PHP	// Syntaxe : banniere.php?site=site

//	$_POST ['meme serveur'] = true;
	require_once ("../bin_/fonctions.php");
	html_head_body ();

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
	$nom_nom_user = "K_user_$site";

	if (isset ($$nom_nom_user))
	{
		$nom_user = ucfirst	($$nom_nom_user);

		print("<A class=banniere_desident"
			 ."	href=$S_PHP_SELF?site=$site&action/desident"
			 ."	title='Cliquez ici pour	ne plus	être identifié'>"
			 ."	Déconnexion	</A>");

		print("<A class=banniere_ident"
			 ."	href=../bin/ident.php?site=$site&form=edit"
			 ."	target=principale"
			 ."	title='Cliquez ici pour	éditer les paramètres du compte $nom_user'>"
			 ."	Identifié : $nom_user </A>");

		if ($niveau	>= 9)
			print("<A class=banniere_ident"
				 ."	href=../bin/edit_table.php?site=$site"
				 ."	target=_top"
				 ."	title='Réservé aux administrateurs'>"
				 ."	Admin	</A>");
	}
	else
		print("<A class=banniere_ident"
			 ."	href=../bin/ident.php?site=$site&form=ident&retour=" .premiere_page	()
			 ."	target=principale"
			 ."	title='Cliquez ici pour	vous identifier'>"
			 ."	Identification </A>");

	if (isset ($reafficher_principale))
		print ("<SCRIPT language=Javascript	type=text/javascript>"
			  ."parent.frames['principale'].location.replace('" .premiere_page () ."');"
			  ."</SCRIPT>");
?>

</BODY>
</HTML>
