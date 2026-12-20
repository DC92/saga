<?PHP  // Syntaxe : <A href=../bin/download.php?from=NOM_FICHIER_ORIGINE/&to=NOM_FICHIER_DESTINATION>
	header ("Content-type: application/force-download");
	header ("Content-Disposition: attachment; filename=" .$HTTP_GET_VARS['to']);
	readfile ($HTTP_GET_VARS ['from']);
?>
