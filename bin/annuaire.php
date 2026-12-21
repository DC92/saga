<?PHP 	// Syntaxe : mail.php?site=site
	// ... 

	$A_cle = '_';
	$A_page = 1;
	$A_ligne = 5;
	require_once ("../bin_/fonctions.php");
	html_head_body ();

///////////////////////////////////////////////////////////////////////////////////////////////////////////////

	print ("<blockquote><BR><P style=margin-bottom:5><B>Liste des utilisateurs inscrits sur le site :</B></P>");
	print ("<TABLE cellpadding=4>");//<TR><TD><B>Nom</B></TD><TD><B>Envoyer un mail</B></TD><TD><B>Site web personnel</B></TD></TR>");

	$user = table ("user");
	foreach ($user as $u)
		if (isset ($u ['Mail']) || isset ($u ['Web']))
	{
		print ("<TR><TD>");
		if (isset ($u ['Nom']))
			print ($u ['Nom']);
		else
		if (isset ($u ['Ident']))
			print ($u ['Ident']);
		print ("</TD><TD>");
		if (isset ($u ['Mail']))
			print ("<A class=menu_lien href=../bin/mail.php?site=$site&at=" .$u ['Ident'] .">Envoyer un mail</A>");
		else
			print ("&nbsp;");
		print ("</TD><TD>");
		if (isset ($u ['Web']))
			print ("<A class=menu_lien href=" .$u ['Web'] ." target=_blank>Site web personnel</A>");
		else
			print ("&nbsp;");
		print ("</TD></TR>");
	}
	print ("</TABLE>");

	print ("<BR><P style=margin-bottom:5><B>Liste des contacts non inscrits sur le site :</B></P>");
	print ("<TABLE cellpadding=4>");//<TR><TD><B>Nom</B></TD><TD><B>Envoyer un mail</B></TD><TD><B>Site web personnel</B></TD></TR>");
	$contact = table ("contact");
	foreach ($contact as $u)
		if (isset ($u ['Mail']) || isset ($u ['Web']))
	{
		print ("<TR><TD>");
		if (isset ($u ['Nom']))
			print ($u ['Nom']);
		else
		if (isset ($u ['Ident']))
			print ($u ['Ident']);
		print ("</TD><TD>");
		if (isset ($u ['Mail']))
			print ("<A class=menu_lien href=../bin/mail.php?site=$site&at=" .$u ['Ident'] .">Envoyer un mail</A>");
		else
			print ("&nbsp;");
		print ("</TD><TD>");
		if (isset ($u ['Web']))
			print ("<A class=menu_lien href=" .$u ['Web'] ." target=_blank>Site web personnel</A>");
		else
			print ("&nbsp;");
		print ("</TD></TR>");
	}
	print ("</TABLE>");

?>

<BR clear=both><FONT size=1>
Selon la loi Informatique et Libertés, 
toute personne figurant sans son consentement 
peut exiger un retrait immédiat, pour elle et ses enfants mineurs. 
Contactez moi à <A class=menu_lien href="mailto:Webmestre@Cavailhez.Fr">Webmestre@Cavailhez.Fr</A>
</FONT>

<?PHP html_fin_layout (); ?>
</BODY>
</HTML>
