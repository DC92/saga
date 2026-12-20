<?PHP  // 1Dec07 18:13:08
$data ['definition-definition'] = array (
	  1 => 
	  array (
	    'Nom' => 'Nom',
	  ),
	  2 => 
	  array (
	    'Commentaire' => 'largeur<BR>largeur:hauteur<BR>val1|val2|...<BR>Coche<BR>Hidden<BR>Upload<BR>Readonly',
	    'Format' => '20:4',
	    'Nom' => 'Format',
	  ),
	  3 => 
	  array (
	    'Format' => '40:3',
	    'Nom' => 'Commentaire',
	  ),
	);
$data ['definition-niveau'] = array (
	  1 => 
	  array (
	    'Nom' => 'Ordre',
	  ),
	  2 => 
	  array (
	    'Nom' => 'Nom',
	  ),
	  3 => 
	  array (
	    'Format' => '100',
	    'Nom' => 'Commentaire',
	  ),
	);
$data ['definition-paragraphe'] = array (
	  11 => 
	  array (
	    'Format' => '30:5',
	    'Nom' => 'Texte',
	  ),
	  20 => 
	  array (
	    'Commentaire' => 'Liste de mots clés séparés par des espaces',
	    'Nom' => 'Cle',
	  ),
	  12 => 
	  array (
	    'Format' => 'Upload:30',
	    'Nom' => 'Image',
	  ),
	  13 => 
	  array (
	    'Format' => '5',
	    'Nom' => 'Taille',
	  ),
	  14 => 
	  array (
	    'Nom' => 'Titre',
	  ),
	  15 => 
	  array (
	    'Commentaire' => 'Position du paragraphe<BR>par rapport<BR>au précédent',
	    'Format' => 'Suite texte<BR>Aligné à droite<BR>Aligné en dessous<BR>Nouveau paragraphe<BR>Page suivante',
	    'Nom' => 'Pospar',
	  ),
	  16 => 
	  array (
	    'Commentaire' => 'Position de l´image <BR>par rapport<BR>au texte',
	    'Format' => 'Gauche<BR>Droite<BR>Haut<BR>Bas',
	    'Nom' => 'Posimg',
	  ),
	  17 => 
	  array (
	    'Commentaire' => 'Position<BR>verticale<BR>dans la case',
	    'Format' => 'Haut<BR>Milieu<BR>Bas',
	    'Nom' => 'Posver',
	  ),
	  18 => 
	  array (
	    'Format' => 'liste_classe()',
	    'Nom' => 'Classe',
	  ),
	  19 => 
	  array (
	    'Commentaire' => 'Celui qui<BR>à créé',
	    'Format' => '7',
	    'Nom' => 'Createur',
	  ),
	);
$data ['definition-sommaire'] = array (
	  4 => 
	  array (
	    'Commentaire' => '../bin/page.php?site=toto&cle=cle<BR>../bin/diapo.php?site=toto&cle=cle',
	    'Format' => '40',
	    'Nom' => 'Lien',
	  ),
	  3 => 
	  array (
	    'Commentaire' => 'Infobulle',
	    'Format' => '40',
	    'Nom' => 'Commentaire',
	  ),
	  2 => 
	  array (
	    'Nom' => 'Titre',
	  ),
	  5 => 
	  array (
	    'Format' => 'Cadre<BR>Fenetre<BR>Nouvelle',
	    'Nom' => 'Fenetre',
	  ),
	);
$data ['definition-user'] = array (
	  1 => 
	  array (
	    'Format' => '10',
	    'Nom' => 'Ident',
	  ),
	  2 => 
	  array (
	    'Format' => '10',
	    'Nom' => 'Mdp',
	  ),
	  4 => 
	  array (
	    'Format' => '30',
	    'Nom' => 'Mail',
	  ),
	  3 => 
	  array (
	    'Format' => '2',
	    'Nom' => 'Niveau',
	  ),
	  5 => 
	  array (
	    'Commentaire' => 'Prénom Nom',
	    'Format' => '30',
	    'Nom' => 'Nom',
	  ),
	  6 => 
	  array (
	    'Commentaire' => 'n° rue Code postal VILLE',
	    'Format' => '50',
	    'Nom' => 'Adresse',
	  ),
	  7 => 
	  array (
	    'Commentaire' => 'Site web perso',
	    'Nom' => 'Web',
	  ),
	);
$data ['niveau'] = array (
	  0 => 
	  array (
	    'Nom' => 'Visiteur',
	    'Ordre' => '0',
	  ),
	  8 => 
	  array (
	    'Commentaire' => 'Pour avoir le droit de détruire et d&acute;éditer la présentation',
	    'Nom' => 'Modérateur',
	    'Ordre' => '8',
	  ),
	  9 => 
	  array (
	    'Commentaire' => 'Tous les droits, en particulier les tables',
	    'Nom' => 'Administrateur',
	    'Ordre' => '9',
	  ),
	  5 => 
	  array (
	    'Commentaire' => 'Pour avoir le droit de poster et éditer des commentaires',
	    'Nom' => 'Utilisateur',
	    'Ordre' => '5',
	  ),
	);
$data ['user'] = array (
	  2007000001 => 
	  array (
	    'Ident' => 'guest',
	    'Niveau' => '0',
	    'Nom' => 'Visiteur',
	  ),
	  2007000002 => 
	  array (
	    'Adresse' => '24 rue du Coteau 92370 Chaville',
	    'Ident' => 'dominique',
	    'Mail' => 'dominique@cavailhez.fr',
	    'Web' => 'http://cavailhez.fr/',
	    'Mdp' => '140754',
	    'Niveau' => '9',
	    'Nom' => 'Dominique Cavailhez',
	  ),
	  '20071021215922' => 
	  array (
	    'Ident' => 'cavailhez',
	    'Mdp' => '140754',
	    'Niveau' => '5',
	    'Nom' => 'Dominique Cavailhez',
	  ),
	  '20071021220109' => 
	  array (
	    'Ident' => 'moderateur',
	    'Mdp' => '140754',
	    'Niveau' => '8',
	    'Nom' => 'Dominique Cavailhez',
	  ),
	);
$data ['definition-carte'] = array (
	  '20080129195245' => 
	  array (
	    'Commentaire' => 'Nom du point',
	    'Nom' => 'Nom',
	  ),
	  '20080129195335' => 
	  array (
	    'Commentaire' => 'Latitude et Longitude',
	    'Nom' => 'LatLong',
	  ),
	  '20080129195405' => 
	  array (
	    'Nom' => 'Lien',
	  ),
	);
?>
