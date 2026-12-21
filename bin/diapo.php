<?PHP 	// Syntaxe : diapo.php?site=site&cle=cle&$id=id
	// Affichage des diapositive ayant le mot clé CLE à partir de l'identificateur $id
	// _CLE ou CLE_ indiquent si le mot clé doit corespondre au début ou à la fin dans la liste

	require_once ("../bin_/fonctions.php");
	$alafin = array ();
	html_head_body ();
	A_l ();
	boutons_cadre ();
///////////////////////////////////////////////////////////////////////////////////////////////////////////////

	$paragraphe = table ("paragraphe");

	function cmpcle ($p) 
	{
		global $A_cle;
		return 
			stristr ("_" .is ($p, 'Cle') ."_", $A_cle) && 
			isset ($p ['Image']);
	}
	$paragraphe = array_filter ($paragraphe, "cmpcle");

	$clefs = array_keys ($paragraphe);

	if (!count ($clefs))
		exit_html ("Aucune photo pour cette cle");
	if (!isset ($A_id) || !in_array ($A_id, $clefs)) $A_id = $clefs [0];
	$cle_id = array_search ($A_id, $clefs);

///////////////////////////////////////////////////////////////////////////////////////////////////////////////

// Constantes d'affichage
$l_vignette = 80;
$l_fleche = 10;
$l_marge = 15;
$l_border = 4;
$l_texte = .9;
$l_titre = 20;

	$zimx = ((int) $A_l ['x'] - $l_vignette - 2 * $l_marge) * $l_texte;
	$zimy = ((int) $A_l ['y'] - $l_titre    - 2 * $l_marge) * $l_texte;

	print ("<TABLE style=float:left cellSpacing=0 cellPadding=0><TR>"
			  ."<TD align=center valign=top width=" .($l_vignette + $l_fleche) .">");

	for ($i = 1; $i < $cle_id; $i++) // i = numéro de photo (commence à 1)
	{
		if ($i == 1 ||
			!($i % 10) ||
			$i > $cle_id - 6)
			print ("<A href=../bin/diapo.php?site=$site&id=" .$clefs [$i - 1] ."&cle=$A_cle title='Voir la photo $i'>$i</A> ");
		if ($i == $cle_id - 7)
			print ("... ");
	}

	if ($cle_id > 0)
		vignette ($cle_id - 1);

	print ("<HR size=$l_border color=#c0c0c0>");

	if ($cle_id < count ($clefs) - 1)
		vignette ($cle_id + 1);

	for ($i = $cle_id + 3; $i < count ($clefs) + 1; $i++)
	{
		if ($i < $cle_id + 8 ||
			$i == count ($clefs) ||
			!($i % 10))
			print ("<A href=../bin/diapo.php?site=$site&id=" .$clefs [$i - 1] ."&cle=$A_cle title='Voir la photo $i'>$i</A> ");
		if ($i == $cle_id + 8)
			print ("... ");
	}

//	print ("<HR size=$l_border color=#c0c0c0>"
//		  ."<A href=../bin/page.php?site=$site&id=$A_id&cle=$A_cle title='Passer en mode page'><IMG border=0 src=../bin/livre.gif></A></TD>");

function vignette ($cle) // Cle = Index (commence à 0)
{
	global $clefs,  $cle_id, $paragraphe, $site, $l_vignette, $alafin, $zimx, $zimy, $alafin, $A_cle;
	$id = $clefs [$cle];
	$img = new Image ($paragraphe [$id] ['Image']);
	$img->iframe = true;
	$img->lien  = "href=../bin/diapo.php?site=$site&id=$id&cle=$A_cle title='Voir la photo " .($cle < $cle_id ? "précédente" : "suivante") ."' target=_parent";
	format ($vx, $vy, $img->optim ($l_vignette,   false)); // Taille de la vignette réelle
	format ($fx, $fy, $img->optim ("$zimx:$zimy", false)); // Taille du fichier réel

	print("<TABLE cellSpacing=0 cellPadding=0><TR>");
	if ($cle < $cle_id)
		print ("<TD><IMG height=$vy width=10 src=../bin/flecheg.gif></TD>");
	print ("<TD valign=top><DIV id=img$cle></DIV></TD>");
	if ($cle > $cle_id)
		print ("<TD><IMG height=$vy width=10 src=../bin/fleched.gif></TD>");
	print ("</TR></TABLE>");

	$alafin ["img$cle"] =
			  "<IFRAME "
				."src=../bin/charge_image.php"
					."?img=" .$img->rne ()
					."&ff=$fx:$fy"
					."&fz=$vx:$vy"
					."&site=$site"
					."&lien=" .urlencode ($img->lien)
					." width=$vx height=$vy"
//					." width=500 height=200"
				." scrolling=no frameborder=0>"
			."</IFRAME>";
}

	$image = new Image ($paragraphe [$A_id] ['Image']);
	$image->lien = "href=../bin/download.php?from=" .$image->rne() ."/&to=$A_id.jpg" .' title="Télécharger l\'image en dimension d\'origine"';
	format ($ix, $iy, $image->optim ("$zimx:$zimy"));

	$ix = (int) $ix; $iy = (int) $iy;
	print ("<TD cellSpacing=0 cellPadding=0 valign=top width=" .((int) $A_l ['x'] / 2 + $ix / 2 - $l_vignette + $l_marge) ." align=right>"
			  ."<TABLE cellSpacing=$l_marge cellPadding=0><TR><TD>"
				  ."<TABLE cellSpacing=0 cellPadding=0 border=$l_border bordercolor=#CC9900 bordercolorlight=#CC9900 bordercolordark=#663300><TR><TD>"
					  .$image->affiche ("$zimx:$zimy")
				  ."</TD></TR></TABLE>"
			  ."</TD></TR></TABLE>"
		  ."</TD></TR></TABLE>"
		  ."<P_txt>");

	$cles = explode ('_', is ($paragraphe [$A_id], 'Cle'));
	foreach ($cles as $k)
		print (doc_cle ($k, $cles [0]).'<BR>');

	print (str_replace ("<BR>", "</P><P class=diapo_txt>", 
				//is ($paragraphe [$A_id], 'Caracteristique') .
				is ($paragraphe [$A_id], 'Texte'))
		  ."</P>"
		  );

	if ($niveau >= 8 ||
		!strcasecmp ($user, is ($paragraphe [$A_id], "Createur")))
		print ('<A class=page title="Modifier le texte, l\'image ou la présentation"'
			  ."href=../bin/edit_paragraphe.php?site=$site&id=$A_id&retour=" .urlencode ($S_REQUEST_URI) .">"
			  ."<IMG border=0 src=../bin/modifier.gif></A>");

	if ($niveau >= 9)
		print ('<FONT color=#FFFFFF>' .is ($paragraphe [$A_id], 'Image') .'</FONT><BR>');

/* BUG : ne permet pas de visualiser les remarques
	print ('<A class=page title="Faire une remarque sur ce texte"'
		  ."href=../bin/cree_remarque.php?site=$site&id=$A_id"."1&cle=$A_cle&retour=" .urlencode ($S_REQUEST_URI) .">"
		  ."<IMG border=0 src=../bin/repondre.gif></A>"
		  ."</P>");
*/
?>

<SCRIPT>
	window.onload = alafin;
	function alafin ()
	{
		<?PHP
			foreach ($alafin as $b => $t)
				print ("document.getElementById ('$b').innerHTML = '$t';\n");
		?>
	}
</SCRIPT>

<BR clear=both><FONT size=1>
Selon la loi Informatique et Libertés, 
toute personne figurant sans son consentement sur une photographie en ligne 
peut exiger un retrait immédiat, pour elle et ses enfants mineurs. 
Contactez moi à <A class=arbre href="mailto:Webmestre@Cavailhez.Fr">Webmestre@Cavailhez.Fr</A>
</FONT>

<?PHP html_fin_layout (); ?>
</BODY>
</HTML>
