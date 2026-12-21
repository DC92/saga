<?PHP	// Syntaxe : banniere.php?site=site

if (!isset ($GLOBALS ['layout_partiel']) || !$GLOBALS ['layout_partiel'])
{
	require_once ("../bin_/fonctions.php");
	html_head_body ();
}
boutons_banniere ();
if (!isset ($GLOBALS ['layout_partiel']) || !$GLOBALS ['layout_partiel'])
{
?>
</BODY>
</HTML>
<?PHP
}
