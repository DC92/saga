<?PHP // Syntaxe : mail.php?site=site&at=dominique

//	$_POST ['meme serveur'] = true;
	$niveau_autorise = 1;
	require_once ("../bin_/fonctions.php");

	html_head_body ();

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
?>

Cet utilitaire vous permet d'envoyer un mail à un correspondant.<BR>
Pour respecter son anonymat, son adresse ne vous sera pas communiquée.<BR>
Par contre, votre correspondant recevra votre adresse et pourra vous répondre s'il le désire.<BR>
Vous recevrez une copie de ce mail.<BR>
<BR>

<?PHP
	$users = array_merge (
		table ("user"   , "Ident"), 
		table ("contact", "Ident")); 

	if (isset ($user) &&
		isset ($users [$user] ['Mail']) &&
		isset ($AP_at) &&
		isset ($users [$AP_at] ['Mail']) &&
//		isset ($AP_from) && $AP_from != '' &&
//		isset ($AP_texte) && $AP_texte != '' &&
		isset ($AP_titre) && $AP_titre != '')
	{
		if (mail ($users [$user] ['Mail'],
				  strtr ($AP_titre, $inv_car_rep_saisie), 
					"De : " .$users [$user ] ['Nom'] ."\r\n" 
					."A : " .$users [$AP_at] ['Nom'] ." (adresse cachée)\r\n"
					."Copie : " .$users [$user] ['Nom'] ."\r\n\r\n"
					.strtr ($AP_texte, $inv_car_rep_saisie) 
					."\r\n\r\nCe mail vous est envoyé par l'intermédiaire du site http://saga.cavailhez.fr\r\n" 
					."S'il n'est pas le bienvenu, signalez le moi à mailto:webmestre@cavailhez.fr", 
				 "From:" .$users [$user] ['Mail'] ."\r\nBcc:" .$users [$AP_at] ['Mail']))
			print ("Votre mail à été envoyé");
		else
			print ("Erreur envoi du mail");
	}
	else
	if (!isset ($AP_at))
		print ("Destinataire du mail inconnu<BR>");
	else
	if (!isset ($users [$AP_at]))
		print ("Utilisateur $AP_at inconnu<BR>");
	else
	if (!isset ($users [$AP_at] ['Mail']))
		print ("L'utilisateur $AP_at n'a pas déclaré son adresse mail");
	else
	if (!isset ($users [$user] ['Mail']))
		print ("Vous n'avez pas déclaré votre adresse mail");
	else
	{
		print ("<B>Envoyer un mail à " .is2 ($users, $AP_at, 'Nom') ."</B><BR>"
			  ."<FORM method=POST action=../bin/mail.php>"
			  ."<INPUT type=hidden name=site value=$AP_site>"
			  ."<INPUT type=hidden name=at value=$AP_at>"
//			  ."<INPUT type=hidden name=from value=" .$users [$user] ['Mail'] .">"
//			  ."<INPUT type=hidden name=to value=" .$users [$AP_at] ['Mail'] .">"
			  ."<P>Titre : <INPUT type=text name=titre size=80 value=\"" .is ($_POST, 'titre') ."\">");
		if (isset ($AP_to) &&
			isset ($AP_titre) && $AP_titre == '')
			print ("<DIV class=menu_erreur>Vous devez mettre un titre</DIV>");
		print ("</P><P>Texte :<TEXTAREA rows=10 name=texte cols=80>" .is ($_POST, 'texte') ."</TEXTAREA>");
//		if (isset ($AP_to) &&
//			isset ($AP_texte) && $AP_texte == '')
//			print ("<DIV class=menu_erreur>Vous devez mettre un texte</DIV>");
		print ("</P><P><BR>"
			  ."	<INPUT type=submit value=Envoyer name=B1>"
			  ."</P></FORM>");
	}
?>
<?PHP html_fin_layout (); ?>
</BODY>
</HTML>
