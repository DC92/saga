<?PHP // Syntaxe : template.php?site=site&cle=vicrou

	$A_cle='';
	require_once ("../bin_/fonctions.php");

	html_head_body ();
	A_l ();
	$A_cle = equind ($A_cle);

///////////////////////////////////////////////////////////////////////////////////////////////////////////////

	$paragraphe = table ("paragraphe");

function traite_date ($arg)
{
	static $mois = array (
		'JAN' => 'janvier',
		'FEB' => 'février',
		'MAR' => 'mars',
		'APR' => 'avril',
		'MAY' => 'mai',
		'JUN' => 'juin',
		'JUL' => 'juillet',
		'AUG' => 'août',
		'SEP' => 'septembre',
		'OCT' => 'octobre',
		'NOV' => 'novembre',
		'DEC' => 'Décembre',
		);
	$r = '';
	if (!strncmp ($arg, 'ABT', 3))
	{
		$r .= "environ ";
		$arg = substr ($arg, 4);
	}
	if (count (explode (' ', $arg)) > 2)
		$r .= 'le ';
	else
		$r .= 'en ';

	return $r .strtr ($arg, $mois);
}

function print_liste ($ind, $cles, $exclusions, $chsex)
{
	// Expression des clés ordonnées
	if (!is_array ($ind) && !is_object ($ind)) return;
	foreach (explode (' ', $cles) as $k)
		if (isset ($ind [$k]))
			print (strtr ("$k " .$ind [$k] ."<BR>", $chsex));

	// Impression de ce qui reste sauf les exclusions
	foreach ($ind as $k => $v)
		if (!strstr ("$cles $exclusions", $k))
			print (strtr ("$k " .$ind [$k] ."<BR>", $chsex));
}

function conjoint ($ind, $l, $chsex)
{
	global $individu;
	if (isset ($ind ['Conjoint']))
		foreach ($ind ['Conjoint'] as $conjoint)
			if (isset ($conjoint ['Abr']) && isset ($individu [$conjoint ['Abr']]))
	{
		if (!isset ($conjoint ['Marié@']))
			print (strtr ("Marié@ ", $chsex));
		print_liste ($conjoint, "Marié@ Divorcé@", "Abr", $chsex);
		print ("avec");
		fiche ($conjoint ['Abr'], $l *2 /3, 0);
	}
}

function fiche // Affiche un individu et sa parenté
	($i,	// L'abréviation
	 $l,	// La largeur d'affichage (en %)
	 $n,	// Le niveau d'affichage (0 est le niveau haut)
	 $col = false) // Affiche les colatéraux et la descendance
{
	global $individu, $site, $niveau, $self;
	$ind = &$individu [$i];
	$chsex = array ('@' => is ($ind, 'Fem'));
	$prenom_nom =
		 is ($ind, 'Prenom') ." "
		.is ($ind, 'Nom')    ." ";
	$prenoms_nom =
		 is ($ind, 'Prenoms') ." "
		.is ($ind, 'Nom')    ." ";

	print ("<TABLE border=0 width=100% cellspacing=5 cellpadding=0>");

// ASCENDANTS
		if ($n) 
		{
			print ("<TR><TD colspan=2 valign=bottom width=50%>");
				if (isset ($ind ['Pere']))
					fiche ($ind ['Pere'], $l *2 /3, $n - 1);
			print ("</TD><TD colspan=2 valign=bottom width=50%>");
				if (isset ($ind ['Mere']))
					fiche ($ind ['Mere'], $l *2 /3, $n - 1);
			print ("</TD></TR>");

			print ("<TR><TD width=25%>");
			print ("</TD><TD width=25%>");
				if (isset ($ind ['Pere']))
					print ("<HR size=3 color=#c00000>");
			print ("</TD><TD width=25%>");
				if (isset ($ind ['Mere']))
					print ("<HR size=3 color=#c00000>");
			print ("</TD><TD width=25%>");
			print ("</TD></TR>");
		}
		print ("<TR><TD colspan=4>");
			global $boutons_cadre_ok;
			if ($n <= 2 && !isset ($boutons_cadre_ok))
			{
				print ("<A name=cadre></A>"); // Marqueur pour se positionner à l'entrée de la page
				boutons_cadre ();
				$boutons_cadre_ok = true;
			}
// PANIGERIQUE
			if ($col)
			{
				print ("<TABLE border=0 width=100% cellspacing=0 cellpadding=0>");
				print ("<TR><TD width=33% align=right>");
				print_liste ($ind, "Dit@ Profession Né@ Baptisé@ Réside Décédé@", "Nom Prenom Prenoms joursJC Conjoint Pere Mere Enfant Fem Photo", $chsex);
				print ("</TD><TD width=34%>");
			}
// INDIVIDU DE LA FICHE
			if (!isset ($ind))
			{
				print ("<P align=center style='margin-top:0;margin-bottom:0;'>");
					print ("<FONT size=8>$i inconnu</FONT>");
				print ("</P>");
			}
			else
			{
				if ($col)
//				{
//					$ref = $self;
//					$ref->nom = ;
					$a = "<A title=\"Voir l'album photo de $prenoms_nom\" href=" 
						 .$self->appel ("&cle=$i", '../bin/page') ."#cadre>";
//				}
				else
					$a = "<A title=\"Voir l'arbre généalogique de $prenoms_nom\" href=" 
						 .$self->appel ("&cle=$i") ."#cadre>";
//				'</A>' = '</A>';
				
				$im = "../saga_trombi/$i.jpg";
				if (!is_file ($im))
					$im = "../saga_trombi/$i.jpg";

				print ("<P align=center style='margin-top:0;margin-bottom:0;'>");
					if (is_file ($im)) // Impression de l'image avec son cadre doré
						print ("<TABLE cellSpacing=0 cellPadding=0 border=3 bordercolor=#CC9900 bordercolorlight=#CC9900 bordercolordark=#663300>"
								  ."<TR><TD>"
								  .$a .image ($im, round ($l) .'%') .'</A>'
								  ."</TD></TR>"
							  ."</TABLE>");
				print ("</P><P align=center style='margin-top:0;margin-bottom:0;'>");
					if ($col)
						print ("<FONT size=5>" .doc_cle ($i) ."</FONT>");
					else
						print (doc_cle ($i, is_file ($im) ? -1 : 0));
//				epouse ($ind, is_file ($im));
//				ref_page ($i, $prenoms_nom);
//				if ($niveau >= 9)
//					print ("<FONT color=#ffffff>$i</FONT>");
				print ("</P>");
			}
// L'EPOUX
			if ($col)
			{
				print ("</TD><TD width=33%>");
				conjoint ($ind, $l, $chsex);
				print ("</TD></TR></TABLE>");
			}
			print ("</TD></TR>");

			if ($col && isset ($ind ['Enfant']))
			{
// LES ENFANTS
				print ("<TR><TD colspan=4>");
					print ("<TABLE border=0 width=100% cellspacing=0 cellpadding=0>");
						print ("<TR>");
							if (count ($ind ['Enfant']) == 1)
								print ("<TD colspan=2 align=center><TABLE width=20%><TR><TD><HR size=3 color=#c00000></TD></TR></TABLE></TD>");
							else
								foreach ($ind ['Enfant'] as $k => $e)
								{
									print ("<TD>");
									if ($k) print ("<HR size=3 color=#c00000>");
									print ("</TD><TD>");
									if ($k < count ($ind ['Enfant']) - 1) print ("<HR size=3 color=#c00000>");
									print ("</TD>");
								}
						print ("</TR><TR>");
							foreach ($ind ['Enfant'] as $e)
							{
								print ("<TD colspan=2 align=center valign=top>");
									fiche ($e, 25, 0);
								print ("</TD>");
							}
// LES PETITS ENFANTS
						print ("</TR><TR>");
							foreach ($ind ['Enfant'] as $e)
							{
								print ("<TD colspan=2 align=center valign=top width=" .round (100 / count ($ind ['Enfant'])) ."%>");
									if (isset ($individu [$e] ['Enfant']))
										foreach ($individu [$e] ['Enfant'] as $pe)
										{
											print ("<HR size=3 width=20 color=#c00000>");
//											if (count ($individu [$e] ['Enfant']) == 1)
												fiche ($pe, 10, 0);
/*											else
											{
												print ("<P align=center style='margin-top:0;margin-bottom:0;'><FONT size=2>");
										print (doc_cle ($pe, -1));
/ *													$prenom_nom =
														 is ($individu [$pe], 'Prenom') ." "
														.is ($individu [$pe], 'Nom')    ." ";
													print ('<A title="Voir l'."'".'arbre généalogique de $prenoms_nom"'." href=../$site/arbre.php?site=$site&cle=$pe>");
													print ($prenom_nom ."</A>");* /
//													epouse ($individu [$pe]);
//													ref_page ($pe, $prenom_nom);
//													if ($niveau >= 9)
//														print ("<FONT color=#ffffff>$pe</FONT>");
												print ("</P>");
											}
*/
										}
								print ("</TD>");
							}
					print ("</TR></TABLE>");
				print ("</TD></TR>");
			}
	print ("</TABLE>");
}

	fiche (equind ($A_cle), 40, 3, true);

//<SCRIPT>
	// positionnement au dessus des parents
//	window.location.href="#cadre"; 
//	window.location.replace ("#cadre"); 
//</SCRIPT>
?>

<BR clear=both><FONT size=1>
Selon la loi Informatique et Libertés, 
toute personne figurant sans son consentement sur une photographie en ligne 
peut exiger un retrait immédiat, pour elle et ses enfants mineurs. 
Contactez moi à <A href="mailto:Webmestre@Cavailhez.Fr">Webmestre@Cavailhez.Fr</A>
</FONT>

<?PHP html_fin_layout (); ?>
</BODY>
</HTML>
