<?PHP // Syntaxe : ../bin/index.php
	// ... 

	$_GET ['site'] = 'bin';
	$niveau_autorise = 9;
	require_once ("../bin_/fonctions.php");

	html_head_body ();
///////////////////////////////////////////////////////////////////////////////////////////////////////////////

// Informations sur le serveur
	print ("<BLOCKQUOTE>");
	print ("<P class=titre>Utilisateur :</P>");
	print ("<P class=texte>$user / <A href=$S_PHP_SELF?site=bin&action/desident>Déconnexion </A></P>");
	print ("<P class=titre>Serveur $self->srv</P>");
	print ("<P class=texte>Informations sur le serveur : <A href=../bin/?phpinfo>phpinfo</A> / <A href=../bin/>retour</A></P>");
	if (isset ($A_phpinfo))
		phpinfo ();

	if (isset ($P_nouveau_site))
	{
		$nf = "../$P_nouveau_site/index.php";
		if (!is_file ($nf))
		{
			cree_rep ($nf);
			cree_rep ("../" .$P_nouveau_site ."_/");
			copy ("../bin_/index.php", $nf);
		}
	}

// Recherche des sites disponibles
	print ("<P class=titre>Sites existants :</P>");
	$dir = "..";
	if (is_dir ($dir) &&
		$dh = opendir ($dir)) 
		{
			while (($file = readdir ($dh)) !== false) 
			if (is_dir ("$dir/$file") && 
				!strstr ($file, '_') &&
				$file [0] != '.' &&
				$file != 'bin' /*&&
				stristr ($_SERVER ['REQUEST_URI'], $file)*/)
					print ("<P class=texte><A href=../$file/>$self->srv/$file/</A></P>");
			closedir($dh);
		}

	print ("<P class=titre>Création d'un nouveau site</P>"
		  ."<FORM action=$S_REQUEST_URI method=POST enctype=multipart/form-data>"
		  . edit_champs ("nouveau_site", "15")
		  ."<INPUT type=submit value='Créer' name=action/cree_site>"
		  ."</FORM>");

	sync_bin ();
?>

<?PHP html_fin_layout (); ?>
</BODY>
</HTML>
