<?PHP
/*
 tante Isa donnait une pièce de 5 fr à la Noêl à chacu n de ses neveu et que les de Caunes en faisaient partie ainsi que les Pétraz, je pensais

 
La personne que l'on voit sur la photo ( Jullian ) debout à gauche est Marie Cabanis la soeur . de Valentine Jullian .Elle ne s'est pas marièe, elle était répétitrice en Angleterre dans une famille dont pour l'instant je ne me souviens plus du nom . Puis elle est rentrée en France , elle vivait chez ma grand mère Valentine et s'occupait de Maman ( qui n'est jamais allée à l'école, mais qui poutant etait instruite, et de Raymond et Alice ) Puis lorsque Victor et Marguerite sont partis à Pamiers  en 1926 ils l'ont hebergé jusqu'en 1938 (environ) et à ce moment là , le Pasteur de Saverdun ( elle était protestante , comme tous les Cabanis ) l'a convaincu d'aller dans sa maison de retraite , c'est ce qu'elle a fait, pourtant elle était bien chez nous .Quelque temps après elle est décédée. Je ne connais pas l'année .( je sais qu'elle a vécu sous Napoléon III )
 

*/

function purge_accents ($c)
{
	return strtolower (strtr ($c, 'àäÂéêèëìïîöôòùüûçñÀÄÂÉÊÈËÌÏÎÖÔÒÙÜÛÇÑ', 'aaaeeeeiiiooouuucnaaaeeeeiiiooouuucn'));
}

	$mois_no_francais = array (
		0  => '',
		1  => 'janvier',
		2  => 'février',
		3  => 'mars',
		4  => 'avril',
		5  => 'mai',
		6  => 'juin',
		7  => 'juillet',
		8  => 'août',
		9  => 'septembre',
		10 => 'octobre',
		11 => 'novembre',
		12 => 'décembre',
		);

	$mois_nb_jours = array (
		0  => 31 + 28 + 31 + 30 + 31, // Si le mois n'est pas spécifié, n prend en millieu d'année
		1  => 0,
		2  => 31,
		3  => 31 + 28,
		4  => 31 + 28 + 31,
		5  => 31 + 28 + 31 + 30,
		6  => 31 + 28 + 31 + 30 + 31,
		7  => 31 + 28 + 31 + 30 + 31 + 30,
		8  => 31 + 28 + 31 + 30 + 31 + 30 + 31,
		9  => 31 + 28 + 31 + 30 + 31 + 30 + 31 + 31,
		10 => 31 + 28 + 31 + 30 + 31 + 30 + 31 + 31 + 30,
		11 => 31 + 28 + 31 + 30 + 31 + 30 + 31 + 31 + 30 + 31,
		12 => 31 + 28 + 31 + 30 + 31 + 30 + 31 + 31 + 30 + 31 + 30,
		);

	$mois_uk3_no = array (
		'JAN' => 1,
		'FEB' => 2,
		'MAR' => 3,
		'APR' => 4,
		'MAY' => 5,
		'JUN' => 6,
		'JUL' => 7,
		'AUG' => 8,
		'SEP' => 9,
		'OCT' => 10,
		'NOV' => 11,
		'DEC' => 12,
		'janvier' => 1,
		'fevrier' => 2,
		'février' => 2,
		'mars' => 3,
		'avril' => 4,
		'mai' => 5,
		'juin' => 6,
		'juillet' => 7,
		'aout' => 8,
		'août' => 8,
		'septembre' => 9,
		'octobre' => 10,
		'novembre' => 11,
		'decembre' => 12,
		'décembre' => 12,
		);





/*
BUGS
Bloquants
//	Ne trouve pas les trombis non utilisés
	Image des enfants en bas de page arbre
//	Cree compte et autres modifs affiche la page d&acute;erreurs log
//	Crée compte ne logge pas
//	Identification ne raffiche pas la baniére (Pb nom fichier 1 n ?)
//	la première image de augrou n'a pas de commentaire / photoss, ...
//	Guillements dans le titre d&acute;un Mail : KO
//	Livre dans photo grand écran => film (pour cohérence)
//	Sur erreur mail : ne raffiche que le 1er mot du champs
//	Avoir la possibilité de mettre un titre sans texte dans un mail
//	Affichage date -0 (dominique)
	Commentaites saga1 => \'

génants
	Refaire fichier du cache _tmp si plus récent
	Liens dans sommaire : passer hors cadre quand externe
	Retour à SAGA dans edit table : sans /saga/
	Mail sans titre : pas de message d'erreur
	réessaye plusieurs fois donne : \\\\\\\" (sur le serveur)
	Photos full screen de Pierre : n'affiche pas son age, ....
	mettre "appuyer F11 pour passer en plein écran
	Pouvoir éditer les commentaires sur la photo plein écran (id # de la photo / commentaire = id#user)
//	Couleur lien sur écrans de gestion => Bleus en SAGA
	Afficher quelle recherche sur page de photo
	Ne pas afficher la clé : forum, ... (optionnel par paramètre ??)
//	Uniformité pictogrammes action
	position de l'enveloppe / commentaire : un saut de ligne en trop avant
//	date aproximative fichier photo
	?? Photo : Si pas de texte : affiche pas 
//	Lien avec largeur de page quand navigue / Vérification de la largeur de page par le script
	Ajouter menu lieux / amis
	VOIR upload IMAGE SEULE => EFFACE L'OBJET /////////////////////////////
	Changement d'index multiples => ecrase les ancien = nouveaux
//	copie mail à auteur / CCI destinataire
//	Vérifier photos sans cle de référence
//	Vérifier les trombi non pointés par GEDCOM
	Vérifier les messages non affectés à des photos
//	Uitilitaire de listage des cOMMENTAIRES NON R2UTILIS2S PAR UN FICHIER
	édition sur bin : manque ../bin_tmp/data.php' 
	Qu'est ce qui gènére les fichiers de taille 10 ??? ==> La première passe sans largeur d'écran
	edit table : ne pas afficher les photos
	edit table : nb photo ligne en trop
	edit table : en plusieurs pages si beaucoup d'éléments
	Création de paragraphe avec seulement un fichier => Apparait dans les news
	modif page : voir plus haut / mettre clé ??
	Saisie avec coche : renvoie "" ou rien !!!
	Traces sur download
	Mode d&acute;emploi
	N'affiche pas épouse quand date photo < date mariage

Amélioration
//	Affichege haute définition => plein écran
//	Répertoires à plusieurs niveaux pour fichiers inclus
	statistiques traces access
	baniere / function head : les textes en table
	Transaction de bloquage de site (par fonctions ?) / par renommage de répertoire / E404 ?
	! à la fin d'1 URL ?? : voir ce que c'est 
	Articles de tables saisis dans une table héritée => ne pas modifier
	champs non héritables : fond grisé
	tri par le premier index de edit table / pb quand pas d'ordre
//	Index.php global pour encadrement passage a pleine fenetre 

//	+ lire nom fichier / rep quand adm + modo
	Force pospar = new paragraphe quand modifié
	Icone SAGA ne prends pas toute la place en largeur (IE)
	Doc BPP François Marie Clément Joseph ROUANET

	SAGA page de news
//	SAGA Fonction de recherche
	SAGA recherche par nom / par prénom ==> Sommaire ??
	?? appel à partir de test2 ==> génére fichiers test_tmp
	??génére fichier *tmp_tmp

*************************************************

SERVEUR :
	Ensemble opérant de façon autonome. Contient les programmes de base et plusieurs SITES
	Il est contenu dans un répertoire SERVEUR
	Ce répertoire contient des sous répertoires qui contiennent les fichiers
	.../SERVEUR/REP/fichier.ext
	Un fichier est toujours accessibles par ../REP/fichier.ext

SITE :
	Un site sur un sujet donné
	Accessible de n'importe quel script par $site
	Point d'entrée par ../$site/index.php
========>Point d'entrée sur un sujet par par ../$site/sujet.html

FICHIERS :
	../bin/*.* = fichiers communs accessibles
	../bin_/*.* = fichiers communs protégés par deny all
	../$site/*.* = fichiers spécifiques au site accessibles
	../$site_/*.* = fichiers spécifiques au site protégés par deny all
	../$site_XXX/*.* = fichiers de données de type XXX (images, ...) du site, non protégés
	../XXX_tmp/*.* = fichiers temporaires reconstruits par le site s'ils sont détruits
STYLE & SCRIPTS :
	../$site_/styles.css : <LINK href=styles.css rel=stylesheet>
	../$site_/script.js  : <SCRIPT LANGUAGE="Javascript" SRC="url/script.js"> </SCRIPT>
DONNEES :
	../$bin_/data.php = données comunes
	../$site_/data.php = données du site
	../$site_tmp/data.php = données compilées en provenance des 2 fichiers ci dessus, des répertoites *fich* et des infos automatiques des sites

PROTECTION :
	Le répertoire serveur contient un .htaccess Options -Indexes qui inhibé le listage des répertoires
	Les répertoires terminant par _ sont protégés par un Deny ALL
	Le contenu des *.php contenus dans les autres répertoires ne sont pas accéssibles car exécutés par Appache

DEFINITION DES CONSTANTES : */
$max_pixel_upload = 1600;


///////////////////////////////////////////////////////////////////////////////////////////////////////////////
//	RESTRICTION D'ACCES DE L'EXTERIEUR DU SITE
//	Pour interdire l'exécution depuis l'extérieur : $_POST ['meme serveur'] = 'on';
//	Tout script répondant à un formulaire ne peut être appelé que par un script du site

	if (isset ($_POST) && count ($_POST) > 0)
		meme_serveur ();

function exit_html ($message)
{
	if (!headers_sent ())
		header ("Content-Type: text/html; charset=windows-1252");
	exit ($message);
}

function meme_serveur ()
{
	if (!isset ($_SERVER ['HTTP_REFERER']))
		exit_html ("Ce script n'est pas accessible de l'extérieur du serveur");
	else
	{
		$referer = explode ('/', $_SERVER ['HTTP_REFERER']);
		$ref_hote = preg_replace ('/:\d+$/', '', isset ($referer [2]) ? $referer [2] : '');
		$srv_hote = isset ($_SERVER ['SERVER_NAME']) ? $_SERVER ['SERVER_NAME'] : '';
		if (strcasecmp ($ref_hote, $srv_hote) != 0)
			exit_html ("Ce script n'est pas accessible de l'extérieur du serveur");
	}
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// PSEUDO COOKIES
//	Lors de chaque connexion, on positionne le cookie : cookie = "on"
//	Si on ne voit aucun cookie, on lit dans le fichier ../bin_/pseudo_cookie.php :
/*	<?PHP $pseudo_cookie ['@IP'] ['nom_cookie'] = "Valeur cookie"; ?> */
//	Ces pseudo cookies sont identifiés par l'adresse IP
//	Ils sont valables 4 heures

	$ua = is ($_SERVER, 'HTTP_USER_AGENT');
	$clepsc = 0;
	for ($i=0; $i < strlen ($ua); $i++)
		$clepsc += ord ($ua [$i]);
	$clepsc = is ($_SERVER, 'REMOTE_ADDR') ."." .$clepsc;

	$fich_cook = new URL ("../bin_tmp/pseudo_cookie.php"); // Sur bin car à ce point du script, on ne connait pas le site

	setcookie ("cookie", "on", time () + 365 * 24 * 3600, "/");
	if (count ($_COOKIE) == 0 && // Cookies désactivées
		$fich_cook->existe())
	{
		if (filemtime ($fich_cook->rne()) < time () - 3600 * 4) // Dernière identification plus vieille que 4 heures
			unlink ($fich_cook->rne());
		else
		{
			$pseudo_cookie = array ();
			include ($fich_cook->rne());
			if (isset ($pseudo_cookie [$clepsc]))
				$_COOKIE = $pseudo_cookie [$clepsc];
	}	}

function ecrit_cookie ($nom, $valeur)
{
	global $clepsc, $fich_cook;
	setcookie ($nom, $valeur, time () + 365 * 24 * 3600, "/"); // Conserve un an

	if (!isset ($_COOKIE ["cookie"])) // Les cookies ne sont pas établis
		$fich_cook->ajoute ("<?PHP \$pseudo_cookie ['$clepsc'] ['$nom'] = '$valeur'; /* " .date ("jMy G:i:s ") ."*/ ?>\n");
	$GLOBALS ["K_$nom"] = $valeur;
}

function efface_cookie ($nom)
{
	global $clepsc, $fich_cook;
	setcookie ($nom, "", time () - 3600, "/");
	if (!isset ($_COOKIE ["cookie"])) // Les cookies ne sont pas établis
		$fich_cook->ajoute ("<?PHP unset (\$pseudo_cookie ['$clepsc'] ['$nom']); /* " .date ("jMy G:i:s ") ."*/ ?>\n");
	unset ($GLOBALS ["K_$nom"]);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
//	UPLOAD FICHIERS :

	if (isset ($_FILES))
		foreach ($_FILES as $c => $f)
		{
			$err_load = array (
				0 => "Aucune erreur, le téléchargement est correct.",
				1 => "Le fichier téléchargé excède la taille de upload_max_filesize, configurée dans le php.ini.",
				2 => "Le fichier téléchargé excède la taille de MAX_FILE_SIZE, qui a été spécifiée dans le formulaire HTML.",
				3 => "Le fichier n'a été que partiellement téléchargé.",
				4 => "Aucun fichier n'a été téléchargé.",
				5 => "Un dossier temporaire est manquant.",
				6 => "Échec de l'écriture du fichier sur le disque.",
				7 => "L'envoi de fichier est arrêté par l'extension.");

			if ($f ['error'] == 4)
				; // Champs vide n'est pas une erreur
			else if ($f ['error'] != 0)
				exit_html ("Erreur remontée fichier : " .is ($err_load, $f ['error'], "Erreur " .$f ['error']) ." : " .$f ['tmp_name'] ."<BR>");
			else if (!isset ($_POST ['site']))
				exit_html ("paramètre site vide");
			else
			{
				$sz = getimagesize ($f ['tmp_name']);
				if (max (is ($sz, 0), is ($sz, 1)) > $max_pixel_upload)
					exit_html ("Erreur remontée fichier : largeur & hauteur maximum $max_pixel_upload pixels.");

				$nom_ext = str_dernier ($f ['name'], ".");
				$f_dest = "../" .$_POST ['site']."_fich/" .date ("YmdHis") ."." .strtolower ($nom_ext [1]);
				cree_rep ($f_dest);
				if (!is_uploaded_file ($f ['tmp_name']))
					exit_html ("Essai de copie de ficher " .$f ['tmp_name'] ." n'étant pas passé par _FILE");
				else if (!move_uploaded_file ($f ['tmp_name'], $f_dest))
					exit_html ("Erreur de move du ficher " .$f ['tmp_name'] ." remonté en " .$f_dest);
				else
					$_POST [$c] = $f_dest;
			}
		}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
//	ARGUMENTS :
//	Lors de l'exécution du PHP, les variables de contextes sont expansées sous la forme de variables 
//  $_XXX ['id'] : $P_id
//	par priorité inverse :

	$var_import = array (
		'S_' =>		'_SERVER',	// $_SERVER
		'K_' =>		'_COOKIE',	// Cookies
		'A_|AP_|PA_' =>	'_GET',		// Arguments d'appel du fichier
		'P_|AP_|PA_' =>	'_POST',	// Champs des formulaires
	);
/*
Arguments
	&nom=val			: $A_nom = "val";
	&nom/i1/i2=val	  : $A_nom [i1] [i2] = "val";
???????????????????????	&!fonction/a1/a2	: fonction (array ("a1", "a2"));

Formulaire
	<INPUT name=action/programme> : lance la fonction Action_programme ()
	<INPUT type=submit value=Enregistrer name=action/modif_data> : lance l'ajout dans la table $data des données de $new_data
	POUR FORMULAIRE A CHOIX MULTIPLE : <select size="6" name="toto[]" multiple>

Variables communes
	$site = nom du site
	$user = identifiant de l'utilisateur 
	$data = données du site de ../$site_/data.php = ../$site_/data_sav.php

Changement des valeurs de la table :
	Appelé à partir du même script
	&new_data/ind/ind=valeur
	&delete_data/table/indice='on' : détruit la table
	&bouton=Enregistrer : conditionne l'enregistrement dans la table
*/
	$car_rep_saisie = array ( // Remplace les caractères saisis génants pour les scripts
		"\n"	=> '<BR>',
		"\r"	=> '',
		"\t"	=> ' ',
		"\""	=> '&quot;',
		"\'"	=> '&acute;',
		"\´"	=> '&acute;',
		"\047"  => '&acute;',
	);
	$inv_car_rep_saisie = array ( // Remplace les caractères saisis génants pour les scripts
		'<BR>'		=> "\n",
		'&\\quot;'	=> "'",
		'&quot;'	=> "'",
		'&\\acute;'	=> "´",
		'&acute;'	=> "´",
	);

// POUR LES COCHES
//	_POST [=xxxxxx] = 'zz'; : initialise si pas déjà fait : _POST [=xxxxxx] = 'zz';
	foreach ($_POST as $i => $v)
		if ($i [0] == "=" &&
			!isset ($_POST [substr ($i, 1)]))
				$_POST [substr ($i, 1)] = $v;

	foreach ($var_import as $prefixes => $var)
	{
		if (isset ($$var) && count ($$var) > 0)
			foreach ($$var as $name => $val)
			{
				foreach ($car_rep_saisie as $d => $a)
					$val = str_replace (	  $d, $a,
						   str_replace ("/"  .$d, $a,
						   str_replace ("\\" .$d, $a, $val)));
			
				foreach (explode ("|", $prefixes) as $preambule)
				{
					$namep = $name;
					$namep = $preambule .$name;
					$names = explode ('/', $namep);
					$namefnc = explode ('!', $names [0]);
					if (count ($names) == 1)						// nom=val			  : $nom = "val";
						$$namep = $val;
					else if (count ($namefnc) > 1 == '!' && 
							 function_exists ($namefnc [1]))		// !fonction/argument   : fonction (argument);
						$namefnc [1] ($names, "RR");
					else											// nom/i1/i2=val		: $nom [i1] [i2] = "val";
						additem (${$names [0]}, $names, 1, $val);
				}
			}
	}

	$self = new URL (is ($_SERVER, 'SCRIPT_NAME') ."?".is ($_SERVER, 'QUERY_STRING'));

	if (!isset ($AP_site))
		$A_site = $AP_site = $self->rep;

	$site  = $AP_site;
	$site_ = $AP_site ."_";
	if (!is_dir ("../$site_")) mkdir ("../$site_");

function additem (&$var, $inds, $indi, $val)
{
	if (isset ($inds [$indi]))
		additem ($var [$inds [$indi]], $inds, $indi + 1, $val);
	else
	{
		$var = $val;
		if (is_array ($val)) // Efface les traces du tableau précédent (cas des listes à choix multiples)
			for ($i = 0; $i < 10; $i++)
				if (!isset ($var [$i]))
					$var [$i] = "";
	}
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
	if (is_file ("../$site_/fonctions.php"))
		require_once ("../$site_/fonctions.php");

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
//	DONNEES :
//	Les données sont composées de TABLES
//		Elles sont contenues dans les fichiers ../bin_/data.php et ../$site_/data.php
//	Chaque table contient des OBJETS
//	Chaque OBJET a un identifiant unique généré lors de sa création. En général = time()
//	Chaque OBJET comporte un ou plusieurs ATTRIBUTS
//		$data ['Nom table'] ['Identifiant OBJET unique'] ['Nom_attribut'] = "Donnée";
//	Chaque OBJET est défini séparément / par un array si possible
//	Les valeurs "" sont couvertes par un unset ()

//	Lecture des données

	if (!is_file ("../$site"."_tmp/data.php")) 
		Action_sync ();
/*	{
		if (is_file ("../$site_/sync.php")) 
			include ("../$site_/sync.php");
		else
		if (is_file ("../bin_/sync.php")) 
			include ("../bin_/sync.php");
	}*/
	if (is_file ("../$site"."_tmp/data.php")) 
		include ("../$site"."_tmp/data.php");

/*
		unset ($data); $data = array ();
	/ *	if (is_file ("../bin_/data.php")) 
			include ("../bin_/data.php");
		if (isset ($site_) && is_file ("../$site_/data.php")) 
			include ("../$site_/data.php");
	* /
		add_data ($data, "../bin_/data.php");
		add_data ($data, "../$site_/data.php");
		add_data ($data, "../$site_"."tmp/data.php");
	}
function add_data (&$data, $fichier)
{
	if (is_file ($fichier))
	{
//	$sav=$base;
		include ($fichier);
//dump($base, "base");
//dump($data, "data");
//		$base = array_merge_recursive ($base, $sav);
	}
}

function awwwdd_data (&$base, $fichier)
{
	if (is_file ($fichier))
	{
	$sav=$base;
		include ($fichier);
//dump($base, "base");
//dump($data, "data");
		$base = array_merge_recursive ($base, $sav);
	}
}
*/

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
//	On accède aux tables par table ('nom table', 'nom OBJET', 'nom ATTRIBUT tri');
//	Remise des tables incluses dans data avec héritage : toto_titi hérite de toto
//	Les membres sont triés par : $data [$table] [] [$nom_tri]
//	et ont pour indice : $data [$table] [] [$nom_index]

class Table
{
	var $nom, $table, $valide;

	function __construct ($nom_table, $nom_index = '', $nom_tri = '')
	{
		global $data, $cle_tri;
		$this->nom = $nom_table;
		$this->table = array ();
		$nts = explode ('-', $nom_table);
		$nth = "";
		for ($i = 0; $i < count ($nts); $i++)
		{
			$nth .= $nts [$i];
			if (isset ($data [$nth]))
			{
				$cle_tri = $nom_tri;
				if ($nom_tri != '')
					uasort ($data [$nth], "compare_ordre");
				else
					ksort ($data [$nth], SORT_STRING);

				foreach ($data [$nth] as $ind => $val)
				{
					if (isset ($val [$nom_index]))
					{
						if (isset ($this->table[$val [$nom_index]]))
							$this->table['Doublon'] [$this->table[$val [$nom_index]] ['IdentOrigine']] = $this->table[$val [$nom_index]];
						$this->table [$val [$nom_index]] = $val;
						$this->table [$val [$nom_index]] ['TableOrigine'] = $nth;
						$this->table [$val [$nom_index]] ['IdentOrigine'] = $ind;
					}
					else
						$this->table [$ind] = $val;
				}
			}
			$nth .= "-";
		}
	}
}

function table ($nom_table, $nom_index = '', $nom_tri = '')
{
	$table = new Table ($nom_table, $nom_index, $nom_tri);
	return $table->table;
}

function compare_ordre ($a, $b) 
{
	global $cle_tri;
	if (isset ($a [$cle_tri]) && isset ($b [$cle_tri]))
		return ($a [$cle_tri] < $b [$cle_tri]) ? -1 : 1;
	else
		return 0;
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
//	MODIFICATION DE LA TABLE
//	Changement des valeurs de la table :
//	Appelé à partir du même script
//	&new_data/ind/ind=valeur
//	&delete_data/table/ind='on' : détruit la table

function ecrit_data ($new_data, $postambule = "")
{
	global $data, $site, $site_, $user;

	$lignes = "";
	if (is_array ($new_data) && count ($new_data) > 0)
		$lignes = ecrit_ligne_table ("\$data", $new_data, $data);

	$lignes .= $postambule;
	if ($lignes != "")
	{
		$file = fopen  ("../$site_/data.php", 'a');
		fwrite ($file , "<?PHP  // " .date ("jMy G:i:s ") .gethostbyaddr ($_SERVER ['REMOTE_ADDR']) ." \r\n$lignes?>\r\n");
		fclose ($file);

		// ENVOI D'UN MAIL DE MODIF AU WEBMASTER
		if (is ($_SERVER, 'SERVER_ADMIN') != 'admin@localhost')
			mail (
				"webmestre@cavailhez.fr", 
				"Modification de $site." .is ($_SERVER, 'SERVER_NAME') ." par $user", 
				$lignes, 
				"From:$site@" .is ($_SERVER, 'SERVER_NAME'));

		// COPIE EXPURGEE
		$sav_data = $data;
		$data = array ();
		if (is_file ("../$site_/data.php")) 
			include ("../$site_/data.php");
		$data_site = $data;
		$data = $sav_data; // pour les tables definition

		$file = fopen  ("../$site_/data_sav.php", 'w');
		fwrite ($file , "<?PHP  // " .date ("jMy G:i:s") ."\r\n");
		ksort ($data_site);
		foreach ($data_site as $t => $v) // Chaque table
		{
			$d = array ();
			$dt = table ("definition-$t", 'Nom');
			ksort ($dt);
			foreach ($v as $i => $e) // Chaque OBJETS de la table
				foreach ($dt as $di => $da) // Chaque attribut possible de l'OBJETS
					if (isset ($e [$di]))
						$d [$i] [$di] = $e [$di];
			ksort ($d);
			fwrite ($file , "\$data ['$t'] = " .str_replace ("\n", "\r\n\t", var_export (purge_ligne_vide ($d), true)) .";\r\n");
		}
		fwrite ($file , "?>\r\n");
		fclose ($file);

		// COMPILATION ET RELECTURE DU FICHIER FINAL
		Action_sync ();

/*		if (is_file ("../$site_/sync.php")) 
			include ("../$site_/sync.php");
		else
			include ("../bin_/sync.php");*/

		include ("../$site"."_tmp/data.php");

/*		$data = array ();
		if (is_file ("../bin_/data.php")) 
			include ("../bin_/data.php");
		include   ("../$site_/data.php");
*/
	}
}

function Action_modif_data ($bouton)
{
	global $P_new_data, $P_delete_data, $AP_retour;

	// POST : delete_data/table/ligne=on : détruit data [table] [ligne]
	if (isset ($P_delete_data))
		foreach ($P_delete_data as $table_del => $dt2)
			foreach ($dt2 as $ind_table_del => $on)
				$P_new_data [$table_del] [$ind_table_del] = "";

	$valide = (bool) stristr ($bouton, 'Enregistrer');

	// Vérification validité des datas
	// function Valide_table_attribut ($donnée) : retourne vrai ou faux / monte le message msg_table_attribut
	if (is_array ($P_new_data))
	foreach ($P_new_data as $nom_table => $table)
		if (is_array ($table))
		foreach ($table as $id => $objet)
		if (is_array ($objet))
			foreach ($objet as $nom_attribut => $attribut)
				if ($nom_attribut == "Index") // Retire les champs 'Index'
				{
					if ("$id" != $P_new_data [$nom_table] [$id] [$nom_attribut])
						$rename_index [$nom_table] [$id] = $P_new_data [$nom_table] [$id] [$nom_attribut];
					unset ($P_new_data [$nom_table] [$id] [$nom_attribut]);
				}
				else
				{
					$nom_fnc_val = "Valide_$nom_table"."_$nom_attribut";
					if (function_exists ($nom_fnc_val))
						$valide &= $nom_fnc_val ($attribut);
				}

	if ($valide)
	{
		$postambule = "";
		if (isset ($rename_index) && is_array ($rename_index))
			foreach ($rename_index as $nom_table => $table)
				if (is_array ($table))
				foreach ($table as $id => $valeur)
					$postambule .= 
						 "\tif (isset (\$data ['$nom_table'] ['$id'])) {\n"
						."\t\t\$data ['$nom_table'] ['" .strtr ($valeur, '.', '_') ."'] = \$data ['$nom_table'] ['$id'];\n"
						."\t\tunset (\$data ['$nom_table'] ['$id']);}\n";

		ecrit_data (isset ($P_new_data) ? $P_new_data : array (), $postambule);
	}
	if (isset ($AP_retour) && 
			(stristr ($bouton, 'Revenir') ||
			 stristr ($bouton, 'Afficher')))
		print ("<SCRIPT language=Javascript type=text/javascript>\n"
			  ."window.location.replace('$AP_retour');\n"
			  ."</SCRIPT>\n");
}

function etat_var ($var) 
{
	if ($var === null || (is_array ($var) && count ($var) == 0)) return "N"; // Pas de data du tout
	if ($var === "") return "E"; // Data vides (effacement ?)
	if (is_array   ($var)) return "T"; // Tableau
	if (is_string  ($var)) return "V"; // Valeur
	if (is_int	 ($var)) return "V"; // Valeur
	if (is_bool	($var)) return "V"; // Valeur
	if (is_float   ($var)) return "V"; // Valeur
	dump ($var, "Type de variable inconnu");
	return "";
}

function ecrit_ligne_table ($preambule, $new_data, $old_data)
{
	$old_data_purge = purge_ligne_vide ($old_data);
	$new_data_purge = purge_ligne_vide ($new_data);
	$lignes = "";

	$etat = etat_var ($old_data) .etat_var ($old_data_purge) .etat_var ($new_data) .etat_var ($new_data_purge);
	if ($new_data == $old_data) $etat = "EGAL";
	switch ($etat)
	{
	case "TTTT":
		// Traite chaque ligne du tableau séparément
		foreach ($new_data as $i => $d)
			if (isset ($old_data [$i]) && $old_data [$i] != "")
				$lignes .= ecrit_ligne_table ("$preambule ['$i']", $d, $old_data [$i]);
			else
				$lignes .= ecrit_ligne_table ("$preambule ['$i']", $d, array ());
		break;

	case "VVVV":
	case "NNTT":
	case "NNVV":
		// Insère le tableau
		$lignes .= "\t$preambule = " .str_replace ("\n", "\r\n\t", var_export ($new_data_purge, true)) .";\r\n";
		break;

	case "TTEN":
	case "VVEN":
	case "TTTN":
		// Détruit la branche
		if ($preambule != '$data') // Evite les bugs qui delete tout : cas de la destruction de la dernière ligne d'une table
			$lignes .= "\tunset ($preambule);\r\n";
		break;

	case "EGAL":
	case "NNNN":
	case "NNTN":
	case "NNEN":
		break;

	default:
		dump ($etat, "Combinaison d'état imprévue");
	}
	return $lignes;
}

function purge_ligne_vide ($table) // retire les lignes vides
{
	if (is_array ($table))
	{
		foreach ($table as $i => $d)
		{
			if (is_array ($d))
				$table [$i] = purge_ligne_vide ($d);
			
			if (   $table [$i] == NULL
				|| $table [$i] == ""
				|| $table [$i] == array ())
				unset ($table [$i]);
		}
	}
	if ($table == NULL || $table == "")
		return array ();
	return $table;
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
//	IDENTIFICATION UTILISATEURS
//	Chaque utilisateur à un :
//	Identificateur : alphanumérique en minuscule
//
//	Le cookie $site_user contient l'identificateur courant
//	Si rien ou n'existe pas : = visiteur

	if (isset ($site))
	{
		$NK_user = "K_user_$site"; // Nom du cookie
		if (!isset ($$NK_user))
			$user = "visiteur";
		else if ($$NK_user == "")
			$user = "visiteur";
		else if (isset ($AP_action ['desident']))
			$user = "visiteur";
		else
			$user = strtolower ($$NK_user);

		$users = table ("user", "Ident");
		if (isset ($users [$user] ['Niveau'])) 
			$niveau = $users [$user] ['Niveau']; 
		else 
			$niveau = 0;

		if (isset ($niveau_autorise) && $niveau < $niveau_autorise)
		{
			if ($user == "visiteur")
				$msg_msg = "Vous devez vous identifier pour accéder à ces informations";
			else
			{
				$msg_msg = str_replace ("0", "+",
						   "Vous étes connecté avec l'identifiant " .strtoupper ($user) 
						  ." qui a le niveau de " .strtoupper (nom_niveau ($niveau))
						  ."<BR>Pour accéder aux informations que vous demandez, vous devez vous identifier au moins avec le niveau de ");
			
				if (isset ($niveau_autorise))
					$msg_msg .= strtoupper (nom_niveau ($niveau_autorise));
				else
					$msg_msg .= "Inconnu";
			}
			print ("<SCRIPT language=Javascript type=text/javascript>\n"
				  ."window.location.replace('../bin/ident.php?site=$site&msg_msg=$msg_msg&retour=" .urlencode ($S_REQUEST_URI) ."');\n"
				  ."</SCRIPT>\n");
		}
	}

function Action_desident ($bouton)
{
	global $site, $reafficher_principale;
	efface_cookie ("user_$site");
	$reafficher_principale = true;
}

function nom_niveau ($n)
{
	$niveaux = table ("niveau", "Ordre");
	if (isset ($niveaux [$n] ['Nom'])) 
		return $niveaux [$n] ['Nom']; 
	else
		return $n;
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
//	Exécute les actions de la chaine de commande
//	Arguments : &action/test=coucou
//	Lance Action_test ("coucou")

	if (isset ($AP_action))
	{
		meme_serveur ();
		if (is_array ($AP_action))
			foreach ($AP_action as $fonction => $bouton)
			{
				$fonction = "Action_$fonction";
				if (function_exists ($fonction))
					$fonction ($bouton);
			}
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// TRACE DES ACCES
// Syntaxe : inclure ce fichier

	$f = new URL ("../_log/trace" .(isset ($site) ? "_$site" : "") .".xls");
	$t = date ("Y-m-d") ."	" .date ("H:i:s") ."	";
	if (isset ($S_REMOTE_ADDR))		$t .= $S_REMOTE_ADDR;					$t .="	";
	if (isset ($S_REMOTE_ADDR))		$t .= gethostbyaddr ($S_REMOTE_ADDR); $t .="	";
	if (isset ($S_PHP_AUTH_USER))	$t .= $S_PHP_AUTH_USER;				$t .="	";
	if (isset ($S_nom_user))		$t .= $S_nom_user;					$t .="	";
	if (isset ($S_HTTP_REFERER))	$t .= $S_HTTP_REFERER;				$t .="	";
	if (isset ($S_REQUEST_URI))		$t .= $S_REQUEST_URI;					$t .="	";
	if (isset ($S_HTTP_USER_AGENT))	$t .= $S_HTTP_USER_AGENT;				$t .="\n";
	$f-> ajoute ($t);

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FONCTIONS GENERALES SITE

// Développe les balises HTML HEAD BODY
function html_head_body ($couleur_fond = "#c0c0c0", $avec_layout = true)
{
	if (!headers_sent ())
		header ("Content-Type: text/html; charset=windows-1252");
	global $S_SERVER_NAME, $S_SCRIPT_NAME, $site;
	$nscript = explode ("/", $S_SCRIPT_NAME);
	$snscript = $nscript [count ($nscript) - 1];
	$pscript = explode (".", $snscript);
	$nfscript = $pscript [0];

	$a_layout = $avec_layout && $nfscript != 'banniere' && $nfscript != 'sommaire';
	$hauteur_banniere = 60;
	$largeur_sommaire = 180;
	if ($a_layout)
	{
		$f = table ("format");
		$hauteur_banniere = (int) is2 ($f, 'Hauteur bannière', 'Valeur', 60);
		$largeur_sommaire = (int) is2 ($f, 'Largeur sommaire', 'Valeur', 180);
		if ($hauteur_banniere < 1) $hauteur_banniere = 60;
		if ($largeur_sommaire < 1) $largeur_sommaire = 180;
	}
	$GLOBALS ['layout_hauteur_banniere'] = $hauteur_banniere;
	$GLOBALS ['layout_largeur_sommaire'] = $largeur_sommaire;

	print ("<HTML>\n"
		  ."<HEAD>\n"
		  ."\t<TITLE>$site $nfscript</TITLE>\n"
		  ."\t<META http-equiv=Content-Type content='text/html; charset=windows-1252'>\n"
		  ."\t<META http-equiv=Content-Language content=fr>\n"
		  ."\t<META Indentifier-URLcontent=http:$S_SERVER_NAME/> \n"
		  ."\t<META name=Copyright content='Dominique Cavailhez 2007'>\n"
		  ."\t<META name=robots content='noindex, nofollow'>\n");
	if (is_file ("../bin/styles.css"))
		print ("\t<LINK href=../bin/styles.css rel=stylesheet>\n");
	if (is_file ("../$site/styles.css"))
		print ("\t<LINK href=../$site/styles.css rel=stylesheet>\n");
	if ($a_layout)
		print ("\t<STYLE type=\"text/css\">\n"
			  ."#banniere { flex: 0 0 100%; height: {$hauteur_banniere}px; }\n"
			  ."#sommaire { flex: 0 0 {$largeur_sommaire}px; width: {$largeur_sommaire}px; }\n"
			  ."BODY.avec_layout { display: flex; flex-wrap: wrap; align-content: flex-start; margin: 0; padding: 0; }\n"
			  ."#sommaire, #contenu { min-height: calc(100vh - {$hauteur_banniere}px); }\n"
			  ."#contenu { flex: 1 1 0; min-width: 0; }\n"
			  ."#sommaire > :nth-child(1 of :not(script)), #contenu > :nth-child(1 of :not(script)) { margin-top: 0; }\n"
			  ."A[name=cadre] { scroll-margin-top: " .($hauteur_banniere + 10) ."px; }\n"
			  ."\t</STYLE>\n");
	print ("</HEAD>\n"
		  ."<BODY bgcolor=$couleur_fond topmargin=0 leftmargin=0 class='$nfscript" .($a_layout ? " avec_layout" : "") ."'>\n");
	if ($a_layout)
	{
		print ("<DIV id=banniere onclick=\"if (!event.target.closest('a,input,select,button,textarea')) window.location.href='../';\">\n");
		$GLOBALS ['layout_partiel'] = true;
		include (__DIR__ ."/" .fichier ("banniere.php"));
		print ("</DIV>\n<DIV id=sommaire>\n");
		include (__DIR__ ."/" .fichier ("sommaire.php"));
		print ("</DIV>\n");
		unset ($GLOBALS ['layout_partiel']);
		print ("<DIV id=contenu>\n");
		$GLOBALS ['layout_contenu_ouvert'] = true;
	}
}

function html_fin_layout ()
{
	if (!empty ($GLOBALS ['layout_contenu_ouvert']))
	{
		print ("</DIV>\n");
		unset ($GLOBALS ['layout_contenu_ouvert']);
	}
}

function boutons_banniere ()
{
	global $site;
	$nom_nom_user = "K_user_$site";
	global $self, $nom_user, $niveau, $reafficher_principale, $$nom_nom_user;

	$lien_banniere = fichier ("banniere.php");
	if (isset ($$nom_nom_user))
	{
		$nom_user = ucfirst ($$nom_nom_user);

		print ("<A class=banniere_desident"
			 ." href=$lien_banniere?site=$site&action/desident"
			 ." title='Cliquez ici pour ne plus être identifié'>"
			 ." Déconnexion </A>");

		print("<A class=banniere_ident"
			 ." href=../bin/ident.php?site=$site&form=edit"
			 ." title='Cliquez ici pour éditer les paramètres du compte $nom_user'>"
			 ." Identifié : $nom_user </A>");

		if ($niveau >= 9)
			print("<A class=banniere_ident"
				 ." href=$lien_banniere?site=$site&action/sync"
				 ." title=\"Régénère les fichiers d'import\">"
				 ." Sync </A>"
				 ."<A class=banniere_ident"
				 ." href=../bin/edit_table.php?site=$site"
				 ." title='Réservé aux administrateurs'>"
				 ." Admin </A>");
	}
	else
		print("<A class=banniere_ident"
			 ." href=../bin/ident.php?site=$site&form=ident&retour=" .urlencode(premiere_page ())
			 ." title='Cliquez ici pour vous identifier'>"
			 ." Identification </A>");

	if (isset ($reafficher_principale))
		print ("<SCRIPT language=Javascript type=text/javascript>"
			  ."window.location.replace('" .premiere_page () ."');"
			  ."</SCRIPT>");
}

function boutons_cadre ()
{
	// Plus de changement de cadre : le site est affiché dans une page unique.
}

function fichier ($nom) // Retrouve un fichier dans les répertoires du site
{
	global $site;
	if (is_file ("../$site/$nom"))
		return "../$site/$nom";
	if (is_file ("../bin/$nom"))
		return "../bin/$nom";
	if (is_file ("../$site"."_/$nom"))
		return "../$site"."_/$nom";
	if (is_file ("../bin_/$nom"))
		return "../bin_/$nom";
	return $nom;
}

function premiere_page () // Premier lien cité dans le sommaire
{
	$sommaire = table ("sommaire", "Ordre");
	foreach ($sommaire as $item)
		if (isset ($item ['Lien']))
			return str_replace ('#cadre', '', $item ['Lien']);
	return "../bin/blank.php";
}

class URL
{
	var $srv, $rep, $nom, $ext, $arg;

	function __construct ($url)
	{
		global $S_HTTP_HOST;
		if (!strstr ($url, '/')) $url = "/$url"; // Sinon BUG
		$nf = str_dernier ($url,    "?");
		$ne = str_dernier ($nf [0], ".");
		$rn = str_dernier ($ne [0], "/");
		$rs = str_dernier ($rn [0], "/");
		$this->srv  = $rs [0];
		$this->rep  = $rs [1];
		$this->nom  = $rn [1];
		$this->ext  = $ne [1];
		foreach (explode ("&", is ($nf, 1)) as $a)
		{
			$as = explode ("=", $a);
			$this->arg [is ($as, 0)] = is ($as, 1);
		}
		if ($this->srv &&
			$this->srv [0] != '.')
			$this->srv = "http://$S_HTTP_HOST$this->srv";
	}
	function rne    () {return "$this->srv/$this->rep/$this->nom.$this->ext";}
	function existe () {return is_file ($this->rne());}
	function appel  ($arg = '', $ref = '') // &toto=1&titi=2 ../bin/page
	{
		$t = clone $this; // Sinon, arg écrase ceux de this
		if ($arg)
		{
			foreach (explode ('&', $arg) as $sarg)
			{
				$as = explode ("=", $sarg);
				$t->arg [is ($as, 0)] = is ($as, 1);
			}
		}
		if ($ref)
			$t->nom = $ref;
		$u = $t->rne ();
		if (is_array ($t->arg))
			foreach ($t->arg as $k => $v)
				if ($v)
					$u .=
						($u == $t->rne () ? "?" : "&")
						."$k=$v";
		return $u;
	}
	function ajoute ($t, $mode = 'a')
	{
//dump($t, "$this->srv/$this->rep");
		if (!is_dir ("$this->srv/$this->rep"))
{
dump("$this->srv/$this->rep", 'CREE REP');
			mkdir ("$this->srv/$this->rep");
}
		$f = fopen ($this->rne(), $mode);
		fwrite ($f, $t);
		fclose ($f);
	}
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// REGENERATION DES FICHIERS DU SITE

// Exécuté par la commande SYNC. Remet en ordre les fichiers temporaires
function Action_sync ()
{
	global $niveau;
	sync_bin ();
	sync_site ();

	if ($niveau >= 9)
		print ("<SCRIPT language=Javascript type=text/javascript>"
			  ."window.location.replace('../_log/trace_sync.php');"
			  ."</SCRIPT>");
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// MENUS

class Menu // Menu d'édition de l'objet $id de la table $nom_table
{
	var $table, $nom_table, $item, $id, $def;

	function __construct ($nom_table, $id)
	{
		$this->table = table ($this->nom_table = $nom_table);
		$this->item  = is    ($this->table, $this->id = $id, array ());
		$this->def   = table ("definition-$nom_table");

//////////////////////////  Convertir table definition-.... => Nom -> Index
foreach ($this->def as $d)
if (isset ($d ['Nom']))
$this->def [$d ['Nom']] = $d;
////////////////////////// BUG

		global $site, $S_REQUEST_URI, $AP_retour;
		print ("<FORM action=$S_REQUEST_URI method=POST enctype=multipart/form-data>"
			  ."<TABLE>"
			  ."<INPUT type=hidden name=site value=$site>");
		if (isset ($AP_retour))
			print ("<INPUT type=hidden name=retour value=$AP_retour>");
	}

	function fin ()
	{
		print ("</TABLE></FORM>");
	}

	function boutons ()
	{
		print ("<TR><TD colspan=3><TABLE cellpadding=10><TR>"
			  ."<TD><INPUT type=submit value='Enregistrer et revenir' name=action/modif_data></TD>"
			  ."<TD><INPUT type=submit value='Enregistrer'            name=action/modif_data></TD>"
			  ."<TD><INPUT type=submit value='Annuler et revenir'     name=action/modif_data></TD>"
			  ."</TR></TABLE></TD></TR>");
	}

	function ligne ($nom_champs, $titre, $format = '', $msgerr = '', $init = '', $autorisation = 0)
	{
		global $niveau;
		if ($niveau >= $autorisation)
		{
			if ($titre)
				print ("<TR><TD align=right><P class=menu_form>$titre</P></TD><TD>");
			else
				print ("<TR><TD colspan=2>");

			if (!$format)
				$format = is ($this->def [$nom_champs],'Format');

			print (edit_champs ("new_data/" .$this->nom_table ."/" .$this->id ."/$nom_champs", $format, is ($this->item, $nom_champs, $init)) 
				  ."</TD><TD><DIV class=menu_erreur>$msgerr</DIV></TD></TR>");
		}
	}
}

function execute_liste_classe ()
{
	global $site;
	$r = "";
	foreach (array ("bin", $site) as $table)
	{
		$nf = "../$table/styles.css";
		if (is_file ($nf))
		{
			$f = fopen  ($nf, 'r');
			foreach (explode ('.', fread ($f, filesize ($nf))) as $style)
				if (!strncasecmp ($style, "Paragraphe_", strlen ("Paragraphe_")))
			{
				$s = explode (' ', $style);
				if (count ($s) > 1)
					$r .= substr ($s [0], strlen ("Paragraphe_")) ."<BR>"; 
			}
			fclose ($f);
		}
	}
	return $r;
}

function exemples_classe ()
{
	global $site;
	$r = "";
	foreach (array ("bin", $site) as $table)
	{
		$nf = "../$table/styles.css";
		if (is_file ($nf))
		{
			$f = fopen  ($nf, 'r');
			foreach (explode ('.', fread ($f, filesize ($nf))) as $style)
				if (!strncasecmp ($style, "Paragraphe_", strlen ("Paragraphe_")))
			{
				$s = explode (' ', $style);
				if (count ($s) > 1)
					$r .= "<P style='margin-top:0;margin-bottom:0' class=" .$s [0] .">" .substr ($s [0], strlen ("Paragraphe_")) ."</P>"; 
			}
			fclose ($f);
		}
	}
	return $r;
}

function edit_champs ($nom_champs, $format, $init = "")
{
// 20				20 caractères de large
// 20:5				5 lignes de 20 caractères
// Coche			Coche
// liste<BR>liste	Liste de choix
// fnc(a1,a2)		Appel à une fonction qui rends a1<BR>a2
// hidden			champs caché
// readonly			Lecture seule
// upload			Remontée de fichier

	global $site;

	if ($format == "") 
		$format = "20";
	else
		$format = execute ($format);

	$formats = explode (":", $format);

	$liste = explode ("<BR>", str_replace ("<BR><BR>", "<BR>", "<BR>" .$format));
	$formats = explode (":", $format);
	$checked = $init == "" ? "" : "checked";
	$init = str_replace ("<BR>", "\n", (string) $init);

	if (!strcasecmp ($formats [0], 'hidden')) // Champs caché
		return "<INPUT type=hidden name='$nom_champs' value='$init'>\n";

	if (!strcasecmp ($formats [0], 'readonly')) // Lecture
		return "<INPUT type=text name='$nom_champs' value='$init' style=background-color:#e0e0e0 size=" .is ($formats, 1, 60) ." readonly>\n";

	if (!strcasecmp ($formats [0], 'upload'))
		return image ($init, is ($formats, 2, 60))
			  ."<INPUT type=hidden name=MAX_FILE_SIZE value=3000000>\n"
//."<INPUT type=hidden name='$nom_champs' value=../$site"."_fich/>\n" // VOIR SAISIE IMAGE SEULE => EFFACE L'OBJET /////////////////////////////
			  ."<INPUT type=file name='$nom_champs' size=" .is ($formats, 1, 70) .">\n";
	
	if (!strcasecmp ($format, 'Coche')) // Liste déroulante
		return "<INPUT type=checkbox name='$nom_champs' size=$format value='ok' $checked>\n";
//?????			  ."<INPUT type=hidden name='$nom_champs' value=''>\n"

	if (ctype_digit ($format)) // Chaine de longueur donnée
		return "<INPUT type=text name='$nom_champs' size=$format value='$init'>\n";

	if (count ($formats) == 2 && // Plusieurs lignes déroulantes
			 ctype_digit ($formats [0] .$formats [1]))
		return "<TEXTAREA cols=" .$formats [0] ." rows=" .$formats [1] ." name='$nom_champs'>$init</TEXTAREA>\n";

	if (count ($liste) > 1) // Liste déroulante
	{
		$r = "<SELECT name='$nom_champs'>";
//		sort ($liste);
		foreach ($liste as $x => $choix)
			{
				$r .= "<OPTION value='" .$choix ."'";
				if ($init ==  $choix) $r .= " selected";
				$r .= ">" .$choix ."</OPTION>";
			}
		return $r ."</SELECT>";
	}
	else
		return "Format inconnu : $format";
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// IMAGES

function format (&$x, &$y, $f = "", $ratio = 1.333)
{
	global $A_l;
	if (!is_array ($f))
		$f = explode (":", $f);
	$x = $f [0];
	if (isset ($f [1]) && $f [1])
		$y = $f [1];
	else
		$y = $x; // Carré

	if (substr ($x, -1) == '%' && isset ($A_l ['x'])) // Cas des format en % de la fenetre
		$x = round ($A_l ['x'] * str_replace ('%', '', $x) / 100);

	if (substr ($y, -1) == '%' && isset ($A_l ['y'])) // Cas des format en % de la fenetre
		$y = round ($A_l ['y'] * str_replace ('%', '', $y) / 100);

//	if ($y == '*') $y = round ($x / $ratio);

	return "$x:$y";
}

function A_l () // Demande la largeur utile de la fenetre au navigateur. Rends l'argument $A_l
{
	global $A_l, $S_SCRIPT_NAME;
	if (!isset ($A_l ['x']) || !is_numeric ($A_l ['x'])) $A_l ['x'] = 1024;
	if (!isset ($A_l ['y']) || !is_numeric ($A_l ['y'])) $A_l ['y'] = 768;
	print ("<SCRIPT language=Javascript type=text/javascript>\n"
		  ."var largeur = 0, hauteur = 0;\n"
		  ."if (document.documentElement && document.documentElement.clientWidth) {\n"
		  ."  largeur = document.documentElement.clientWidth;\n"
		  ."  hauteur = document.documentElement.clientHeight;\n"
		  ."} else if (window.innerWidth) {\n"
		  ."  largeur = window.innerWidth;\n"
		  ."  hauteur = window.innerHeight;\n"
		  ."} else {\n"
		  ."  largeur = document.body.clientWidth;\n"
		  ."  hauteur = document.body.clientHeight;\n"
		  ."}\n"
		  ."largeur = largeur - " .(isset ($GLOBALS ['layout_largeur_sommaire']) ? (int) $GLOBALS ['layout_largeur_sommaire'] : 180) .";\n"
		  ."hauteur = hauteur - " .(isset ($GLOBALS ['layout_hauteur_banniere']) ? (int) $GLOBALS ['layout_hauteur_banniere'] : 60) .";\n"
		  ."if (largeur < 1) largeur = 1;\n"
		  ."if (hauteur < 1) hauteur = 1;\n"
		  ."</SCRIPT>");

	$urlargs = "";
	foreach ($_GET as $k => $a)
		if (substr ($k, 0, 2) == "l/")
			;
		else if (!$urlargs)
			$urlargs  = "?$k=$a";
		else
			$urlargs .= "&$k=$a";

	print ("<SCRIPT>");
	if (isset ($A_l))
		print ("if (" .is ($A_l, 'x') ." != largeur ||" // Pour redimentionnement si changement de taille
					  .is ($A_l, 'y') ." != hauteur)");
	print ("	window.location.replace ('$S_SCRIPT_NAME$urlargs&l/x=' + largeur + '&l/y=' + hauteur)");
	print ("</SCRIPT>");
}

class Image extends URL 
{
	var $nom_reel, $attribut, $lien, $iframe;

	function optim ($zone, $copier = true) // Retourne le format de l'image optimisée la plus grande possible dans cette zone
// zone :
//	100:50 : rectangle
//	100 : carré
//	50% : carré proportionnel à la largeur
//		: dimension d'orogine
	{
		if (!is_file ($this->rne ())) return;

		global $site, $self;

		format ($ix, $iy, getimagesize ($this->rne ()));
		if ($zone)
			format ($zx, $zy, $zone, $ix / $iy);
		else
			{$zx = $ix; $zy = $iy;
			}
		if ($ix <= $zx && $iy <= $zy)
		{
			$this->nom_reel = $this->rne ();
			return "$ix:$iy";
		}
		else // Si l'image du fichier ne tient pas dans la zone prescrite
		{
			static $tailles = array (1250, 1000, 800, 630, 500, 400, 316, 250, 200, 160, 125, 100, 80, 50, 25, 10, 1);
			foreach ($tailles as $t)
			{
				$tx = $ty = $t; // taille de l'image optimisée
				if ($ix >= $iy)	// Image horizontale ou carrée
					$ty = round ($tx / $ix * $iy);
				else			// Image verticale
					$tx = round ($ty / $iy * $ix);

				if ($tx <= $zx && $ty <= $zy) // Si l'image proposée tient dans la zone optimisée
				{
//					$this->nom_reel = "$this->srv/$site"."_tmp/$this->nom"."_$t.$this->ext"; // nom de l'image optimisée
//dump($this, 'this');
//dump($self, 'self');
//					// self pour respecter les fichiers dans des sous répertoires
//					$this->nom_reel = "$self->srv/$site"."_tmp/$this->nom"."_$t.$this->ext"; // nom de l'image optimisée
					$this->nom_reel = "../$site"."_tmp/$this->nom"."_$t.$this->ext"; // nom de l'image optimisée
//dump($this->nom_reel);
					if ($copier)
						jpg_copy ($this->rne (), $this->nom_reel, $tx);
					return "$tx:$ty";
	}	}	}	}

	function balise ($zone) // Génère la balise pour remplir la zone avec le fichier réel
	{
		format ($zx, $zy, $zone);
		if (!is_file ($this->rne ()))
			return $this->rne ();
		else
		if ($this->lien)
			return "<A $this->lien><IMG src=$this->nom_reel border=0 width=$zx height=$zy $this->attribut></A>";
		else
			return "<IMG border=0 src=$this->nom_reel width=$zx height=$zy $this->attribut>";
	}

	function affiche ($fx) // taille max de la fenetre d'affichage si # fichier
	{
		return $this->balise ($this->optim ($fx));
	}
}

function image ($nom_fich_img, $taille_aff = 0, $attribut = "")
{
	if ($nom_fich_img)
	{
		$im = new Image ($nom_fich_img);
		$im->attribut = $attribut;
		return $im->affiche ($taille_aff);
	}
}

// A INTEGRER DANS IMAGE ??
function jpg_copy ($source, $destination, $taille_x)
{
	if (is_file ($destination) &&
		filemtime ($source) > filemtime ($destination))
		unlink ($destination);		

	if (!is_file ($destination))
	{
		cree_rep ($destination);
		$size = getimagesize ($source);
		$hauteur = ($size && $size [0] > 0)
			? (int) round ($taille_x * $size [1] / $size [0])
			: 0;
		if (!$size || !$size [0] || !function_exists ('imagecreatefromjpeg'))
		{
			// GD absent ou image illisible : repli sur le fichier d'origine
			if (is_file ($source))
				copy ($source, $destination);
			return;
		}
		if ($taille_x > $size [0]) $taille_x = $size [0];
		if ($hauteur < 1) $hauteur = 1;
		$image_src = @imagecreatefromjpeg ($source);
		if (!$image_src)
		{
			copy ($source, $destination);
			return;
		}
		$image_dest = imagecreatetruecolor ((int) $taille_x, $hauteur); 
//		imageinterlace ($image_dest, 1);
		imagecopyresampled ($image_dest, $image_src, 0,0, 0,0, (int) $taille_x, $hauteur, (int) $size[0], (int) $size[1]);
		imagejpeg ($image_dest, $destination); 
		imagedestroy ($image_dest); 
		imagedestroy ($image_src);
	}
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FONCTIONS GENERALES PHP

function couleur ($y, $s, $t) // Luminance (0..1) / Saturation (0..min(y,1-y)) / Teinte (0..1)
{
	if ($s > min ($y, 1 - $y)) $s = min ($y, 1 - $y);
	$b = $s * cos (($t += 1/3) * 2 * M_PI) + $y;
	$r = $s * cos (($t += 1/3) * 2 * M_PI) + $y;
	$v = $s * cos (($t += 1/3) * 2 * M_PI) + $y;
	return "#" 
		.substr ("0" .dechex ($r * 200), -2)
		.substr ("0" .dechex ($v * 200), -2)
		.substr ("0" .dechex ($b * 255), -2);
}

function execute ($fonction) // execute ("function (arg1,arg2);")
{
	$expr = explode ("(", $fonction, 2);
	$nomf = "execute_" .str_replace (' ', "", $expr [0]);
	if (isset ($expr [1]))
		$args = explode (",", str_replace (")", "", str_replace (";", "", $expr [1])));
	else
		$args = array ();

	if (function_exists ($nomf))
		return $nomf ($args);
	else
		return $fonction;
}

function str_dernier ($chaine, $sep) // Rends un tableau [0] = début chaine [1] ce qui reste aprés le dernier $sep
{
	$nc = strrchr ($chaine, $sep);
	if ($nc)
//		return array (substr ($chaine, 0, -strlen ($nc)), substr ($nc, 1));
		return array (substr ($chaine, 0, -strlen ($nc)), strlen ($nc) > strlen ($sep) ? substr ($nc, strlen ($sep)) : "");
	else
		return array ($chaine, "");
}

function add_array_recursive (&$d, $s) // Ajoute de façon récursive les données du tableau
{
	if (is_array ($d) && is_array ($s))
	{
		foreach ($s as $k => $v)	
			add_array_recursive ($d [$k], $s [$k]);
	}
	else
	if (is_array ($s))
	{
		$sav_d = $d;
		foreach ($s as $k => $v)	
			add_array_recursive ($d [$k], $s [$k]);
		$d [] = $sav_d;
	}
	else
	if (is_array ($d))
		$d [] = $s;
	else
//	if (isset ($d))
//		$d .= $s;
//	else
		$d = $s;
}

function is ($table, $id, $defaut = "") // valeur dans une table, même si l'id n'existe pas
{
	if (is_array ($table) &&
		isset ($table [$id]))
		return $table [$id];
	else
		return $defaut;
}
function is2 ($table, $id1, $id2, $defaut = "") // valeur dans une table, même si l'id n'existe pas
{
	if (is_array ($table) &&
		isset ($table [$id1]))
		return is ($table [$id1], $id2, $defaut);
	else
		return $defaut;
}

function val ($prefixe, $id)
{
	$nval = $prefixe .$id;
	global $$nval;
	if (isset ($$nval))
		return $$nval;
	else
		return "";
}

class Repertoire
{
	var $r, $f, $u;

	function __construct ($racine) // Liste les répertoires et les fichiers sauf ceux commençant par .
	{
		$this->r =
		$this->f =
		$this->u = array ();
		if (is_dir ($racine) &&
			$dh = opendir ($racine)) 
			{
				while (($file = readdir ($dh)) !== false) 
					if ($file [0] == '.')
						;
					else
					if (is_dir ("$racine/$file"))
						$this->r [] = $file;
					else
					{
						$this->f [] = $file;
						$this->u [] = new URL ("$racine/$file");
					}
				closedir($dh);
			}
	}
}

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
				print ("[" .ord ($var [$i]) ."]");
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

function dumper ($nom)
{
	global $$nom;
	if (is_array ($nom))
		dump ($nom, "DUMP ARRAY");
	else
	if (!isset ($$nom))
		print ("DUMP \$$nom : INDEFINED<BR>");
	else
		dump ($$nom, "DUMP $nom");
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
//dump($data ['paragraphe'] ['19000000000004'], '19000000000004');

init_site ();

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
/*
Versions des PHP utilisés 01/09/2007
	1&1 : PHP Version 4.4.7
	Free : PHP Version 4.4.3-dev
	EasyPHP 2.0 : PHP Version 5.2.0
	EasyPHP 1.8 : 4.3.10
*/

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// A RETIRER QUAND OBSOLETE

function cree_rep ($nf) // Crée le(s) répertoire(s) qui contienent les fichier
{
	$nfs = explode ("/", $nf);
	$nrp = "..";
	for ($i = 1; $i < count ($nfs) - 1; $i++)
	{
		$nrp .= "/" .$nfs [$i];
		if (!is_dir ($nrp))
			mkdir ($nrp);
	}
}

function init_site ()
{
	global $data, $equivalence, $abreviation, $individu, $nb_photo;
//	$equivalence = is ($data, 'equivalence');
//	$abreviation = is ($data, 'abreviation');
	$individu    = is ($data, 'individu', array ());
	$nb_photo    = is ($data, 'nb_photo', 0);
}
/*
// $equivalence ['vicrou'] = 'vicrou88';
function equind ($abr) // Ajoute l'année
{
	global $equivalence;
	if (isset ($equivalence [$abr]))
		return $equivalence [$abr];
	else
		return $abr;
}

// $abreviation ['vicrou88'] = 'vicrou';
function abrind ($abr)
{
	global $abreviation;
	if (isset ($abreviation [$abr]))
		return $abreviation [$abr];
	else
		return $abr;
}
*/
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// REGERATION DES .HTACCESS
function sync_bin ()
{
	global $self;
	$erreurs = array (
		101 => "le serveur a changé de protocoles",
		202 => "requête achevée de manière asynchrone (TBS)",
		203 => "requête achevée de manière incomplète",
		204 => "aucune information à renvoyer",
		205 => "requête terminée mais formulaire vide",
		206 => "requête GET incomplète",
		300 => "le serveur ne peut pas déterminer le code de retour",
		301 => "document déplacé de façon permanente",
		302 => "document déplacé de façon temporaire",
		303 => "redirection avec nouvelle méthode d'accès",
		305 => "redirection vers un proxy spécifié par l'entête",
		307 => "HTTP/1.1",
		400 => "erreur de syntaxe dans l'adresse du document",
		401 => "pas d'autorisation d'accès au document",
		402 => "accès au document soumis au paiement",
		403 => "pas d'autorisation d'accès au serveur",
		404 => "la page demandée n'existe pas",
		405 => "méthode de requête du formulaire non autorisée",
		406 => "requête non acceptée par le serveur",
		407 => "autorisation du proxy nécessaire",
		408 => "temps d'accès à la page demandée expiré",
		409 => "l'utilisateur doit soumettre à nouveau avec plus d'infos",
		410 => "cette ressource n'est plus disponible",
		411 => "le serveur a refusé la requête car elle n'a pas de longueur",
		412 => "la précondition donnée dans la requête a échoué",
		413 => "l'entité de la requête était trop grande",
		414 => "l'URI de la requête était trop longue",
		415 => "type de média non géré",
		500 => "erreur interne du serveur",
		501 => "requête faite au serveur non supprimée",
		502 => "mauvaise passerelle d'accès",
		503 => "service non disponible",
		504 => "temps d'accès à la passerelle expiré",
		505 => "version HTTP non gérée",
		);

	$dir = "..";
	if (is_dir ($dir) &&
		$dh = opendir ($dir)) 
		{
			while (($file = readdir ($dh)) !== false) 
				if (is_dir ("$dir/$file") &&
					$file [0] != '.')
				{
					$ft = fopen ("$dir/$file/.htaccess", "w");
					if (substr ($file, -1, 1) == "_")
						fwrite ($ft, "Deny from all");
					else
						fwrite ($ft, "Options -Indexes");
					fclose ($ft);
				}
			closedir($dh);
		}
	if (isset ($self->srv))
	{
		$ft = fopen ("../.htaccess", "w");
		fwrite ($ft, "Options -Indexes\n");
		foreach ($erreurs as $k => $v)
			fwrite ($ft, "ErrorDocument $k $self->srv/bin/erreur.php\n");
		fclose ($ft);
	}
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
function a_full_cadre (
	$ref,
	$aff,
	$bulle = '',
	$cadre = false)
{
	if (is_array ($aff))
		$aff = $aff [$cadre];
	$titre = $bulle != '' ? ' title="' .str_replace ('"', '&quot;', $bulle) .'"' : '';
	return "<A$titre href=$ref>$aff</A>";
}

function doc_cle	// Ligne de commentaires associés à une clé d'un article
	($cle,			// Clé
	 $date = 0,		// Si > 0 : ajoute le delta avec la date de l'élément clé. Si < 0 : commentaire simplifié
	 $ref = '',		// Si on veut que tout le texte pointe sur un lien
	 $tit = '')		// Le titre
{
	global $individu, $niveau, $site, $self;
	$r = '';
	if (isset ($individu [$cle]))
	{
		static $nom_doc_saga = array (
			'arbre' => "l'arbre généalogique",
			'page'  => "l'album photo",
			'diapo' => "les photos haute définition",
			);
		$ind = $individu [$cle];
		$prenoms_nom = is ($ind, 'Prenoms') .' ' .is ($ind, 'Nom') .' ';

		if ($ref)
			$r .= "<A title=\"Voir $tit $prenoms_nom\""
				 ." href=$ref&cle=$cle"
				 .">". $prenoms_nom ."</A>";
		else
		if (isset ($nom_doc_saga [$self->nom]))
		{
			$prenoms = explode (' ', is ($ind, 'Prenoms'), 2);
			$r .= "<A title=\"Voir " .is ($nom_doc_saga, $self->nom) ." de $prenoms_nom\""
				 ." href=" .$self->appel ("&cle=$cle")
				 .">". $prenoms [0] ."</A>";

			if ($date >= 0) // Si < 0 : commentaire simplifié
				$r .= ' ' .is ($prenoms, 1);
			$r .= ' ' .is ($ind, 'Nom');
		}
		else
			$r .= $prenoms_nom;

		if (isset ($ind ['Fem']) &&
			isset ($ind ['Conjoint'] [0] ['Abr']))
		{
			$abrcj = $ind ['Conjoint'] [0] ['Abr'];
			if ($date >= 0)
				$r .= " (épouse " .$individu [$abrcj] ['Nom'] .') ';
			else
				$r .= " <A title='épouse " .$individu [$abrcj] ['Nom'] ."'>*</A>";
		}

		if (isset ($ind ['Dit@']))
			$r .= ' dit' .is ($ind, 'Fem') .' ' .$ind ['Dit@'];

		if ($date > 0 && isset ($ind ['joursJC']))
		{
			$i = new Date ($ind ['joursJC']);
			$d = new Date ($date);
			$r .= ' à ' .$d->ecart ($i);
		}

		foreach ($nom_doc_saga as $k => $v)
			if ($k == 'arbre' || isset ($ind ['Photo']))
		{
			$ref = $k == 'arbre' ? "../saga/arbre" : "../bin/$k";
			$r .= ' ' .a_full_cadre (
				 $self->appel ("&cle=$cle", $ref), 
				 "<IMG border=0 src=$ref.gif>", 
				 "Voir " .is ($nom_doc_saga, $k) ." de $prenoms_nom",
				 $k == 'diapo');
		}
		if ($niveau >= 9)
			$r .= "<FONT color=#ffffff size=2>$cle</FONT> ";
	}
	else
	if (ctype_digit ($cle [0]))
	{
		$date_photo = new Date ($cle);
		$r .= ' ' .$date_photo->le_a ();
	}
	else
		$r .= ' ' ."$cle ";
	return $r;
}


function sync_site ()
{
	$data = array ();

////// POUR CAUSE D'APPEL A PARTIR D'UN PROGRAMME
	global $trace_sync, $mois_uk3_no;

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// TRACE
	$trace_sync = date ("Y-m-d") ."	" .date ("H:i:s") ."	";
	if (isset ($user))				$trace_sync .= $user;							$trace_sync .="	";
	if (isset ($S_REMOTE_ADDR))		$trace_sync .= $S_REMOTE_ADDR;					$trace_sync .="	";
	if (isset ($S_REMOTE_ADDR))		$trace_sync .= gethostbyaddr ($S_REMOTE_ADDR);	$trace_sync .="<BR>\n";


///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// LECTURE DU FICHIER GED

	$hged = fopen ("../saga_/saga.ged", "r");
	$fged = fread ($hged, filesize ("../saga_/saga.ged"));
	fclose ($hged);

	// $gedind ['@I000@'] = array (individu);
	// $gedfam ['@F000@'] = array (famille);

	$gedind = array ();
	$gedfam = array ();
	$index = array ();
	$mk = null;
	foreach (explode ("\n", str_replace ("\r", "", $fged)) as $lged)
	{
		// Lecture des lignes du fichier. Creation de $gedind et $gedfam
		$tged = explode (' ', $lged, 3);
		if (isset ($tged [1]))
		{
			$index [$tged [0]] = $tged [1]; // Memorisation des index
			$tged2 = isset ($tged [2]) ? str_replace (" ,", "", $tged [2]) : ''; // Enlever les suites de , (pour les lieux)
			$INDI = &$gedind [$index [0]];
			$FAM  = &$gedfam [$index [0]];

			if (isset ($tged [2]))
			{
				switch ($tged [0])
				{
				case 0: 
					$type = trim ($tged [2]);
					if ($type !== '')
						$mk = &$$type;
					break;
				case 1:
					if ($tged [2])
					{
						if (!is_array ($mk)) $mk = array ();
						if (!isset ($mk [$index [1]]) || !is_array ($mk [$index [1]]))
							$mk [$index [1]] = isset ($mk [$index [1]]) ? array ($mk [$index [1]]) : array ();
						$mk [$index [1]] [] = $tged2;
					}
					break;
				case 2:
					if ($tged [2])
					{
						if (!is_array ($mk)) $mk = array ();
						if (!isset ($mk [$index [1]]) || !is_array ($mk [$index [1]]))
							$mk [$index [1]] = isset ($mk [$index [1]]) ? array ($mk [$index [1]]) : array ();
						$mk [$index [1]] [$index [2]] = $tged2;
					}
					if (isset ($mk [$index [1]]) && is_array ($mk [$index [1]]) &&
						(isset ($mk [$index [1]] ['DATE']) ||
						 isset ($mk [$index [1]] ['PLAC']) ||
						 isset ($mk [$index [1]] ['ADDR'])))
						$mk [$index [1]] ['Date'] = new Date ($mk [$index [1]]);
					break;
				case 3:
					if ($tged [2])
					{
						if (!is_array ($mk)) $mk = array ();
						if (!isset ($mk [$index [1]]) || !is_array ($mk [$index [1]]))
							$mk [$index [1]] = isset ($mk [$index [1]]) ? array ($mk [$index [1]]) : array ();
						if (!isset ($mk [$index [1]] [$index [2]]) || !is_array ($mk [$index [1]] [$index [2]]))
							$mk [$index [1]] [$index [2]] = isset ($mk [$index [1]] [$index [2]]) ? array ($mk [$index [1]] [$index [2]]) : array ();
						$mk [$index [1]] [$index [2]] [$index [3]] = $tged2;
					}
					break;
				case 4:
					if ($tged [2])
					{
						if (!is_array ($mk)) $mk = array ();
						if (!isset ($mk [$index [1]]) || !is_array ($mk [$index [1]]))
							$mk [$index [1]] = isset ($mk [$index [1]]) ? array ($mk [$index [1]]) : array ();
						if (!isset ($mk [$index [1]] [$index [2]]) || !is_array ($mk [$index [1]] [$index [2]]))
							$mk [$index [1]] [$index [2]] = isset ($mk [$index [1]] [$index [2]]) ? array ($mk [$index [1]] [$index [2]]) : array ();
						if (!isset ($mk [$index [1]] [$index [2]] [$index [3]]) || !is_array ($mk [$index [1]] [$index [2]] [$index [3]]))
							$mk [$index [1]] [$index [2]] [$index [3]] = isset ($mk [$index [1]] [$index [2]] [$index [3]]) ? array ($mk [$index [1]] [$index [2]] [$index [3]]) : array ();
						$mk [$index [1]] [$index [2]] [$index [3]] [$index [4]] = $tged2;
					}
					break;
				default:
					$trace_sync .= "Commande Gedcom > 2 : $lged<BR>\n";
				}
			}
		}
	}

	// Etablissement des tables de traduction des individus
/*	L'abreviation est composée (en minuscule) de :
	3 premières lettres du prénom
	3 premières lettres du nom
	le titre | la date de naissance | un numéro
*/
	// $gedabr ['@I000@'] = 'pppnnn00';
//	$purge = array (' ' => '', '_' => '', 'é' => 'e', 'è' => 'e', 'É' => 'e', 'Ê' => 'e', 'È' => 'e', 'î' => 'e');
	foreach ($gedind as $i => $ind)
	{
//		$a  = isset ($ind ['NAME'] ['GIVN']) ? substr (strtr (strtolower ($ind ['NAME'] ['GIVN']), $purge), 0, 3) : 'xxx';
//		$a .= isset ($ind ['NAME'] ['SURN']) ? substr (strtr (strtolower ($ind ['NAME'] ['SURN']), $purge), 0, 3) : 'xxx';
//	return strtr (purge_accents ($c, array (' ' => '', '_' => '');

		$a  = isset ($ind ['NAME'] ['GIVN']) ? substr (purge_accents (strtr ($ind ['NAME'] ['GIVN'], array (' ' => '', '_' => ''))), 0, 3) : 'xxx';
		$a .= isset ($ind ['NAME'] ['SURN']) ? substr (purge_accents (strtr ($ind ['NAME'] ['SURN'], array (' ' => '', '_' => ''))), 0, 3) : 'xxx';
//$trace_sync .= "$a<BR>\n";
		if (substr ($a, 0, 6) != 'xxxxxx')
		{
			if (isset ($ind ['BIRT'] ['Date'] ->an) &&
				$ind ['BIRT'] ['Date'] ->an)
				$a .= substr ($ind ['BIRT'] ['Date'] ->an, -2);
			else
			{
				$sans_age = 1;
				while (isset ($abrged [$a .$sans_age]))
					$sans_age++;
				$a .= $sans_age;
			}

			if (isset ($abrged [$a]))
				$trace_sync .= "Doublon nom, prénom et 2 derniers caractères année naissance : $i " .$abrged [$a] ." $a<BR>\n";
			else
				$abrged [$a] = $i;

			$gedabr [$i] = $a;
		}
	}

	/*
	'FAM-HUSB' => 'Mari',
	'FAM-WIFE' => 'Femme',
	'FAM-CHIL' => 'Enfant',
	'FAM-MARR' => 'Enfant',
	'FAM-MARR-PLAC' => 'Lieu mariage',
	'FAM-MARR-DATE' => 'Date mariage',
	'FAM-DIV-PLAC' => 'Lieu divorce',
	'FAM-DIV-DATE' => 'Date divorce',

		'FAMS' => 'Famille',
		'FAMC' => 'Ascendant',
		'TITL' => 'Dit',
		'NAME' => '', // Nom/Prenom
		'DEAT' => '',
		'BIRT-DATE' => 'Date naissance',
		'BIRT-PLAC' => 'Lieu naissance',
		'CHR-DATE'  => 'Date baptème',
		'CHR-PLAC'  => 'Lieu baptème',
		'DEAT-DATE' => 'Date mort',
		'DEAT-PLAC' => 'Lieu mort',
		'RESI-ADDR' => 'Résidence',
	*/

	$chpgedcom = array (
		'_CHV' => '',
		'_DCT' => '',
		'SIGN' => '',
		'CHAN' => '', // Derniere modification de la fiche
		'_IMG' => '',
		'OCCU' => 'Profession',
//		'RESI' => 'Réside',
	);


	// Traduction des individus / Recherche des liens de parentés
	// $data ['individu'] ['pppnnn00'] = array (individu);
	foreach ($gedind as $g => $gi)
		if (isset ($gedabr [$g]))
		{
			$i = &$data ['individu'] [$gedabr [$g]];
			foreach ($gi as $par => $v)
				switch ($par)
				{
					case 'SEX':
						$i ['Fem'] = is ($v, 0) == 'F' ? 'e' : '';
						break;
					case 'NAME':
						$i ['Nom'] = is ($v, 'SURN');
						$i ['Prenoms'] = is ($v, 'GIVN');
						$pnms = explode (' ', $i ['Prenoms']);
						$i ['Prenom'] = $pnms [0];
						break;
					case 'TITL':
						$i ['Dit@'] = $v [0];
						break;
					case 'BIRT':
						if (isset ($v ['Date']))
						{
							$i ['Né@'] = $v ['Date'] -> le_a ();
							$i ['joursJC'] = $v ['Date'] -> joursJC ();
						}
						break;
					case 'CHR':
						if (isset ($v ['Date']))
							$i ['Baptisé@'] = $v ['Date'] -> le_a (is2 ($gi, 'BIRT', 'Date', 0));
						break;
					case 'DEAT':
						if (isset ($v ['Date']))
							$i ['Décédé@'] = $v ['Date'] -> le_a (is2 ($gi, 'BIRT', 'Date', 0));
						break;
					case 'RESI':
						if (isset ($v ['Date']))
							$i ['Réside'] = $v ['Date'] -> le_a ();
						break;
					case 'BURI':
						if (isset ($v ['Date']))
							$i ['Inhumé'] = $v ['Date'] -> le_a ();
						break;
					case 'FAMS': // Famille
						foreach ($v as $kv => $vv)
							if (isset ($vv) && isset ($gedfam [$vv]))
								foreach ($gedfam [$vv] as $kf => $vf)
									switch ($kf)
									{
										case 'HUSB':
										case 'WIFE':
											foreach ($vf as $vfs)
											if ($vfs != $g &&
												isset ($gedabr [$vfs]))
												$i ['Conjoint'] [$kv] ['Abr'] = $gedabr [$vfs];
											break;
										case 'MARR':
											if (isset ($vf ['Date']))
												$i ['Conjoint'] [$kv] ['Marié@'] = $vf ['Date'] -> le_a (is2 ($gi, 'BIRT', 'Date', 0));
											break;
										case 'DIV':
											if (isset ($vf ['Date']))
												$i ['Conjoint'] [$kv] ['Divorcé@'] = $vf ['Date'] -> le_a (is2 ($gi, 'BIRT', 'Date', 0));
											break;
										case 'CHIL':
											foreach ($vf as $enfant)
												if (isset ($gedabr [$enfant]))
													$i ['Enfant'] [] = $gedabr [$enfant];
											break;
										default:
											$trace_sync .= "GEDCOM commande FAMILLE incunnue : " .$i ['Prenoms'] .' ' .$i ['Nom'] ." $kf $vf<BR>\n";
									}
						break;
					case 'FAMC': // Ascendants
						if (isset ($v [0]) &&
							isset ($gedfam [$v [0]]))
						{
							if (isset ($gedfam [$v [0]] ['HUSB']))
								$i ['Pere'] = is ($gedabr, is ($gedfam [$v [0]] ['HUSB'], 0));
							if (isset ($gedfam [$v [0]] ['WIFE']))
								$i ['Mere'] = is ($gedabr, is ($gedfam [$v [0]] ['WIFE'], 0));
						}
						break;
					default:
						$partrad = strtr ($par, $chpgedcom);
						if ($partrad && is_array ($v))
							foreach ($v as $vs)
							{
								if (is_array ($vs) || is_object ($vs))
									continue;
								if (!isset ($i [$partrad]))
									$i [$partrad] = "$vs";
								else
									$i [$partrad] .= " $vs";
							}
						if (!isset ($chpgedcom [$par]))
						{
							$vs_trace = (isset ($vs) && !is_array ($vs) && !is_object ($vs)) ? $vs : '';
							$trace_sync .= "GEDCOM commande inconnue : " .is ($i, 'Prenoms') .' ' .is ($i, 'Nom') ." $g $par $vs_trace<BR>\n";
						}
				}
		}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// Extraction des fichiers des répertoires ../saga_fich_*
// des fichiers id_cle1_cle2_cle3.jpg

/////////// A REINTEGRER AVEC UN EDITEUR : Modif de la cle
$cle_fich = array (
	'cfman01cf' => 'helsub43_genrou23_jeasub19_piesub45_elirou26_sermar86_vicrou88_marjul90_'
				  .'assis_adrsig16_dansig41_cecmar1_jacsig40_jacrou20_marrou18_brusig44',
	'cfviv01cf' => 'piesub45_margal46_pasmab59_marmab87_jeasub19_flocal58_phisub47_carcat68_simmab88_'
				  .'lousub02_olisub85_pausub73_frasub83_brisub60_gabmab93_huglar88_guylar1_vinepi68_isasub58_'
				  .'assis_camsub86_pauepi97_grelar92_jeasub04_karges77_sopmab95_gaular97_genrou23',
	'cfviv02cf' => 'pasmab59_piesub45_frasub83_phisub47_beaepi72_vinepi68_'
				  .'Assis_genrou23_jeasub19_margal46_'
				  .'gauche_a_droite_brisub60_helsub43_carcat68_valcot02_camsub86_beaepi72_marmab87_vivcot03_olisub85_ricepi40_'
				  .'marsub05_valtop75_flocal58_jeasub72_jeasub04_lousub02_karges77_pausub73',
	'cfber01cf' => 'RANG1_brusig44_dansig41_piesub45_marrou46_jacsig40_'
				  .'RANG2_adrsig16_jeasub19_remcav58_raycav24_jacrou20_phisub47_jacrou49_'
				  .'RANG3_domcav54_elirou26_genrou23_vicrou88_marjul90_marrou18_cecmar1_'
				  .'RANG4_bercav59_brisub60_jearou59_catcav58_mansig60_isasub58',
);

	global $equivalence, $abreviation, $individu, $site, $site_, $mois_no_francais;
	$individu = $data ['individu'];

	$nb_photo = 0;
	$rrac = "../$site"."_fich";
	$rr = new Repertoire ($rrac); // Répertoire racine
	foreach ($rr->r as $srep)
	{
		$sr = new Repertoire ("$rrac/$srep");
		foreach ($sr->f as $sfile)
		{
			$ufile = new URL ("$rrac/$srep/$sfile");
			$cle = explode ('_', $ufile->nom);
			$date_photo = new Date ($cle [0]);
			$id = $date_photo->aaaammjjhhmmss ();
			if (stristr ($ufile->ext, 'jpg'))
			{
				// Détection et trace des doublons
				if (isset ($log_fichiers [$id]))
					$trace_sync .= "Doublon<BR>\n\t" .$log_fichiers [$id] ."<BR>\n\t" .$ufile->rne () ."<BR>\n";
				$log_fichiers [$id] = $ufile->rne ();
				$nb_photo++;

				$an = substr ($ufile->nom, 0, 4);
				$mois = (int) substr ($ufile->nom, 4, 2);
				$jour = (int) substr ($ufile->nom, 6, 2);
				$texte = '';
				if (strlen ($an) && ($an [0] == '1' || $an [0] == '2'))
				{
					$texte = $date_photo->le_a () .'<BR>';
					$nom_fich = explode ("_", strtr ($ufile->nom, $cle_fich), 2);
					if (isset ($nom_fich [1]))
						foreach (explode ('_', $nom_fich [1]) as $k)
							if (isset ($data ['individu'] [$k]))
/////// A GARDER !!!!!!!
$data ['individu'] [$k] ['Photo'] = true;
/////// A GARDER !!!!!!!
				}
				$data ['paragraphe'] [$id] ['Image'			 ] = $ufile->rne();
				$data ['paragraphe'] [$id] ['Cle'			 ] = strtr ($ufile->nom, $cle_fich);
				$data ['paragraphe'] [$id] ['Taille'		 ] = '35%';
			}
		}
	}
	$data ['nb_photo'] = $nb_photo;

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// RECUPERATION DES COMMENTAIRES DE SAGA 1
	$commentaire = array ();
	include ("../saga_/commentaire.php");

	foreach ($commentaire as $c => $v)
		if (ctype_digit ($c [0]))
	{
		$o = ord ($c[4]) - ord('a');
		$k = substr ($c, 0, 4) .substr ("000000$o", -6) ."0000";
		$data ['paragraphe'] [$k] ['Texte'] =
			isset ($data ['paragraphe'] [$k] ['Texte']) 
			? $data ['paragraphe'] [$k] ['Texte'] .$v
			: $v;
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// VERIFICATION DE POINTAGE SUR TROMBI
	$rr = new Repertoire ("../saga_trombi");
	foreach ($rr->f as $rfile)
	{
		$f = new URL ($rfile);
		if ($f->ext == 'jpg' &&
			ctype_alpha (substr ($f->nom, 0, 6)) &&
			ctype_digit (substr ($f->nom, 6)) &&
			!isset ($data ['individu'] [$f->nom]))
				$trace_sync .= "Le fichier ../saga_trombi/$rfile n'est pas utilisé<BR>\n";
	}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// VERIFICATION D'EXISTANCE DES CLES DES FICHIERS

	foreach ($data ['paragraphe'] as $i)
		if (isset ($i ['Cle']))
			foreach (explode ('_', $i ['Cle']) as $k)
				if (ctype_alpha (substr ($k, 0, 6)) &&
					ctype_digit (substr ($k, 6)) &&
					!isset ($data ['individu'] [$k]))
						$trace_sync .= "La clé $k du fichier " .$i ['Image'] ." n'est pas connue<BR>\n";

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// LECTURE DES DONNEES

	$sav_data = $data;
	$data = array ();
	include ("../bin_/data.php");
	add_array_recursive ($sav_data, $data);

	$data = array ();
	include ("../$site_/data.php");
	add_array_recursive ($sav_data, $data);

	$data = $sav_data;

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// ECRITURE DES RESULTATS DANS DATA.PHP

	$fd = new URL ("../$site"."_tmp/data.php");
	$fd->ajoute (
		 "<?PHP  // " .date ("jMy G:i:s") ."\r\n"
		."\$data = " .str_replace ("\n", "\r\n\t", var_export (purge_ligne_vide ($data), true)) .";\r\n"
		."?>\r\n",
		'w');

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// TRACE
	$f = new URL ("../_log/trace_sync.php");
	$f-> ajoute ($trace_sync, 'w');

// FIN DE SITE_SYNC
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
//  $equivalence ['vicrou'] = 'vicrou88';
function equind ($abr) // Ajoute l'année
{
		return $abr;
}

// $abreviation ['vicrou88'] = 'vicrou';
function abrind ($abr)
{
	return $abr;
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
// OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK OK  //
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
class Date 
{
	var $an, $mois, $jour, $heure, $minute, $seconde, $environ, $lieu;

	function __construct ($d)
	{
		global $trace_sync, $mois_uk3_no, $mois_nb_jours;
		$an = $mois = $jour = $heure = $minute = $seconde = $lieu = ''; $environ = true;

		if (is_array ($d)) // cas GEDCOM
		{
			$this->lieu = is ($d, 'PLAC') .is ($d, 'ADDR');
			$d = is ($d, 'DATE');
		}
		$d = (string) $d;

		if (substr ($d , -1) == '-') // ENVIRON : 123456-
		{
			$this->environ = 'Environ';
			$d = substr($d, 0, -1);
		}
		$ds = explode (' ', $d, 2); // ENVIRON GEDCOM : ABT date
		if ($ds [0] == 'ABT' && isset ($ds [1])) // Environ
		{
			$this->environ = 'Environ';
			$d = $ds [1];
		}
		else
		if ($ds [0] == 'BEF' && isset ($ds [1])) // Avant
		{
			$this->environ = 'Avant';
			$d = $ds [1];
		}

		$ds = explode (' ', $d);
		if (400000 < $d && $d < 800000) // cas de JourJC
		{
			$this->an = floor ($d / 365);
			$d -= $this->an * 365;
			$m = 1;
			foreach ($mois_nb_jours as $m => $nbjm)
				if ($d > $nbjm)
					$this->mois = $m;
			$this->jour = $d - (isset ($mois_nb_jours [$m]) ? $mois_nb_jours [$m] : 0);
		}
		else
			switch (count ($ds))
			{
				case 1: // Format aaaammjjhhmmss
					if (substr ($d,  0, 4)) $this->an      = (int) substr ($d,  0, 4);
					if (substr ($d,  4, 2)) $this->mois    = (int) substr ($d,  4, 2);
					if (substr ($d,  6, 2)) $this->jour    = (int) substr ($d,  6, 2);
					if (substr ($d,  8, 2)) $this->heure   = (int) substr ($d,  8, 2);
					if (substr ($d, 10, 2)) $this->minute  = (int) substr ($d, 10, 2);
					if (substr ($d, 12, 2)) $this->seconde = (int) substr ($d, 12, 2);
					break;
				case 2: // Format JUN 1888
					$this->mois = isset ($mois_uk3_no [$ds [0]]) ? $mois_uk3_no [$ds [0]] : 0;
					$this->an   = (int) $ds [1];
					break;
				case 3: // Format 01 JUN 1888
					$this->jour = (int) $ds [0];
					$this->mois = isset ($mois_uk3_no [$ds [1]]) ? $mois_uk3_no [$ds [1]] : 0;
					$this->an   = (int) $ds [2];
					break;
				default:
					$trace_sync .= "GEDCOM $d => plus de 4 champs<BR>\n";
			}
	}

	function le_a ($ref = NULL)
	{
		global $mois_no_francais;
		if ($this->an < 1500 || 2500 < $this->an)
			$r = '';
		else
		{
			if ($this->jour)
				switch ($this->environ)
				{
					case 'Avant':
						$r = "avant le $this->jour";
						break;
					case 'Environ':
						$r = "aux environs du $this->jour";
						break;
					default:
						$r = "le $this->jour";
				}
			else
				switch ($this->environ)
				{
					case 'Avant':
						$r = "avant";
						break;
					case 'Environ':
						$r = "aux environs de";
						break;
					default:
						$r = "en";
				}
			if ($this->jour == 1)
				$r .= '&acute;';
			$r .= ' ' .strtr ((string) $this->mois, $mois_no_francais) .' '
			   .  substr ("0000$this->an", -4);
		}
		if ($ref)
			$r .= ' à ' .$this->ecart ($ref);
		if ($this->lieu)
			$r .= ' à ' .$this->lieu;
		if (substr ($r, -2) == ', ') $r = substr ($r, 0, -2);
		return $r;
	}

	function ecart ($ref) // Entre une date de départ et la date donnée.
	{
		$jours = $this->joursJC () - $ref->joursJC ();
		$mois = floor ($jours / 365 * 12);
		$ans  = floor ($jours / 365);
		$r = '';
		if ($this->environ || $ref->environ)
			$r .= 'environ ';
		if ($ans > 1)
			$r .= "$ans ans";
		else
		if ($ans == 1)
			$r .= "1 an";
		else
		if ($mois > 0)
			$r .= "$mois mois";
		else
		if ($jours > 1)
			$r .= "$jours jours" .$this->joursJC ();
		return $r;
	}

	function joursJC () // Nombre de secondes depuis JC
	{
		global $mois_nb_jours;
		return 365 * $this->an + is ($mois_nb_jours, $this->mois, 0) + $this->jour;
	}

	function aaaammjjhhmmss ()
	{
		return
			 substr ("0000$this->an",      -4)
			.substr (  "00$this->mois",    -2)
			.substr (  "00$this->jour",    -2)
			.substr (  "00$this->heure",   -2)
			.substr (  "00$this->minute",  -2)
			.substr (  "00$this->seconde", -2);
	}
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
//  OK SAGA OK SAGA OK SAGA OK SAGA OK SAGA OK SAGA OK SAGA OK SAGA OK SAGA OK SAGA OK SAGA OK SAGA OK SAGA  //
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////////

?>