<?PHP // Syntaxe : recherche.php?site=site

	$AP_pre = $AP_nom = '';
//	$_POST ['meme serveur'] = true;
//	$niveau_autorise = 0;
	require_once ('../bin_/fonctions.php');

	html_head_body ();

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
?>

<P align=center>
	<FONT size=6 face='Times New Roman'>Recherche de personnes</FONT>
	

	<FORM method=POST action=recherche.php?site=saga>
		<TABLE border=2 cellspacing=2 cellpadding=10>
			<TR>
				<TD>
					<P align=center>Caractères compris dans les prénoms</P>
				</TD>
				<TD align=center rowspan=2 valign=middle>
					<P align=center>ET</P>
				</TD>
				<TD>
					<P align=center>Caractères compris dans le nom</P>
				</TD>
			</TR>
			<TR>
				<TD>
					<P align=center><INPUT type=text name=pre size=40 value=<?PHP print($AP_pre);?>></P>
				</TD>
				<TD>
					<P align=center><INPUT type=text name=nom size=40 value=<?PHP print($AP_nom);?>></P>
				</TD>
			</TR>
		</TABLE>
	<BR>
	<INPUT type=submit value=Rechercher name=Rechercher>
	</FORM>

<?php

	$individu = table ("individu");
	$prenoms = array (); $noms = array ();
	$nb = 0; $r = ''; $t = array ();
	if ($AP_pre.$AP_nom != '')
	{
		ksort ($individu);
		foreach ($individu as $k => $ind)
			if (($AP_pre == '' || stristr (purge_accents (is ($ind,'Prenoms')), purge_accents ($AP_pre))) &&
				($AP_nom == '' || stristr (purge_accents (is ($ind,'Nom'    )), purge_accents ($AP_nom))))
			{
				$t [is ($ind, 'Nom')] [] = $k;
				$nb++;
			}

		$s = $nb > 1 ? 's' : '';
		print ("<TABLE>"
			  ."<TR><TD><FONT size=6 face='Times New Roman'>$nb personne$s trouvée$s</FONT></TD></TR>");
		ksort ($t);
		foreach ($t as $nom => $vn)
		{
			print ("<TR><TD><BR><FONT size=4 face='Times New Roman'>Famille " .$nom ." :</FONT></TD></TR>");
			foreach ($vn as $k)
				print ("<TR><TD><FONT size=4 face='Times New Roman'>"
					  ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" .doc_cle ($k, 0, "../saga/arbre.php?site=saga&cle=$k", "l'arbre généalogique") 
					  ."</FONT></TD></TR>");
		}
		print ("</TABLE>"
			  ."");
	}
	else
		print ("Entrer au moins un critère");

// Liste des noms et prénoms
	foreach ($individu as $k => $ind)
	{
		foreach (explode (' ', is ($ind,'Prenoms')) as $p)
			if (ctype_alpha (substr ($p, 0, 1)) &&
				strlen ($p) > 1)
				$prenoms [ucfirst  (strtolower ($p))] [$k] = true;
		$n = is ($ind,'Nom');
		if (ctype_alpha (substr ($n, 0, 1)) &&
			strlen ($n) > 1)
			$noms [ucfirst (strtolower ($n))] [$k] = true;
	}
	ksort ($prenoms);
	ksort ($noms);
	print ("<BR><HR><TABLE cellpadding=20><TR><TD valign=top><FONT size=5 face='Times New Roman'>Liste des " .count ($prenoms) ." prénoms"
		  ."</FONT><FONT size=3 face='Times New Roman'>");
	foreach ($prenoms as $k => $v)
		print ("<BR><A title='Recherche des $k' href=recherche.php?site=saga&pre=$k>$k</A> (" .count ($v) .")");
	print ("</TD><TD valign=top><FONT size=5 face='Times New Roman'>Liste des " .count ($noms) ." noms"
		  ."</FONT><FONT size=3 face='Times New Roman'>");
	foreach ($noms as $k => $v)
		print ("<BR><A title='Recherche des $k' href=recherche.php?site=saga&nom=$k>$k</A> (" .count ($v) .")");
	print ("</TD></TR></TABLE>");

?>
	
</P>

<?PHP html_fin_layout (); ?>
</BODY>
</HTML>
