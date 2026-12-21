<?PHP // Syntaxe : banniere.php?site=site

if (!isset ($GLOBALS ['layout_partiel']) || !$GLOBALS ['layout_partiel'])
{
	$_POST ['meme serveur'] = true;
	require_once ("../bin_/fonctions.php");
	html_head_body ();
}
global $individu, $nb_photo;

boutons_banniere ();

///////////////////////////////////////////////////////////////////////////////////////////////////////////////

	$famille = array ();
	foreach ($individu as $i)
		if (isset ($i ['Nom']))
		{
			if (isset ($famille [$i ['Nom']]))
				$famille [$i ['Nom']] ['Nb']++;
			else
				$famille [$i ['Nom']] ['Nb'] = 1;
			$famille [$i ['Nom']] ['Nom'] = $i ['Nom'];
		}
	$familles = "";
	rsort($famille);
	foreach ($famille as $f)
		if ($f ['Nb'] >= 4)
			$familles .= ucfirst (strtolower ($f ['Nom'])). ", ";

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
?>

<FONT color=#ffff00 size=5>
	<P style='margin-top:0;margin-bottom:0;' align=center>
		<?PHP print (count ($individu));?> personnes,
		<?PHP print (count ($famille ) - 2);?> noms de famille,
		<?PHP print ($nb_photo);?> photos
	</P>
</FONT>
<FONT color=#ff8000 size=4>
		<MARQUEE style=float:right; scrollAmount=8 scrollDelay=0 align="middle">
			Arbre généalogique, album photographique, histoire et anecdoctes sur les familles 
			<?PHP print($familles);?>
		</MARQUEE>
</FONT>

<?PHP
if (!isset ($GLOBALS ['layout_partiel']) || !$GLOBALS ['layout_partiel'])
{
?>
</BODY>
</HTML>
<?PHP
}
