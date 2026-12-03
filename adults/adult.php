<?php
require_once("../functions/page_helper.php");
$rootPath = "..";
$funcpath = "$rootPath/functions";
$page = new PhPage($rootPath);

require_once("shared.php");

// debug
//$page->htmlHelper->init();
//$page->logger->levelUp(6);

$page->bobbyTable->init();
//$userIsAdmin = $page->loginHelper->userIsAdmin();

$body = "";


$body = $page->bodyBuilder->goHome(NULL, "..");
// Set title and hot booty
$body .= $page->htmlHelper->setTitle("Devenir adulte");  // before HotBooty
$page->htmlHelper->hotBooty();


$body .= instagramSources(
    array(
        "corehealthway",
        "gege_en_vadrouille",
        "information.bienetre",
        "intimit_eve",
        "visionentrepreneuriale",
    )
);


$body .= "<p>Quand on n'arrive pas &agrave; dormir, on peut cligner des yeux lentement toutes les 3 secondes pendant 1 minute.\n";
$body .= "En ralentissant volontairement les clignements, cela envoie au cerveau un signal d'apaisement.\n";
$body .= "Il comprend que l'on est pr&ecirc;t &agrave; s'endormir.\n";
$body .= "</p>\n";  // information.bienetre

$body .= "<p>En cas d'anxi&eacute;t&eacute;, pose ta main sur ton coeur et fais de longues et profondes respirations pendant 1 minute.\n";
$body .= "La respiration lente active le syst&egrave;me nerveux parasympatique et calme le rythme cardiaque.\n";
$body .= "La main sur le coeur amplifie l'effet en r&eacute;duisant le cortisol (???).\n";
$body .= "</p>\n";  // information.bienetre

$body .= "<p>Si le matin tu te sens un peu mou, brosse-toi les dents avec l'autre main.\n";
$body .= "Faire une t&acirc;che habituelle avec la main non-dominante force le cerveau &agrave; sortir du pilote automatique et demande plus de concentration.\n";
$body .= "</p>\n";  // information.bienetre

$body .= "<p>Quand le nez est bouch&eacute;, poser un gla&ccedil;on contre le palais et le tenir avec la langue pendant 30 secondes.\n";
$body .= "Le nez bouch&eacute; est caus&eacute; par des vaisseaux sanguins enflamm&eacute;s.\n";
$body .= "Le froid provoque une contraction des vaisseaux sanguins et lib&egrave;re le passage.\n";
$body .= "</p>\n";  // information.bienetre

//$body .= "<p>Si tu es nerveux, pince ton nez, ferme ta bouche et essaie doucement d'expirer pendant 10s.\n";
//$body .= "Cette technique stimule le nerf vague et coupe la r&eacute;ponse 'fight or flight'.\n";
//$body .= "</p>\n";  // information.bienetre

$body .= "<p>Si tu n'as pas d'&eacute;nergie, plonge ton visage dans une bassine d'eau froide pendant 30s.\n";
$body .= "Le froid active le r&eacute;flexe mammalien de plong&eacute;e et stimule le nerf vague.\n";
$body .= "Le flux sanguin se redirige vers le cerveau et le coeur, et le niveau d'alerte monte.\n";
$body .= "</p>\n";  // information.bienetre

$body .= "<p>Un bon rythme de journ&eacute;e consiste &agrave; travailler t&ocirc;t le matin,\n";
$body .= "se reposer pendant les heures chaudes, et travailler en fin d'apr&egrave;s-midi.\n";
$body .= "Cela est d'autant plus important en p&eacute;riode de canicule.\n";
$body .= "</p>\n";  // gege_en_vadrouille

$body .= "<p>Passer un gla&ccedil;on sur la peau et imm&eacute;diatement souffler de l'air chaud au m&ecirc;me endroit fait un choc thermique qui sature le syst&egrave;me nerveux.\n";
$body .= "Le cerveau bug instantan&eacute;ment, arr&ecirc;te de cogiter et se reconnecte au corps &agrave; 100%.\n";
$body .= "Cette technique peut aussi s'utiliser au lit &agrave; deux pour l&acirc;cher prise.\n";
$body .= "</p>\n";  // intimit_eve

$body .= "<p>Tirer la langue 40s aide &agrave; diminuer les tensions dans la nuque.\n";
$body .= "La langue est connect&eacute;e &agrave; l'os hyo&iuml;de o&ugrave; sont ancr&eacute;es les principaux muscles responsables des tensions dans la nuque.\n";
$body .= "Tirer la langue le plus loin possible cr&eacute;e une distraction m&eacute;canique\n";
$body .= "qui force les muscles &agrave; s'allonger et d&eacute;compresser le canal du nerf vague.\n";
$body .= "La dur&eacute;e est importante: moins de 30s, les muscles se remettent dans la m&ecirc;me tension qu'avant.\n";
$body .= "A partir de 40s, les muscles se recalibrent &agrave; la tension (plus basse).\n";
$body .= "Il est important d'&ecirc;tre dans une position o&ugrave; on peut d&eacute;tendre ses &eacute;paules pour faire &ccedil;a.\n";
$body .= "On ouvre grand la bouche et tire la langue le plus loin possible tout en respirant par le nez.\n";
$body .= "Id&eacute;aelement on le fait 3 fois de suite avec des pauses de 60s entre deux.\n";
$body .= "Le matin est mieux car on est avant les tensions du jour, mais on peut aussi le faire le soir avant d'aller au lit.\n";
$body .= "</p>\n";  // corehealthway

$body .= "<p>Technique des 5s:\n";
$body .= "Au moment o&ugrave; l'on pense &agrave; faire quelque chose de productif,\n";
$body .= "fais un compte &agrave; rebours de 5s et bouge ton corps.\n";
$body .= "Cela va interrompre la boucle d'h&eacute;sitation du cerveau avant que le doute ne s'installe.\n";
$body .= "On peut utiliser cette technique pour sortir du lit, passer un appel important, commencer un entra&icirc;nement...\n";
$body .= "</p>\n";  // visionentrepreneuriale

$body .= "<p>Technique de Feynman pour apprendre:\n";
$body .= "Pour quelque chose que tu es en train d'apprendre,\n";
$body .= "&eacute;cris une explication comme si tu l'enseignais &agrave; un enfant de 12 ans sans utiliser de jargon.\n";
$body .= "L&agrave; o&ugrave; tu bloques se trouvent les lacunes &agrave; revoir.\n";
$body .= "</p>\n";  // visionentrepreneuriale

$body .= "<p>Matrice de Eisenhower pour prioriser:\n";
$body .= "Pour savoir quelles sont les t&acirc;ches prioritaires,\n";
$body .= "on peut dessiner une grille de 2x2.\n";
$body .= "Les colonnes sont \"urgent\" et \"pas urgent\",\n";
$body .= "les lignes sont \"important\" et \"pas important\".\n";
$body .= "Apr&egrave;s avoir r&eacute;parti toutes les t&acirc;ches dans la grille,\n";
$body .= "on &eacute;limine le non-urgent non-important,\n";
$body .= "on d&eacute;l&egrave;gue l'urgent non-important,\n";
$body .= "on planifie le non-urgent important,\n";
$body .= "et on fait l'urgent important.\n";
$body .= "</p>\n";  // visionentrepreneuriale

$body .= "<p>La r&egrave;gle des 2min:\n";
$body .= "Quand une nouvelle t&acirc;che appara&icirc;t (r&eacute;pondre &agrave; un mail, remplir un document...),\n";
$body .= "on se demande: \"est-ce que cela prend moins de 2min?\"\n";
$body .= "Si oui, on le fait tout de suite plut&ocirc;t que de l'ajouter sur une to-do liste,\n";
$body .= "cela &eacute;vite aux petites t&acirc;ches de s'accumuler dans un d&eacute;sordre mental.\n";
$body .= "</p>\n";  // visionentrepreneuriale

$body .= "La technique pomodoro:\n";
$body .= "Pour travailler longtemps sur une t&acirc;che, on met un minuteur de 25min et on enl&egrave;ve les sources de distractions.\n";
$body .= "Quand le minuteur sonne, on fait 5min de pause en bougeant son corps et en buvant.\n";
$body .= "Apr&egrave;s 4 cycles, on fait une pause plus longue, au moins 20min, mais maximum 30min.\n";
$body .= "</p>\n";  // visionentrepreneuriale

$body .= "<p>R&eacute;cup&eacute;ration active:\n";
$body .= "Apr&egrave;s avoir lu un chapitre ou particip&eacute; &agrave; une r&eacute;union,\n";
$body .= "&eacute;cris tout ce dont tu te souviens, et revois ce que tu as laiss&eacute; de c&ocirc;t&eacute;.\n";
$body .= "</p>\n";  // visionentrepreneuriale

$body .= "<p>La r&egrave;gle du 1%:\n";
$body .= "Choisis une habitude ou une compt&eacute;tence et am&eacute;liore-toi d'une quantit&eacute; minime chaque jour\n";
$body .= "(lis une page de plus, fais un pas de plus, envoie un message de contact de plus).\n";
$body .= "L'effet compos&eacute; rend cela exponentiel sur le long terme.\n";
$body .= "</p>\n";  // visionentrepreneuriale

$body .= "<p>Analyse pre-mortem:\n";
$body .= "Avant de d&eacute;marrer un projet, faire une r&eacute;union et demander:\n";
$body .= "imaginez que 6 mois se sont &eacute;coul&eacute;s et que &ccedil;a a compl&egrave;tement &eacute;chou&eacute; - pourquoi?\n";
$body .= "Faire une liste de toutes les raisons possibles et les integrer dans le plan avant que les probl&egrave;mes ne surviennent.\n";
$body .= "</p>\n";  // visionentrepreneuriale

$body .= "<p>Empilement d'habitudes:\n";
$body .= "Identifie une habitude stable et colle-lui la nouvelle habitude que tu souhaites juste apr&egrave;s.\n";
$body .= "Par exemple: apr&egrave;s avoir servi mon caf&eacute;, je vais &eacute;crire mes 3 priorit&eacute;s du jour.\n";
$body .= "L'habitude existante devient le d&eacute;clencheur.\n";
$body .= "</p>\n";  // visionentrepreneuriale

$body .= "<p>2 lites:\n";
$body .= "&eacute;cris tes 5 principaux objectifs/t&acirc;ches pour une pr&eacute;iode donn&eacute;e sur une liste.\n";
$body .= "Fais une 2e liste avec toutes les autres choses que tu aimerais avancer.\n";
$body .= "Fais bien attention d'&eacute;viter de faire les choses de la 2e liste tant que la premi&egrave;re liste n'est pas termin&eacute;e.\n";
$body .= "</p>\n";  // visionentrepreneuriale

$body .= "<p>Journal de r&eacute;flexion:\n";
$body .= "Chaque soir, prend 10min pour &eacute;crire 3 choses:\n";
$body .= "</p><div><ul>\n";
$body .= "<li>ce qui s'est bien pass&eacute; aujourd'hui</li>\n";
$body .= "<li>ce qui ne s'est pas bien pass&eacute;</li>\n";
$body .= "<li>un changement pr&eacute;cis pour demain</li>\n";
$body .= "</ul></div><p>\n";
$body .= "Reste concis, ce n'est pas un journal intime mais un cycle de r&eacute;troaction.\n";
$body .= "</p>\n";  // visionentrepreneuriale

$body .= "<p>R&eacute;p&eacute;tition espac&eacute;e:\n";
$body .= "Apr&egrave;s avoir appris quelque chose de nouveau, r&eacute;vise apr&egrave;s 1 jour,\n";
$body .= "puis 3 jours, puis 7 jours, puis 14 jours.\n";
$body .= "</p>\n";  // visionentrepreneuriale

echo $body;
?>
