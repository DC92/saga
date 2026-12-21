<?PHP // Syntaxe : google.php?site=site&fond=normal|satellite|hybrid|physical&type=nom|ligne
	header ("Content-Type: text/html; charset=windows-1252");

	$A_fond = 'satellite';
	$A_type = 'nom';
//	$_POST ['meme serveur'] = true;
//	$niveau_autorise = 9;
	require_once ("../bin_/fonctions.php");

	$carte = table ('carte-france');
//dump($point);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
  <HEAD>
    <META http-equiv="content-type" content="text/html; charset=windows-1252"/>

<?PHP
	$cle_google = array (
		'127.0.0.1'						=> 'ABQIAAAAQ3l5Pw_ABnW9oWQY7dON-xRi_j0U6kJrkFvY4-OX2XYmEAa76BQ8Cv3OZMl8u1NMh9dr2sObGC2sfQ',
		'localhost'						=> 'ABQIAAAAQ3l5Pw_ABnW9oWQY7dON-xT2yXp_ZAY8_ufC3CFXhHIE1NvwkxQgnCM-PGXRfh5q9itvFnNiojMb8Q',
		'cavailhez.fr'					=> 'ABQIAAAAQ3l5Pw_ABnW9oWQY7dON-xSuJ2W5_YEz6DzKuoMNw01TSAfrShRFXTsdGXzfTuqAewqAd9Ux8tq7jA',
		'saga.cavailhez.fr'				=> 'ABQIAAAAQ3l5Pw_ABnW9oWQY7dON-xRVCHDTE86F5HttgGLHTibv6YTjmRSaIOJjeav4BRE2D6QXbaOssmCkiw',
		'dominique.cavailhez.free.fr'	=> 'ABQIAAAAQ3l5Pw_ABnW9oWQY7dON-xSuJ2W5_YEz6DzKuoMNw01TSAfrShRFXTsdGXzfTuqAewqAd9Ux8tq7jA',
		'chavil.gym.free.fr'			=> 'ABQIAAAAQ3l5Pw_ABnW9oWQY7dON-xRZDLigV4h7ILTPOiNqCIJJqVmtfRSpAfcwmst6srbBwsN1ds4vhRvLVQ');
	print ("<SCRIPT src='http://maps.google.com/maps?file=api&key=" .$cle_google [$_SERVER ['HTTP_HOST']] .">'></></SCRIPT>");

$ppp = 44.86052;
$ppl = 5.62;
/*
$point = array (
	array ('nom' => 'France', 'pos' => $ppp.', '.$ppl,			'date' => '2008',	'lien' => 'http://cavailhez.fr',	'titre' => 'Afficher 1'),
	array ('nom' => 'nom 2',  'pos' => '44.8     , '.$ppl,		'date' => '2008',	'lien' => 'http://saga.cavailhez.fr',	'titre' => 'Afficher 2'),
	array ('nom' => 'nom 3',  'pos' => $ppp.', 5.5     ',		'date' => '2008',	'lien' => 'http://cavailhez.fr',	'titre' => 'Afficher 3'),
	array ('nom' => 'nom 4',  'pos' => '44.8     , 5.5     ',	'date' => '2008',	'lien' => 'http://cavailhez.fr',	'titre' => 'Afficher 4'),
	);*/

	foreach ($carte as $p)
		$point [] = array (
			'nom'   => $p ['Nom'],
			'pos'   => $p ['LatLong'],
			'lien'  => $p ['Lien'],
			'titre' => $p ['Nom'],	
			);


// CALCUL COORDONNEES BORDS CARTE
	foreach ($point as $k => $p)
	{
		$ll = $point [$k] ['lat_long'] = explode (',', str_replace (' ', '', $point [$k] ['pos']));
		if (!isset ($mxlat ) || $mxlat  < $ll [0]) $mxlat  = $ll [0];
		if (!isset ($mnlat ) || $mnlat  > $ll [0]) $mnlat  = $ll [0];
		if (!isset ($mxlong) || $mxlong < $ll [1]) $mxlong = $ll [1];
		if (!isset ($mnlong) || $mnlong > $ll [1]) $mnlong = $ll [1];
	}
	$ll_centre = ($mxlat  +  $mnlat) / 2 .', ' .($mxlong + $mnlong) / 2;
	$mnlat    -= ($mxlat  - $mnlat ) / 10;
	$mxlat    += ($mxlat  - $mnlat ) / 10;
	$mnlong   -= ($mxlong - $mnlong) / 10;
	$mxlong   += ($mxlong - $mnlong) / 10;

?>
	<SCRIPT type="text/javascript">

		function load () 
		{
			if (GBrowserIsCompatible ()) 
			{
				var map = new GMap2 (document.getElementById ("map"));
				map.disableDragging ();

				var icon_point = new GIcon ();
					icon_point.iconSize = new GSize (16, 16);
					icon_point.image = "point.png";
					icon_point.iconAnchor = new GPoint (8, 8);

<?PHP 
	print ("var zl = map.getBoundsZoomLevel (new GLatLngBounds (new GLatLng ($mxlat,$mnlong), new GLatLng ($mnlat,$mxlong)));\n"
		  ."map.setCenter (new GLatLng ($ll_centre), zl);\n"
		  ."map.setMapType (G_" .strtoupper ($A_fond) ."_MAP);\n");
	
	switch ($A_type)
	{
		case 'nom':
			foreach ($point as $k => $p)
			{
				$string = is ($p, 'nom');
				$nf = "tmp/google_" .purge_accents (strtolower (strtr ($string, ' &"(-)=', '_______'))) .".gif";
				$font_size = 3;
				$xpos = 2; // Zone avant et apres le texte
				if (function_exists ('imagefontwidth') && function_exists ('imagefontheight'))
				{
					$font_width  = imagefontwidth  ($font_size);
					$img_height = imagefontheight ($font_size);
				}
				else
				{
					$font_width = 8;
					$img_height = 16;
				}
				$img_width  = $font_width * strlen($string) + $xpos * 2;
				if (!is_file ($nf) && function_exists ('imagecreate'))
				{
					if (!is_dir ("tmp/")) mkdir ("tmp/");

					$img = imagecreate ($img_width, $img_height);

					$white = imagecolorallocate ($img, 0, 0,   255);
					$black = imagecolorallocate ($img,   255,   255, 255);

					while ($string != "")
					{
					   imagechar ($img, $font_size, $xpos, 0, $string, $black);
					   $xpos += $font_width;
					   $string = substr ($string, 1);    
					}
					imagegif ($img, $nf);
					imagedestroy ($img);
				}
				print ("icon_point.image = '$nf';\n"
					  ."icon_point.iconSize = new GSize ($img_width, $img_height);"
					  ."icon_point.iconAnchor = new GPoint (" .$img_width / 2 .", " .$img_height / 2 .");\n"
					  ."var marker_point = new GMarker (new GLatLng (" .is ($p, 'pos') ."), {icon:icon_point, title:'" .is ($p, 'titre') ."'});\n"
					  ."GEvent.addListener (marker_point, 'click', function () {window.location.href = '" .is ($p, 'lien') ."';});\n"
					  ."map.addOverlay (marker_point);\n"
					  );
			}
			break;

		case 'ligne':
			// AFFICHAGE DES LIGNES
			print ("var polyline = new GPolyline([\n");
			foreach ($point as $k => $p)
				print ("new GLatLng(" .is ($p, 'pos') ."),\n");
			print ("], '#ff0000', 2, 1);\n"
				  ."map.addOverlay(polyline);\n");

			// AFFICHAGE DES POINTS
			foreach ($point as $k => $p)
				print ("var marker_point = new GMarker (new GLatLng (" .is ($p, 'pos') ."), {icon:icon_point, title:'" .is ($p, 'titre') ."'});\n"
					  ."GEvent.addListener (marker_point, 'click', function () {window.location.href = '" .is ($p, 'lien') ."';});\n"
					  ."map.addOverlay (marker_point);\n");
			break;
	}
?>
			}
		}
	</SCRIPT>
  </HEAD>
  <BODY background=../saga/tapis.jpg onload="load()" onunload="GUnload()"  topmargin="20" leftmargin="20">
  <P align="center">
  <SCRIPT>
//    document.write ("<div id=map style=width:" + document.body.clientWidth + "px;height:" + document.documentElement.clientHeight + "px></div>");
    document.write ("<div align=center id=map style=width:600px;height:600px></div>");
  </SCRIPT>
  </P>
  </BODY>
</HTML>