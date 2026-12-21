<?PHP // Syntaxe : edit_page.php?site=site&cle=cle
	// ... 

	$_POST ['meme serveur'] = true;
	$niveau_autorise = 9;
	require_once ("../bin_/fonctions.php");

	html_head_body ();
///////////////////////////////////////////////////////////////////////////////////////////////////////////////

	print ("<FORM action=$S_REQUEST_URI method=POST enctype=multipart/form-data>"
		  ."	<INPUT type=hidden name=site value=$site>");
	if (isset ($AP_retour))
		print ("	<INPUT type=hidden name=retour value=$AP_retour>");
	print ("	<INPUT type=submit value='Enregistrer et revenir' name=action/modif_data>"
		  ."	<INPUT type=submit value='Enregistrer'            name=action/modif_data>"
		  ."	<INPUT type=submit value='Annuler et revenir'     name=action/modif_data>"
		  ."	<TABLE border=1 cellspacing=0 cellpadding=0>"
		  ."<TR><TD>Ordre</TD><TD>Del</TD><TD>Image</TD><TD>Texte</TD><TD>Edit</TD></TR>");

	$page = table ("paragraphe");
	ksort ($page, SORT_STRING);
	foreach ($page as $id => $par)
	{
		print ("<TR><TD valign=center>" .edit_champs ("new_data/paragraphe/$id/Index", "15", $id)
			  ."	<INPUT type=hidden name=new_data/paragraphe/$id/Image value='" .is ($par, 'Image') ."'>\n"
			  ."	<INPUT type=hidden name=new_data/paragraphe/$id/Texte value='" .is ($par, 'Texte') ."'>\n"
			  ."</TD><TD><P align=center><INPUT type=checkbox name=delete_data/paragraphe/$id></P>"
			  ."</TD><TD align=center>" .image (is ($par, 'Image'), 60)
			  ."</TD><TD><TEXTAREA cols=80 rows=3 readonly style=background-color:#e0e0e0>" .is ($par, 'Texte') ."</TEXTAREA>"
			  .'</TD><TD><A title="Modifier le texte, l\'image ou la présentation"'
			  ."		 href=../bin/edit_paragraphe.php?site=$site&id=$id&retour=" .urlencode ($S_REQUEST_URI) .">"
			  ."		 <IMG border=0 src=../bin/modifier.gif></A>"
			  ."</TR></TD>");
	}
	print ("</TR></TABLE></FORM>");
?>

<?PHP html_fin_layout (); ?>
</BODY>
</HTML>
