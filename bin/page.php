<?PHP 	// Syntaxe : page.php?site=site&page=1&cle=toto&ligne=5
	// ... 

	$A_cle = '_';
	$A_page = 1;
	$A_ligne = 5;
	require_once ("../bin_/fonctions.php");
	html_head_body ();
	A_l ();
	boutons_cadre ();

///////////////////////////////////////////////////////////////////////////////////////////////////////////////

	$paragraphe = table ("paragraphe");

	function cmpcle ($p) 
	{
		global $A_cle;
		return stristr ("_" .is ($p, 'Cle') ."_", $A_cle ."_");
	}
	$paragraphe = array_filter ($paragraphe, "cmpcle");

	$clefs = array_keys ($paragraphe);
	if (count ($clefs))
		$paragraphe [$clefs [0]] ['Pospar'] = 'DEBUT TABLE';

///////////////////////////////////////////////////////////////////////////////////////////////////////////////

	$deb_table = "<TABLE border=0 cellspacing=0 cellpadding=0 width=100%><TR><TD>";
	$fin_table = "</TD></TR></TABLE>";
	$pospars = array (
		'DEBUT TABLE'		 => $deb_table, 
		'Suite texte'		 => "", 
		'Aligné à droite'	 => "</TD><TD>", 
		'Aligné en dessous'	 => "</TD></TR><TR><TD>", 
		'Nouveau paragraphe' => $fin_table .$deb_table,
//		'Page suivante'		 => "???????",
		);
	$posvers = array (
		'Haut'		=> "<TD valign=top>", 
		'Milieu'	=> "<TD valign=middle>", 
		'Bas'		=> "<TD valign=bottom>",
		);
	$posimgs_img = array (
		'Gauche' => "style=FLOAT:left", 
		'Droite' => "style=FLOAT:right", 
		);
	$posimgs_p = array (
		'Haut' => "<BR>",
		'Droite' => "<P align=right>",
		);

///////////////////////////////////////////////////////////////////////////////////////////////////////////////

// GENERATION DES POSITIONS PAR DEFAUT : ALTERNE
	$parposimgpre = 'Gauche';
	foreach ($paragraphe as $id => $par)
	{
		if (!(is ($par, 'Posver') .is ($par, 'Pospar') .is ($par, 'Posimg')))
		{
			if ($parposimgpre == 'Droite')
			{
				$paragraphe [$id] ['Posver'] = 'Haut';
				$paragraphe [$id] ['Pospar'] = 'Nouveau paragraphe';
				$paragraphe [$id] ['Posimg'] = 'Gauche';
//				$paragraphe [$id] ['Taille'] = '40%';
//				print("xxd");
			}
			else
			{
				$paragraphe [$id] ['Posver'] = 'Haut';
				$paragraphe [$id] ['Pospar'] = 'Aligné à droite';
				$paragraphe [$id] ['Posimg'] = 'Droite';
//				print("xxg");
			}
			$parposimgpre = is ($paragraphe [$id], 'Posimg', $parposimgpre);
		}
//		dump($parposimgpre);
	}

// FILTRAGE DES PARAGRAPHES DE LA PAGE SEULEMENT
	$no_ligne = 0;
	$no_page  = 1;
	foreach ($paragraphe as $id => $par)
	{
		if (is ($par, 'Pospar') == 'Aligné en dessous' ||
			is ($par, 'Pospar') == 'Nouveau paragraphe' ||
			is ($par, 'Pospar') == '')
			$no_ligne++;

		if (is ($par, 'Pospar') == 'Page suivante' ||
			$no_ligne >= $A_ligne)
		{
			$no_ligne = 0;
			$no_page++;
		}
		$paragraphe [$id] ['NoPage'] = $no_page;
	}
	if ($A_page > $no_page) $A_page = $no_page;

	function cmppage ($p) {global $A_page; return is ($p, 'NoPage') == $A_page;}
	$paragraphe = array_filter ($paragraphe, "cmppage");

	defilement ();

function defilement ()
{
	global $no_page, $A_page, $self;
	if ($no_page > 1)
	{
		print ("<P style=margin-left:0;margin-top:0;margin-bottom:0>Page ");
		if ($A_page > 1)
			print ("<A class=page href=" .$self->appel ("page=" .($A_page - 1)) ." title='Aller à la page " .($A_page - 1) ."'><IMG border=0 src=" .fichier ("precedent.gif") ."></A> ");
		for ($p = 1; $p <= $no_page; $p++)
		{
			if ($p == $A_page)
				print ("<B><FONT color=#E00000>$p</FONT></B> ");
			else
			if ($p == 1 ||
				!($p % 10) ||
				($p > $A_page - 6 && $p < $A_page + 6) ||
				$p == $no_page)
				print ("<A class=page href=" .$self->appel ("page=$p") ." title='Aller à la page $p'>$p</A> ");
			if ($p == $A_page - 7 ||
				$p == $A_page + 6)
				print ("... ");
		}
		if ($A_page < $no_page)
			print ("<A class=page href=" .$self->appel ("page=" .($A_page + 1)) ." title='Aller à la page " .($A_page + 1) ."'><IMG border=0 src=" .fichier ("suite.gif") ."></A> ");
		print ("</P>");
	}
}

	foreach ($paragraphe as $id => $par)
	{
		print (str_replace (
					"<TD>", 
					is ($posvers, is ($par, 'Posver', 'Haut')), 
					is ($pospars, is ($par, 'Pospar', 'Nouveau paragraphe')))
			  ."<P style='margin-top:0;margin-bottom:0' class=paragraphe_" .is ($par, 'Classe') .">"
			);
//print ($par ['NoPage'] ." / " .is ($par, 'Pospar', "RIEN")  ."<BR>");

		if (is ($par, 'Posimg') == 'Bas')
			print (is ($par, 'Caracteristique') ."<BR>");

		if (is ($par, 'Posimg') == 'Bas')
			print (is ($par, 'Texte') ."<BR>");

		print (a_full_cadre (
			"../bin/diapo.php?site=$site&id=$id&cle=$A_cle class=page",
			image (
				is ($par, 'Image'), 
				is ($par, 'Taille', 300), 
				is ($posimgs_img, is ($par, 'Posimg')) ." hspace=7 vspace=7")
			.is ($posimgs_p, is ($par, 'Posimg')),
			"Afficher en haute définition",
			true));


/*		print ("<A href= title=''>"
			."</A>");

		print ("<A href= title=''>"

			."</A>");

		print ("<A class=page href=../bin/diapo.php?site=$site&id=$id&cle=$A_cle title='Afficher en haute définition'>"
			.image (
				is ($par, 'Image'), 
				"" .is ($par, 'Taille', 300), 
				is ($posimgs_img, is ($par, 'Posimg')) ." hspace=7 vspace=7")
			.is ($posimgs_p, is ($par, 'Posimg'))
			."</A>");

		print (str_replace ("<", "<BR>--",
		"<A class=page href=../bin/diapo.php?site=$site&id=$id&cle=$A_cle title='Afficher en haute définition'>"
			.image (
				is ($par, 'Image'), 
				"" .is ($par, 'Taille', 300), 
				is ($posimgs_img, is ($par, 'Posimg')) ." hspace=7 vspace=7")
			.is ($posimgs_p, is ($par, 'Posimg'))
			."</A>"));
			*/

		if ($niveau >= 9)
			print ('<FONT color=#FFFFFF>' .is ($par, 'Image') .'</FONT><BR>');

		$cles = explode ('_', is ($par, 'Cle'));
		foreach ($cles as $k)
			print (doc_cle ($k, $cles [0]).'<BR>');

		if (is ($par, 'Posimg') != 'Bas')
			print (is ($par, 'Texte') .'<BR>');

		if ($niveau >= 8 ||
			!strcasecmp ($user, is ($paragraphe [$id], "Createur")))
			print ('<A class=page title="Modifier le texte, l\'image ou la présentation"'
				  ."href=../bin/edit_paragraphe.php?site=$site&id=$id&retour=" .urlencode ($S_REQUEST_URI) .">"
				  ."<IMG border=0 src=../bin/modifier.gif></A>");

		$idm= $id - 1; // Seulement pour la dernière remarque du paragraphe
		$idp = $id + 1;
		if (!isset ($paragraphe ["$idm"]) ||
			!isset ($paragraphe ["$idp"]))
			print ('<A class=page title="Faire une remarque sur ce texte"'
				  ."href=../bin/cree_remarque.php?site=$site&id=$id&cle=$A_cle&retour=" .urlencode ($S_REQUEST_URI) .">"
				  ."<IMG border=0 src=../bin/repondre.gif></A>"
				  ."</P>");
	}

	print ($fin_table);
	defilement ();
	print ("<HR><A class=page href=../bin/edit_paragraphe.php?site=$site&cle=$A_cle&texte=%3cHR%3eNote%20de%20" .ucfirst ($user) ."%20le%20" .date ("d/m/Y%20à%20G:i:s") ."%0a&retour=" .urlencode ($S_REQUEST_URI) .">Nouveau paragraphe</A><BR>");
	if ($niveau >= 8)
		print ("<A class=page href=../bin/edit_page.php?site=$site&retour=" .urlencode ($S_REQUEST_URI) .">Edit page</A><BR>");
?>

<BR clear=both><FONT size=1>
Selon la loi Informatique et Libertés, 
toute personne figurant sans son consentement sur une photographie en ligne 
peut exiger un retrait immédiat, pour elle et ses enfants mineurs. 
Contactez moi à <A class=arbre href="mailto:Webmestre@Cavailhez.Fr">Webmestre@Cavailhez.Fr</A>
</FONT>

<?PHP html_fin_layout (); ?>
</BODY>
</HTML>
