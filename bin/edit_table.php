<?PHP // Syntaxe : edit.php?site=la-foret&index=toto/titi pour édition de $data ['toto'] ['titi']
	// Les données du site sont dans la table $data du fichier ../$site_/data.php
	// Les formats d'édition sont dans $data ['format'] ['indice_tableau']
	// définissent comment éditer $data ...  ['indice_tableau'] ['i'] = "bla bla";

//	$_POST ['meme serveur'] = true;
	$niveau_autorise = 9;
	require_once ("../bin_/fonctions.php");
	html_head_body ();

//dump($_POST);
//dump($P_new_data);

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
	if (isset ($P_nouvelle_table) &&
		isset ($site))
	{
		$file = fopen  ("../$site_/data.php", 'a');
		fwrite ($file, "<?PHP  // " .date ("jMy G:i:s ") .gethostbyaddr ($_SERVER ['REMOTE_ADDR']) ." \r\n"
					  ."\$data ['$P_nouvelle_table'] = array ();\r\n?>\r\n");
		fclose ($file);
		$data [$P_nouvelle_table] = array ();
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
	print ("<P align=center class=titre>Edition de la <A target=_top href=edit_table.php title='Edition de toutes les tables'>table</A>");
	if (isset ($site))
		print (" <A target=_top href=../$site/ title='Lancer le site''>$site</A> :"
			  ." <A target=_top href=$S_SCRIPT_NAME?site=$site title='Edition des tables de $site'>data</A>");
	if (isset ($AP_index))
		print (str_replace ("/", "] [", " ['$AP_index']"));
	print ("</P>");

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
	// Pas de table demandée. Edition de la liste des tables
	if (!isset ($AP_index))
	{
		$edit = $data;
		if (isset ($AP_index))
			foreach (explode ('/', $AP_index) as $subind)
				if (isset ($edit [$subind]))
					$edit = $edit [$der_ind = $subind];
				else
					$edit = array ("vide");
		ksort ($edit, SORT_STRING);

		$nom_tables = array ();
		foreach ($edit as $nom_table => $def_table)
//			if (substr ($nom_table, 0, strlen ("definition")) != "definition")
				$nom_tables [str_replace ("definition-", "", $nom_table)] = str_replace ("definition-", "", $nom_table);
		sort ($nom_tables);

		print ("<P align=center><TABLE cellpadding=2 cellspacing=0 border=1>");
		ksort ($edit);
		foreach ($nom_tables as $ind)
		{
			print ("<TR>");
			$indexp = explode ("-", $ind ."www-www");
			foreach (array ($ind, "definition-" .$ind, "definition-" .$indexp [0], "definition-" .$indexp [0] ."-" .$indexp [1]) as $indexp)
				if (!isset ($edit [$indexp]))
					print ("<TD>&nbsp;</TD>");
				else
				{
					$val = $edit [$indexp];
					print ("<TD><P class=texte>");
						if (isset ($AP_index) && $AP_index != "")
							$new_index = $AP_index ."/" .$indexp;
						else
							$new_index = $indexp;

						if (!is_array ($val))
							dump ($val, $indexp);
						else
							print ("<A target=_top href=$S_SCRIPT_NAME?site=$site&index=$new_index>$indexp</A>");
					print ("</P></TD>");
				}
			print ("</TR>");
		}
		print ("</TABLE>");

		print ("<P align=center class=titre>Création d'une nouvelle table</P>"
			  ."<P align=center><FORM action=$S_REQUEST_URI method=POST enctype=multipart/form-data>"
			  ."<INPUT type=hidden name=site value=$site>"
			  . edit_champs ("nouvelle_table", "15")
			  ."<INPUT type=submit value='Créer' name=action/cree_table>"
			  ."</FORM></P>");
	}
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
	else // Edition de la Table trouvée
	{
		$edit = table ($AP_index);

		print ("<FORM method=POST enctype=multipart/form-data action=$S_REQUEST_URI>"
			  ."<INPUT type=hidden name=site value=$site>"
			  ."<P align=center><INPUT type=submit name=action/modif_data value=Enregistrer>"
			  ."<INPUT type=submit name=bouton value=Annuler></P>"								// VOIR SENS DE REVENIR /////////////////////////////
			  ."<P align=center><TABLE cellpadding=2 cellspacing=0 border=1>");

		$definition_table = table ("definition-$AP_index", "Nom");

		print ("<TR></TD><TD><B>Index</B></TD><TD><B>Del</B>");
			foreach ($definition_table as $nom_membre => $definition)
				print ("<TD><B>$nom_membre</B></TD>");
		print ("</TR>");

		$edit [date ("YmdHis")] = array ('NEW' => ''); // Ajout de la ligne vide
//dump($edit,"edit");
		foreach ($edit as $ind => $val)
		{
			$ind_ = str_replace (" ", "_", $ind);
//dump($ind,"ind");
			print ("<TR><TD valign=top>"
				   .edit_champs ("new_data/$AP_index/$ind_/Index", "15", $ind)
				   ."</TD>");
			if (!isset ($val ['NEW']))
				print ("<TD><P align=center><INPUT type=checkbox name=delete_data/$AP_index/$ind></P></TD>");
			else
				print ("<TD>New</TD>");
			foreach ($definition_table as $nom_membre => $definition_membre)
			{
//dump($nom_membre,"nom_membre");
				print ("<TD valign=top>"
					   .edit_champs ("new_data/$AP_index/$ind_/$nom_membre", is ($definition_membre, 'Format'), is ($val, $nom_membre))
					   ."</TD>");
			}
			print ("</TR>");
		}
		print ("</TR>");
		print ("<TR><TD valign=top colspan=2>Change l'index<BR>/ Supprime</TD>");
			foreach ($definition_table as $nom_membre => $definition_membre)
				if (isset ($definition_membre ['Commentaire']))
					print ("<TD valign=top>" .$definition_membre ['Commentaire'] ."</TD>");
				else
					print ("<TD><B>&nbsp;</B></TD>");
		print ("</TR>");
		print ("</TABLE></FORM>");
	}

//	make_server ();
?>	
</BODY>
</HTML>
