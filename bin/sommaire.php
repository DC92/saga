<?PHP // Syntaxe : sommaire.php?site=site&ouvre=222+41

//	$_POST ['meme serveur'] = true;
if (!isset ($GLOBALS ['layout_partiel']) || !$GLOBALS ['layout_partiel'])
{
	$A_ouvre = "";
	require_once ("../bin_/fonctions.php");
	html_head_body ();
}
global $A_ouvre, $site, $niveau, $cible;
$rsommaire = $sommaire = table ("sommaire");
// Masquer les sous-menus "Liens" (cle y) et "Nos residences" (cle 2)
$masquer = array ('y', '2');
foreach (array_keys ($sommaire) as $k)
{
	$ks = (string) $k;
	if (in_array ($ks [0], $masquer, true))
	{
		unset ($sommaire [$k]);
		unset ($rsommaire [$k]);
	}
}
ksort  ($sommaire,  SORT_STRING);
krsort ($rsommaire, SORT_STRING);
if (!isset ($A_ouvre) || $A_ouvre === "")
	$A_ouvre = isset ($sommaire ['1']) ? '1' : '';
?>

<TABLE class=sommaire_tableau>

<?PHP 
	if (isset ($sommaire ['Titre'] ['Commentaire']))
		print ("<TR><TD class=sommaire_titre>" .$sommaire ['Titre'] ['Commentaire'] ."</TR></TD>");
	foreach ($sommaire as $ordre => $item)
	{
		if (strlen ($ordre) == 1)
			print ("<TR><TD class=sommaire_ligne><DIV id=som$ordre></DIV></TR></TD>");
		$choix [substr ($ordre, 0, -1)] [] = $ordre;
	}
?>
<SCRIPT>
<?PHP
	$cible = array (
		'Cadre' => '_self',
		'Fenetre' => '_self',
		'Nouvelle' => '_blank',
		);

	foreach ($rsommaire as $ordre => $item)
		if (isset ($choix [$ordre]))
		{
			entete ($ordre, "f", $item, "ferme", "Développer");
			print ("</TABLE>\";");
			entete ($ordre, "o", $item, "ouvert", "Fermer");
			foreach ($choix [$ordre] as $o)
				print ("<TR><TD background=" .fichier ("sommaire_barre.gif") ."></TD><TD><DIV id=som$o>\"+f$o+\"</DIV></TD></TR>");
			print ("</TABLE>\";");
		}
		else
		{
			entete ($ordre, "f", $item, "point", "");
			print ("</TABLE>\";");
		}

	foreach ($sommaire as $ordre => $item)
		if (strlen ($ordre) == 1)
		{
			if (strstr ($A_ouvre, "$ordre"))
				print ("document.getElementById('som$ordre').innerHTML=o$ordre;");
			else
				print ("document.getElementById('som$ordre').innerHTML=f$ordre;");
		}

	if (isset ($A_ouvre))
		foreach (explode (" ", $A_ouvre) as $menu)
			for ($i = 0; $i < strlen ($menu); $i++)
				print ("document.getElementById('som" .substr($menu,0,$i+1) ."').innerHTML=o" .substr($menu,0,$i+1) .";");

function entete (
	$ordre, // 111
	$of, // o | f
	$item,
	$gif, // ouvre | ferme | point
	$bulle)
{
	global $site, $cible;
	$fo = $of == "o" ? "f" : "o";
	$titre = isset ($item ['Titre']) ? $item ['Titre'] : "DEFAUT";
	$cmmnt = isset ($item ['Commentaire']) ? " title='" .$item ['Commentaire'] ."'" : "";
	if (isset ($item ['Lien']))
	{
		$lien = str_replace ('#cadre', '', $item ['Lien']);
		$titre = "<A class=sommaire target=" .is ($cible, is ($item, 'Fenetre'), '_self') ." href=" .$lien ."$cmmnt>$titre</A>";
	}

	print ("\nvar $of$ordre = "
		  ."\"<TABLE cellspacing=0 class=sommaire>"
		  ."<TR><TD class=sommaire class=sommaire_poignee");
	if ($bulle != "")
		print (" onClick=document.getElementById('som$ordre').innerHTML=$fo$ordre style=cursor:pointer title=$bulle");
	print (">"
		  ."	<IMG src=" .fichier ("sommaire_$gif.gif") ."></TD>"
		  ."	<TD class=sommaire><P class=sommaire>$titre</P></TD></TR>");
}
?>
</SCRIPT>
<?PHP 
	if (isset ($sommaire ['Copyright'] ['Commentaire']))
		print ("<TR><TD class=sommaire_copyright>" .$sommaire ['Copyright'] ['Commentaire'] ."</TR></TD>");

	print ("</TABLE>");

	if (isset ($niveau) && $niveau >= 9)
		print ("<A title='Modifier le sommaire'"
			  ." href=../bin/edit_table.php?site=$site&index=sommaire&retour=../$site/>"
			  ."<IMG border=0 src=../bin/modifier.gif></A>");
?>
<p style=margin-top:0><font color="#FFFF00" size="1">© Copyright 2007<br>Dominique Cavailhez</font></p>

<?PHP
if (!isset ($GLOBALS ['layout_partiel']) || !$GLOBALS ['layout_partiel'])
{
?>
</BODY>
</HTML>
<?PHP
}
