<?PHP header ("Content-Type: text/html; charset=windows-1252"); ?><html>

<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<META name=robots content='noindex, nofollow'>
<title>DROP BOX</title>
</head>

<body bgcolor=#d0c0b0>
Contenu du répertoire du serveur :<BR>
<?php
	$url = 'http://' .$_SERVER ['HTTP_HOST'] .$_SERVER ['REQUEST_URI'];
	$url_rep = substr ($url, 0, strrpos ($url, '/') + 1);

	// UPLOAD
	if (isset ($_FILES) && isset ($_FILES ['upload']) && $_FILES ['upload'] ['name'] != "")
	{
		$u = $_FILES ['upload'];
		if ($u ['error'] != 0)
		{
			$codes = array (
				'1' => "Le fichier dépasse la limite autorisée par le serveur",
				'2' => "Le fichier dépasse la limite autorisée dans le formulaire",
				'3' => "L'envoi du fichier a été interrompu pendant le transfert",
				'4' => "Le fichier que vous avez envoyé a une taille nulle",
			);
			trigger_error ("Erreur de transfert de fichier : " .$codes [$u ['error']]);
		}
		else
		{	
			$name = urlencode (str_replace (" ", "_", strtolower ($u ['name'])));
			$rup = move_uploaded_file ($u ['tmp_name'], "./$name");
			if ($rup == false)
				print ("Erreur de copie du fichier transféré $name : $rup <BR>");
			else
				print ("Fichier transféré : $name <BR>");
		}
	}

	if ($handle = opendir (".")) 
	{
		while (false !== ($n_file = readdir ($handle))) 
			if (is_file ($n_file))
				$list [] = $n_file;
		closedir($handle);
	}
	sort ($list);
	if (is_array ($list))
		foreach ($list as $n_file)
			{
				$nom_ext = explode (".", $n_file .".");
				$ext = strtolower ($nom_ext [1]);
				if ($ext != "php" && $n_file [0] != ".")
//					print("<A href=../../bin/download.php?from=$url_rep$n_file&to=$n_file>$n_file</A> - " .taille($n_file) ."<BR>");
					print("<A href=$url_rep$n_file>$n_file</A> - " .taille($n_file) ."<BR>");
			}

function taille($fichier)
{
	global $size_unit;
	$taille = filesize ($fichier);
	if ($taille <= 0)			return "-";
	if ($taille >= 1073741824)	return round ($taille / 1073741824 * 100) / 100 . " Go";
	if ($taille >= 1048576)		return round ($taille / 1048576    * 100) / 100 . " Mo";
	if ($taille >= 1024)		return round ($taille / 1024       * 100) / 100 . " Ko";
}
/*
	if (!isset ($user))
		print ("<P>Ajouter un fichier sur le serveur :</P>"
			  ."<form method=POST  enctype=multipart/form-data action=index.php>"
			  ."  <INPUT type=hidden name=MAX_FILE_SIZE value=50000000>"
			  ."  <p> <INPUT type=file name=upload size=60> Pour choisir le fichier à envoyer, cliquer sur Browse </p>"
			  ."  <p> Pour le charger sur le serveur, appuyer sur : <input type=submit value=Envoyer name=B1></p>"
			  ."</form>");
*/
function dump ($var, $nom = "DUMP")
{
	if (is_string ($var))
	{
		print ("$nom : \"");
		for ($i = 0; $i < strlen ($var); $i++)
			if (ctype_alnum ($var [$i]) ||
				strstr (" &é#([-|è_çà@)]=+,?;.:/!%$*", $var [$i]))
				print ($var [$i]);
			else if ($var [$i] == "\n")
				print ("<BR>");
			else
//				print ("[" .ord ($var [$i]) ."]");
				print ($var [$i]);
		print ("\"<BR>");
	}
	else
		print ("<BR>$nom : ".
		   str_replace ("\n", "<BR>", 
		   str_replace ("\t", "/T", 
		   str_replace ("\r", "/R", 
		   str_replace ("\\", "/", 
		   str_replace ("&lt;br&gt;", "&lt;BR&gt;<BR>", 
		   str_replace ("&lt;BR&gt;", "&lt;BR&gt;<BR>", 
		   str_replace ("<", "&lt;", 
		   str_replace (">", "&gt;", 
		   str_replace (' ', "&nbsp&nbsp;", 
		   var_export ($var, TRUE))))))))))
		   ."<BR>");
}

?>

</body>
</html>
