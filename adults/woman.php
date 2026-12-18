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
$body .= $page->htmlHelper->setTitle("Devenir femme");  // before HotBooty
$page->htmlHelper->hotBooty();


$body .= instagramSources(
    array(
        "kristinleighwellness",
        "nillan.naturopathie",
        "osteofeminin",
        "tracysgift_by_robin",
        "wholisticbyanna",
    )
);



$body .= "<div><dl>\n";

$body .= "<dt>Prendre la lumi&egrave;re naturelle le plus vite possible apr&egrave;s le r&eacute;veil.</dt>\n";
$body .= "<dd>\n";
$body .= "Il est important que la lumi&egrave;re naturelle atteigne la r&eacute;tine (penser &agrave; enlever lunettes/lentilles).\n";
$body .= "Le cerveau va alors stimuler la production de dopamine (hormone de la motivation),\n";
$body .= "&eacute;qujilibrer le cortisol (hormone du stress), et favoriser la communication entre le cerveau et les ovaires.\n";
$body .= "Cela va contribuer &agrave; &eacute;quilibrer le ratio oestrog&egrave;ne/progest&eacute;rone pour un cycle plus facile.\n";
$body .= "</dd>\n";

$body .= "<dt>Prendre un petit d&eacute;jeuner sal&eacute;, gras et prot&eacute;in&eacute;.</dt>\n";
$body .= "<dd>\n";
$body .= "<dl>\n";
$body .= "<dt>Sal&eacute;</dt>\n";
$body .= "<dd>Soutient le cortisol, &eacute;vite les chutes de tensions.</dd>\n";
$body .= "<dt>Gras</dt>\n";
$body .= "<dd>Mati&egrave;re premi&egrave;re des hormones.</dd>\n";
$body .= "<dt>Prot&eacute;in&eacute;</dt>\n";
$body .= "<dd>Resource utilis&eacute;e dans la fabrication des hormones, donne une &eacute;nergie durable.</dd>\n";
$body .= "</dl>\n";
$body .= "Tout cela aide &agrave; diminuer les inflammations et\n";
$body .= "&eacute;viter les pics de glyc&eacute;mie,\n";
$body .= "et cela donne des apports suffisants\n";
$body .= "pour fabriquer des hormones de qualit&eacute;,\n";
$body .= "pour avoir une digestion plus stable et\n";
$body .= "pour avoir un cycle plus &eacute;quilibr&eacute;.\n";
$body .= "</dd>\n";

$body .= "<dt>Prendre un petit d&eacute;jeuner prot&eacute;in&eacute;.</dt>\n";
$body .= "<dd>\n";
$body .= "<ul>\n";
$body .= "<li>Plus on mange de prot&eacute;ines le matin, plus le taux de sucre dans le sang sera stable.</li>\n";
$body .= "<li>Plus le taux de sucre dans le sang est stable, plus le cortisol est calme.</li>\n";
$body .= "<li>Plus le cortisol est calme, plus le corps peut fabriquer de prog&eacute;st&eacute;rone.</li>\n";
$body .= "<li>Plus le corps a de prog&eacute;st&eacute;rone, meilleur est notre sommeil.</li>\n";
$body .= "<li>Plus on dort mieux, plus notre cerveau fonctionne bien et plus notre humeur est stable.</li>\n";
$body .= "<li>Plus notre cerveau fonctionne bien, plus on se sent soi-m&ecirc;me.</li>\n";
$body .= "<li>Plus on se sent soi-m&ecirc;me, plus c'est facile de manger des prot&eacute;ines le matin.</li>\n";
$body .= "</ul>\n";
$body .= "En r&eacute;solvant le premier domino, il sera beaucoup plus facile de r&eacute;soudre tous les autres.\n";
$body .= "</dd>\n";  // kristinleighwellness

$body .= "<dt>Marche 30min chaque jour.</dt>\n";
$body .= "<dd>\n";
$body .= "La s&eacute;dentarit&eacute; tue plus que le cancer.\n";
$body .= "Elle a un impact d&eacute;sastreux sur la sant&eacute; cardiovasculaire et m&eacute;tabolique.\n";
$body .= "Mais elle a aussi un impact sur nos hormones.\n";
$body .= "En marchant tous les jours:\n";
$body .= "<ul>\n";
$body .= "<li>La lymphe est plus en mouvement, il y a moins de r&eacute;tention d'eau.</li>\n";
$body .= "<li>Le cortisol s'&eacute;quilibre et laisse plus de r&eacute;serves pour l'oestrog&egrave;ne et la progest&eacute;rone.</li>\n";
$body .= "<li>On a une meilleure sensibilit&eacute; &agrave; l'insuline.</li>\n";
$body .= "<li>Le cycle est plus r&eacute;gulier et plus &eacute;quilibr&eacute;.</li>\n";
$body .= "</ul>\n";
$body .= "</dd>\n";

$body .= "<dt>Remplacer le caf&eacute; par de la chicor&eacute;e.</dt>\n";
$body .= "<dd>\n";
$body .= "Meilleure digestion, moins de stress m&eacute;tabolique, meilleure &eacute;limination des oestrog&egrave;nes.\n";
$body .= "Donc un cycle en meilleure forme.\n";
$body .= "</dd>\n";

$body .= "<dt>Manger une carotte crue chaque jour.</dt>\n";
$body .= "<dd>\n";
$body .= "C'est particuli&egrave;rement important en phase lut&eacute;ale, entre l'ovulation et le d&eacute;but des r&egrave;gles.\n";
$body .= "Les fibres vont pi&egrave;ger une partie des m&eacute;tabolites hormonaux et les &eacute;liminer dans les selles.\n";
$body .= "Cela &eacute;vite ainsi au corps de les r&eacute;absorb&eacute; et d'avoir un exc&egrave;s d'oestrog&egrave;ne.\n";
$body .= "La carotte va aussi l&eacute;g&egrave;rement dimninuer l'activit&eacute; de l'enzyme impliqu&eacute;e dans la r&eacute;activation des oestrog&egrave;nes.\n";
$body .= "</dd>\n";

$body .= "<dt>Faire 5min de pause plusieurs fois par jour.</dt>\n";
$body .= "<dd>\n";
$body .= "<ul>\n";
$body .= "<li>Faire un mouvement de mobilit&eacute; des hanches: r&eacute;duit les tensions lombaires et pelviennes.</li>\n";
$body .= "<li>Faire un &eacute;tirement du psoas: diminue les douleurs pendant les r&egrave;gles.</li>\n";
$body .= "<li>Faire un exercice de respiration: le syst&egrave;me nerveux est davantage r&eacute;gul&eacute;, les hormones peuvent fonctionner normalement.</li>\n";
$body .= "</ul>\n";
$body .= "</dd>\n";

$body .= "<dt>Mettre les jambes verticales contre le mur 15min chaque soir.</dt>\n";
$body .= "<dd>\n";
$body .= "Drainage lymphatique simple pour la maison.\n";
$body .= "R&eacute;duit la r&eacute;tention d'eau, meilleure circulation lymphatique.\n";
$body .= "Meilleure activation de la thyro&iuml;de, donc une meilleure &eacute;nergie et un meilleur &eacute;quilibre hormonal.\n";
$body .= "</dd>\n";

$body .= "<dt>Faire vibrer sa gorge 2min chaque jour.</dt>\n";
$body .= "<dd>\n";
$body .= "Stimule en douceur le nerf vague.\n";
$body .= "Cela va aider le syst&egrave;me nerveux &agrave; &ecirc;tre mieux r&eacute;gul&eacute; et le cortisol plus &eacute;quilibr&eacute;,\n";
$body .= "ce qui aide &agrave; avoir une meilleure digestion et un cycle plus facile.\n";
$body .= "On peut le faire de diff&eacute;rentes fa&ccedil;ons:\n";
$body .= "se gargariser avec de l'eau,\n";
$body .= "chanter Ommmmmmm,\n";
$body .= "chantonner une note qui fait vibrer la gorge...\n";
$body .= "</dd>\n";

$body .= "<dt>Le soutien-gorge n'est pas une solution id&eacute;ale.</dt>\n";
$body .= "<dd>Chaque femme est bien s&ucirc;r diff&eacute;rente, il faut tenir compte de la taille de la poitrine.\n";
$body .= "Mais des &eacute;tudes sur plusieurs ann&eacute;es ont montr&eacute; que porter un soutien-gorge ne r&eacute;duit pas les douleurs au dos,\n";
$body .= "et cela affaiblit les muscles de soutien de la poitrine, qui aura tendance &agrave; plus tomber avec le temps.\n";
$body .= "Les femmes qui ont arr&ecirc;t&eacute; de porter un soutien-gorge ont vu leurs t&eacute;tons remonter de presque 1cm &agrave; la fin de l'&eacute;tude.\n";
$body .= "Le soutien-gorge a aussi un effet n&eacute;gatif sur la circulation du sang.\n";
$body .= "Les femmes qui ont arr&ecirc;t&eacute; d'en porter ont vu leur niveau de collag&egrave;ne augment&eacute; et\n";
$body .= "l'&eacute;lasticit&eacute; am&eacute;lior&eacute;e.\n";
$body .= "(Bien s&ucirc;r, certaines activit&eacute;s peuvent n&eacute;cessiter un soutien-gorge de sport, mais il est possible de le porter uniquement pendant l'activit&eacute;.)\n";
$body .= "</dd>\n";  // tracysgift_by_robin

$body .= "</dl></div>\n";

$body .= "<p>Certains sympt&ocirc;mes durent depuis si longtemps qu'on s'y habitue et on pense qu'ils font partie du quotidien.\n";
$body .= "Un sympt&ocirc;me isol&eacute; ne permet jamais de d&eacute;terminer sa cause.\n";
$body .= "Mais lorsqu'ils deviennent fr&eacute;quents ou s'accumulent, il faut comprendre ce qui les entretient pour pouvoir les r&eacute;soudre.\n";
$body .= "Voici une liste de sympt&ocirc;mes avec leurs causes probables:</p>\n";
$body .= "<div><ul>\n";
$body .= "<li>Se r&eacute;veiller &agrave; 3h pour aller aux toilettes: d&eacute;s&eacute;quilibre du glucose</li>\n";
$body .= "<li>Les moustiques m'adorent: besoin en vitamine B</li>\n";
$body .= "<li>Vertiges en se levant: insuffisance surr&eacute;nalienne</li>\n";
$body .= "<li>Talons fendill&eacute;s: congestion de la v&eacute;sicule biliaire</li>\n";
$body .= "<li>Gaz et selles irr&eacute;guli&egrave;res: SIBO</li>\n";  // TODO WTH???
$body .= "<li>Br&ucirc;lures d'estomac, reflux: H. pilori</li>\n";  // TODO WTH???
$body .= "<li>Perte du tiers externe des sourcils: hypothyro&iuml;die</li>\n";
$body .= "<li>Envies de sucres: prolif&eacute;ration de levures/candida</li>\n";
$body .= "<li>Cauchemars: congestion du foie</li>\n";
$body .= "<li>Mauvaise haleine: prolif&eacute;ration bactérienne intestinale</li>\n";
$body .= "<li>Coups de Soleil faciles: besoin en om&eacute;ga-3</li>\n";
$body .= "</ul></div>\n";  // wholisticbyanna

echo $body;
?>
