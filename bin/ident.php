<?PHP	// Syntaxe : ident.php?site=site&form=form
	// form = ident | mail | edit | cree | okcree

//	$_POST ['meme serveur'] = true;

	// Valeurs par défaut
	$AP_form = "ident";
	$AP_retour = "";

	$P_ident = "";
	$P_mdp = "";
	$P_nom = "";
	$P_adresse = "";
	$AP_web = "";
	$P_mail = "";

	$msg_ident_ident = "";
	$msg_ident_mdp = "";
	$msg_mail = "";
	$msg_cree_ident = "";
	$msg_cree_mdp = "";
	$msg_cree_nom = "Facultatif";
	$msg_cree_adr = "Facultatif";
//	$msg_cree_ville = "Facultatif";
	$msg_cree_mail = "Ne sera pas communiqué mais utilisé<BR>pour vous renvoyer votre mot de passe<BR>et router des messages privés.";
	$msg_cree_web = "Facultatif";

	require_once ("../bin_/fonctions.php");
	html_head_body ();

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
	if (isset ($AP_msg_msg))
		print ("<P><DIV class=menu_erreur>" .$AP_msg_msg ."</DIV></P>");

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// IDENTIFICATION

function Action_identifier ($bouton)
{
	global $user, $P_ident, $P_mdp, $site, $msg_ident_ident, $msg_ident_mdp, $AP_retour;
	$P_ident = strtolower ($P_ident);
	$users = table ("user", "Ident");

	if ($P_ident == "")
		$msg_ident_ident = "Vous devez saisir un identifiant";
	else if (!isset ($users [$P_ident]))
		$msg_ident_ident = "Identifiant inconnu";
	else if (!isset ($users [$P_ident] ['Mdp']) ||
			 $users [$P_ident] ['Mdp'] != $P_mdp)
		$msg_ident_mdp = "Mauvais mot de passe";
	else
	{
		ecrit_cookie ("user_$site", $P_ident);
		print ("<SCRIPT language=Javascript type=text/javascript>"
			  ."parent.frames['banniere'].location.replace('" .fichier ("banniere.php") ."?site=$site');"
			  ."</SCRIPT>");
		print ("<SCRIPT language=Javascript type=text/javascript>" // En plusieurs fois pour éviter de se faire jeter sur une ereur de la première ligne
			  ."window.location.replace('" .str_replace ("&action/desident", "", $AP_retour) ."');" // Enlever &action/desident sinon, ça boucle si la demande d'identification fait suite à une désidentification
			  ."</SCRIPT>");
	}
}

	$menu_ident = table ("menu-ident");
	if (strstr ("_ident_", "_$AP_form"."_"))
	{
		print ("<FORM method=POST action=$S_PHP_SELF>"
			  ."	<INPUT type=hidden name=site value=$site>"
			  ."	<INPUT type=hidden name=retour value=$AP_retour>"
			  ."	<TABLE>"
			  ."		<TR><TD align=right><P class=ident_form>Identifiant</P></TD>"
			  ."			<TD><INPUT type=text name=ident size=20 value='$P_ident'></TD>"
			  ."			<TD><DIV class=ident_erreur>$msg_ident_ident</DIV></TD></TR>"
			  ."		<TR><TD align=right><P class=ident_form>Mot de passe</P></TD>"
			  ."			<TD><INPUT type=password name=mdp size=20 value='$P_mdp'></TD>"
			  ."			<TD><DIV class=ident_erreur>$msg_ident_mdp</DIV></TD></TR>"
			  ."		<TR><TD> </TD>"
			  ."			<TD><INPUT type=submit value=Valider name=action/identifier></TD></TR>"
			  ."	<TABLE>"
			  ."</FORM>"

			  ."<BR><DIV class=menu_separe> </DIV><BR>"
			  ."<P class=menu_form>Vous n'avez pas d'identifiant ? "
			  ."<A class=menu_lien"
			  ." href=$S_PHP_SELF?site=$site&form=cree&retour=" .urlencode ($AP_retour) .""
			  ." title='Cliquez ici pour ouvrir un compte en quelques instants'>"
			  ."Créez un compte</A></P>"
			  ."<P class=menu_form>Vous avez oublié votre identifiant ou votre mot de passe ? "
			  ."<A class=menu_lien"
			  ." href=$S_PHP_SELF?site=$site&form=mail&retour=" .urlencode ($AP_retour) .""
			  ." title='Cliquez ici pour recevoir votre identifiant et votre mot de passe par mail'>"
			  ."Recevez le par mail</A></P>");
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// MAIL

function mail_valide ($P_mail)
{
	$mail_aro = explode ("@", $P_mail);
	if ($P_mail == "" ||
		count ($mail_aro) != 2)
		return false;
	else
	if (!ctype_alnum (
			str_replace ("@", "", 
			str_replace (".", "", 
			str_replace ("-", "", 
			str_replace ("_", "", $P_mail))))))
		return false;
	else
	{
		$mail_pnt = explode (".", $mail_aro [1]);
		if (count ($mail_pnt) < 2)
			return false;
	}
	return true;
}

function Action_ident_envoyer ($bouton)
{
	global $P_mail, $AP_form, $msg_mail, $AP_msg_msg, $S_SERVER_NAME;
	$mail_aro = explode ("@", $P_mail);
	if (!mail_valide ($P_mail))
		$msg_mail = "Format d'adresse mail incorrecte : $P_mail";
	else
	{
		$users = table ("user", "Ident");
		$compte = 1;
		foreach ($users as $user)
			if (isset ($user ['Mail']) && $user ['Mail'] == $P_mail)
			{
				if (!isset ($texte))
					$texte = "Ce message est envoyé par un robot du site $S_SERVER_NAME suite à la demande d'un utilisateur\n"
							."s'il ne vous concerne pas, détruisez le ou signalez le moi en répondant à ce mail.";
				$texte .= "\n\nCompte $compte :"; $compte++;
				if (isset ($user ['Ident']))	$texte .= "\nIdentificateur : " .$user ['Ident'];
				if (isset ($user ['Mdp']))		$texte .= "\nMot de passe : " .$user ['Mdp'];
				if (isset ($user ['Niveau']))	$texte .= "\nNiveau d'autorisation : " .nom_niveau ($user ['Niveau']);
			}
		if (!isset ($texte))
			$msg_mail = "L'adresse mail $P_mail n'est pas dans la base des utilisateurs identifiés";
		else
		{
			$flag = mail ($P_mail, "Votre identification sur $S_SERVER_NAME", $texte, "From:webmestre@cavailhez.fr");
			if ($flag)
			{
				$AP_form = "ident";
				$AP_msg_msg = "Vos identifiant et mot de passe vous ont été envoyés à votre adresse $P_mail";
			}
		}
	}
}

function Action_ident_mail_annuler ($bouton)
{
	global $AP_form;
	$AP_form = "ident";
}

	if (strstr ("_mail_", "_$AP_form"."_"))
	{
		if (isset ($msg_mail))
			print ("<P><DIV class=menu_erreur>" .$msg_mail ."</DIV></P>");

		print ("<FORM method=POST action=$S_PHP_SELF>"
			  ."	<INPUT type=hidden name=site value=$site>"
			  ."	<INPUT type=hidden name=retour value=$AP_retour>"
			  ."	<INPUT type=hidden name=form value=mail>"
			  ."	<P class=menu_form>Recevez votre identifiant et votre mot de passe par mail</P>"
			  ."	<P class=menu_form>Votre adresse mail :"
			  ."	<INPUT type=text name=mail size=60 value='$P_mail'>"
			  ."	<INPUT type=submit value=Envoyer name=action/ident_envoyer></P>"
			  ."	<INPUT type=submit value=Annuler name=action/ident_mail_annuler></P>"
			  ."</FORM>");
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// CREE

function Action_ident_creer ($bouton)
{
	global $P_ident, $msg_cree_ident, $msg_cree_mdp, $msg_cree_mail, $msg_cree_web, 
		   $P_mdp, $P_mail, $P_nom, $P_nom, $P_adresse, $AP_web, $P_code, $P_ville, $AP_form, $site;
	$P_ident = strtolower ($P_ident);
	$users = table ("user", "Ident");
	if ($P_ident == "")
		$msg_cree_ident = "Vous devez entrer un identifiant";
	else
	if (isset ($users [$P_ident]))
		$msg_cree_ident = "Identifiant déjà utilisé";
	else
	if (!ctype_alnum ($P_ident))
		$msg_cree_ident = "L'dentifiant ne doit comporter que des caractères alphabétiques ou numériques";
	else
	if ($P_mdp == "")
		$msg_cree_mdp = "Vous devez entrer un mot de passe";
	else
	if (!mail_valide ($P_mail))
		$msg_cree_mail = "Adresse mail invalide";
	else
	{
		$new_data ['user'] [time ()] = array (
			'Ident' => $P_ident,
			'Mdp' => $P_mdp,
			'Niveau' => '5', // Par défaut
			'Mail' => $P_mail,
			'Nom' => $P_nom,
			'Adresse' => $P_adresse,
			'Web' => $AP_web,
			);
		ecrit_data ($new_data);
		ecrit_cookie ("user_$site", $P_ident);
		$AP_form = "okcree";
		print ("<SCRIPT language=Javascript type=text/javascript>"
			  ."parent.frames['banniere'].location.replace('" .fichier ("banniere.php") ."?site=$site');"
			  ."</SCRIPT>");
	}
}

function Action_ident_modif ($bouton)
{
	global $P_ident, $msg_cree_ident, $msg_cree_mdp, $msg_cree_mail, $msg_cree_web, $AP_msg_msg, $AP_web,
		   $P_mdp, $P_mail, $P_nom, $P_adresse, $AP_form, $site;
	$users = table ("user", "Ident");
	if (!isset ($users [$P_ident] ['IdentOrigine']))
	{
		$msg_cree_mail = "Identifiant inconnu";
		return;
	}
	$id = $users [$P_ident] ['IdentOrigine'];

	if ($P_mdp == "")
		$msg_cree_mdp = "Vous devez entrer un mot de passe";
	else
	if (!mail_valide ($P_mail))
		$msg_cree_mail = "Adresse mail invalide";
	else
	{
		$new_data ['user'] [$id] = array (
			'Mdp' => $P_mdp,
			'Mail' => $P_mail,
			'Nom' => $P_nom,
			'Adresse' => $P_adresse,
			'Web' => $AP_web,
			);
		ecrit_data ($new_data);
		$AP_msg_msg = "Modifications enregistrées";
	}
}

	if (strstr ("_okcree_", "_$AP_form"."_"))
	{
		print ("<P class=menu_form>L'identifiant $P_ident à été crée</P>"
			  ."<P class=menu_form><A class=menu_lien href=$AP_retour>Cliquez ICI pour continuer</A></P>");
	}

	if (strstr ("_cree_", "_$AP_form"."_"))
	{
		print ("<P class=menu_titre>Créez un identifiant</P>");
		$input_ident = "";
		$txt_action = "Créer";
		$fnc_action = "ident_creer";
		$form_ident = "cree";
	}

	if (strstr ("_edit_", "_$AP_form"."_"))
	{
		print ("<P class=menu_titre>Editez votre compte</P>");
		if ($P_ident == "")
		{
			$users = table ("user", "Ident");
			if (isset ($user)) $P_ident = $user;
			if (isset ($users [$user] ['Mdp']))		$P_mdp	= $users [$user] ['Mdp'];
			if (isset ($users [$user] ['Mail']))	$P_mail	= $users [$user] ['Mail'];
			if (isset ($users [$user] ['Nom']))		$P_nom	= $users [$user] ['Nom'];
			if (isset ($users [$user] ['Adresse']))	$P_adresse = $users [$user] ['Adresse'];
			if (isset ($users [$user] ['Web']))	$AP_web	= $users [$user] ['Web'];
		}
		$input_ident = "READONLY style=background-color:#d0d0d0";
		$txt_action = "Enregistrer";
		$fnc_action = "ident_modif";
		$form_ident = "edit";
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// CREATION USER
	if (strstr ("_cree_edit_", "_$AP_form"."_"))
	{
		print ("<FORM method=POST action=$S_PHP_SELF>"
			  ."	<INPUT type=hidden name=site value=$site>"
			  ."	<INPUT type=hidden name=retour value=$AP_retour>"
			  ."	<INPUT type=hidden name=form value=$form_ident>"
			  ."		<TABLE>"
			  ."		<TR><TD align=right><P class=menu_form>Identifiant</P></TD>"
			  ."			<TD><INPUT type=text name=ident size=20 value='$P_ident' $input_ident></TD>"
			  ."			<TD><DIV class=menu_erreur>$msg_cree_ident</DIV></TD></TR>"

			  ."		<TR><TD align=right><P class=menu_form>Mot de passe</P></TD>"
			  ."			<TD><INPUT type=text name=mdp size=20 value='$P_mdp'></TD>"
			  ."			<TD><DIV class=menu_erreur>$msg_cree_mdp</DIV></TD></TR>"

			  ."		<TR><TD align=right><P class=menu_form>Prénom Nom</P></TD>"
			  ."			<TD><INPUT type=text name=nom size=70 value='$P_nom'>&nbsp;&nbsp;"
//			  ."			<INPUT type=text name=nom size=30 value='$P_nom'></TD>"
			  ."			<TD><DIV class=menu_erreur>$msg_cree_nom</DIV></TD></TR>"

//		return "<TEXTAREA cols=" .$formats [0] ." rows=" .$formats [1] ." name='$nom_champs'>$init\n";
			  ."		<TR><TD align=right><P class=menu_form>Adresse<BR>n° rue<BR>code ville</P></TD>"
			  ."			<TD><TEXTAREA cols=53 rows=3 name=adresse>" .str_replace ('<BR>', "\n", $P_adresse) ."</TEXTAREA>&nbsp;&nbsp;"
//			  ."			<INPUT type=text name=rue size=50 value='$P_rue'></TD>"
			  ."			<TD><DIV class=menu_erreur>$msg_cree_adr</DIV></TD></TR>"

//			  ."		<TR><TD align=right><P class=menu_form>Code postal | Ville</P></TD>"
//			  ."			<TD><INPUT type=text name=code size=5 value='$P_code'>&nbsp;&nbsp;"
//			  ."			<INPUT type=text name=ville size=50 value='$P_ville'></TD>"
//			  ."			<TD><DIV class=menu_erreur>$msg_cree_ville</DIV></TD></TR>"

			  ."		<TR><TD align=right><P class=menu_form>Mail</P></TD>"
			  ."			<TD><INPUT type=text name=mail size=70 value='$P_mail'></TD>"
			  ."			<TD><DIV class=menu_erreur>$msg_cree_mail</DIV></TD></TR>"
			  ."		<TR><TD> </TD>"

			  ."		<TR><TD align=right><P class=menu_form>Site Web</P></TD>"
			  ."			<TD><INPUT type=text name=web size=70 value='$AP_web'></TD>"
			  ."			<TD><DIV class=menu_erreur>$msg_cree_web</DIV></TD></TR>"
			  ."		<TR><TD> </TD>"

			  ."			<TD align=center><INPUT type=submit value=$txt_action name=action/$fnc_action></TD></TR>"
			  ."	<TABLE>"
			  ."</FORM>");
	}
?>
</BODY>
</HTML>
