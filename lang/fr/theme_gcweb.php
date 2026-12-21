<?php
// This file is part of the GCWeb theme for Moodle - https://moodle.org/
//
// GCWeb for Moodle LMS is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// GCWeb for Moodle LMS is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * WET-BOEW GCWeb French language.
 *
 * @package   theme_gcweb
 * @copyright 2016-2026 TNG Consulting Inc.
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// This line protects the file from being accessed by a URL directly.
defined('MOODLE_INTERNAL') || die();

/*******************************
 * Plugin specific.
 *******************************/
// The name of this plugin.
$string['cachedef_problemreports'] = 'Moment où chaque personne a envoyé ses derniers signalements « Signaler un problème sur cette page » (limite le nombre qu\'elle peut envoyer)';
$string['configtitle'] = 'GCWeb';
$string['gcweb:receiveproblemreports'] = 'Recevoir les signalements « Signaler un problème sur cette page » du cours';
$string['messageprovider:problemreport'] = 'Signalements du formulaire « Signaler un problème sur cette page »';
$string['pluginname'] = 'GCWeb';
$string['privacy:metadata:core_message'] = 'Les signalements envoyés avec le formulaire « Signaler un problème sur cette page » sont livrés sous forme de notifications Moodle.';
$string['privacy:metadata:supportemail'] = 'Si personne ayant un compte ne peut recevoir un signalement « Signaler un problème sur cette page », il est envoyé par courriel à l\'adresse de courriel du soutien.';
$string['privacy:metadata:supportemail:details'] = 'Les problèmes signalés et les détails saisis.';
$string['privacy:metadata:supportemail:fullname'] = 'Le nom complet de la personne qui signale le problème, avec un lien vers son profil.';
$string['privacy:metadata:supportemail:pageurl'] = 'L\'adresse et le titre de la page où se trouve le problème.';
// Description shown in the Theme Selector.
$string['choosereadme'] = '
<div class="clearfix">
  <div class="well">
    <h2>Thème GCWeb</h2>
    <p><img class="img-polaroid" src="gcweb/pix/screenshot.png" alt=""></p>
  </div>
  <div class="well">
    <h2>Crédits</h2>
    <h3>À propos</h3>
    <p>GCWeb, version [version], est un thème adaptatif de Moodle basé sur les normes <a href="https://www.tbs-sct.gc.ca/ws-nw/index-fra.asp">Web pour le gouvernement du Canada</a> GCWeb et le thème de base Moodle Boost.</p>
    <p>Auteurs&nbsp;: Michael Milette, <a href="https://www.tngconsulting.ca">www.tngconsulting.ca</a></p>
    <h3>Signaler des bogues</h3>
    <p>Vous pouvez signaler des bogues à l\'aide du gestionnaire d\'incidents GitHub à <a href="https://github.com/wet-boew/wet-boew-moodle/issues">github.com/wet-boew/wet-boew-moodle/issues</a>.</p>
    <h3>Documentation</h3>
    <p>La documentation est disponible dans <a href="https://github.com/wet-boew/wet-boew-moodle/">le fichier README du projet</a> et dans le <a href="https://github.com/wet-boew/wet-boew-moodle/wiki">Wiki du projet</a>.</p>
    <h3>Démonstration</h3>
    <p>Un site Web de démonstration est disponible au <a href="https://wet-boew-moodle.tngconsulting.ca">wet-boew-moodle.tngconsulting.ca</a>.</p>
    <h3>Termes et conditions d\'utilisation</h3>
    <p>Sauf indication contraire, le projet GCWeb dans son ensemble, le contenu du wiki, la documentation, le site de démonstration, le cours <span lang="en">WET-BOEW-Moodle Widgets : Working Examples</span> et le code source sont protégés par Copyright © 2016 par TNG Consulting Inc.</p>
    <p>GCWeb est fourni gratuitement en tant que logiciel <span lang="en">open-source</span> et peut être redistribué et / ou modifié selon les termes de la licence publique générale (LPG) GNU version 3.0 ou ultérieure. Il est distribué dans l\'espoir qu\'il vous sera utile. Cependant, il n\'y a aucune garantie, implicite ou autre, de qualité marchande ou d\'adéquation à un usage quelconque. Voir la licence publique générale GNU pour plus de détails.</p>
    <p>Moodle est copyright © à partir de 1999, Martin Dougiamas avec des parties pouvant faire l\'objet d\'une contribution / protégées par le droit d\'auteur selon les termes de la GNU GPL 3.0</p>
    <p>Si, pour une raison quelconque, une copie de la licence publique générale GNU n\'était pas incluse dans ce projet, vous pouvez la visualiser en ligne à l\'adresse suivante&nbsp;: <a href="https://www.gnu.org/licenses/gpl-3.0.fr.html">www.gnu.org/licenses/gpl-3.0.fr.html</a></p>
    <p>La boîte à outils de l\'expérience Web (BOEW) est protégé par le droit d\'auteur de la Couronne du gouvernement du Canada et distribué sous la licence MIT : <a href="https://wet-boew.github.io/v4.0-ci/Licence-fr.html">wet-boew.github.io/v4.0-ci/Licence-fr.html</a></p>
    <p>Le mot-symbole « Canada » et les éléments graphiques connexes liés à cette distribution sont protégés en vertu des lois portant sur les marques de commerce et le droit d\'auteur. Aucune autorisation n\'est accordée pour leur utilisation à l\'extérieur des paramètres du programme de coordination de l\'image de marque du gouvernement du Canada. Pour obtenir davantage de renseignements à ce sujet, veuillez consulter <a href="https://www.tbs-sct.gc.ca/fip-pcim/index-fra.asp">www.tbs-sct.gc.ca/fip-pcim/index-fra.asp</a></p>
    <p>La propriété du droit d\'auteur de tout logiciel tiers distribué avec ce thème est conservée par les détenteurs du droit d\'auteur mentionnés dans ces fichiers. Nous demandons aux utilisateurs de lire les licences des tiers indiqués à titre de référence dans ces logiciels.</p>
    <p>Les avis et attributions ci-dessus doivent être inclus dans toutes les copies ou parties du logiciel.</p>
  </div>
</div>';
// Block regions available in this theme.
$string['region-side-pre'] = 'Gauche'; // Actually top right.
$string['region-side-post'] = 'Droite'; // Actually bottom right.
$string['region-content-pre'] = 'Haut';
$string['region-content-post'] = 'Bas';

/********************************************
 * WET-BOEW-Moodle GCWeb Theme Settings.
 ********************************************/

 //
// General tab (Unneeded blocks uses strings from the Boost theme).
//
$string['tabgeneral'] = 'Général';
$string['shownavdrawer'] = 'Afficher l\'index du cours aux étudiants';
$string['shownavdrawer_desc'] = 'Afficher ou masquer l\'index du cours et son bouton pour les étudiants et les autres utilisateurs qui ne peuvent pas modifier le cours. Les utilisateurs qui peuvent modifier le cours le voient toujours.';
$string['colouraccent'] = 'Couleur d\'accent';
$string['colouraccent_desc'] = 'Couleur des liens, des boutons principaux, de la ligne sous un menu ouvert et de l\'élément actuel dans la navigation de Moodle. Elle sert aussi pour le texte des liens. Son contraste avec le blanc doit donc être d\'au moins 4,5:1.';
$string['colourappbar'] = 'Couleur de la bande du nom du site';
$string['colourappbar_desc'] = 'Couleur de fond de la bande qui contient le nom du site et les boutons du compte. La couleur du texte, blanche ou foncée, est choisie pour vous.';
$string['colourcourseindex'] = 'Couleur de l\'index du cours';
$string['colourcourseindex_desc'] = 'Couleur de fond du tiroir de l\'index du cours. La couleur du texte, blanche ou foncée, est choisie pour vous.';
$string['colourinvalid'] = 'Entrez une couleur en valeur hexadécimale, par exemple #26374a.';
$string['colourlowcontrast'] = 'Le contraste de cette couleur avec le blanc est de {$a->contrast}:1. Choisissez une couleur plus foncée dont le contraste est d\'au moins {$a->minimum}:1, pour que les liens soient faciles à lire.';
$string['colourmenu'] = 'Couleur de la bande du menu';
$string['colourmenu_desc'] = 'Couleur de fond de la bande du menu principal et de ses menus. La couleur du texte, blanche ou foncée, est choisie pour vous.';
$string['colourscheme'] = 'Jeu de couleurs';
$string['colourscheme_desc'] = 'Couleurs de l\'en-tête, des menus, de l\'index du cours, des liens et des boutons. Le contenu des cours garde ses propres couleurs.<ul><li><strong>GCWeb pour les applications</strong> : les couleurs du gabarit Web du gouvernement du Canada pour les applications.</li><li><strong>Couleurs du Système de design GC</strong> : un style plus léger, avec les couleurs du Système de design GC.</li><li><strong>Couleurs personnalisées</strong> : choisissez 4 couleurs, par exemple pour un intranet.</li></ul>Les couleurs définies dans « {$a} » de l\'onglet Avancé ont priorité sur le jeu de couleurs.';
$string['colourschemeapplications'] = 'GCWeb pour les applications';
$string['colourschemecustom'] = 'Couleurs personnalisées';
$string['colourschemegcds'] = 'Couleurs du Système de design GC';

//
// Frontpage tab.
//
$string['tabfrontpage'] = 'Page d\'accueil';
$string['showhometitle'] = 'Afficher le titre sur la page d\'accueil';
$string['showhometitle_desc'] = 'Afficher le titre de la page sur la page d\'accueil. Si cette case n\'est pas cochée, le titre est masqué.';
$string['hometitle'] = 'Titre personnalisé sur la page d\'accueil';
$string['hometitle_desc'] = 'Définir un titre personnalisé pour la page d\'accueil. Ne modifie pas la balise title de la page.';
$string['hidefrontpagelinkstopages'] = 'Masquer les liens vers les pages sur la page d\'accueil';
$string['hidefrontpagelinkstopages_desc'] = 'Si cette option est activée, les liens vers les pages sur la page d\'accueil sont masqués sauf lorsque le mode édition est activé.';
$string['hideconditionallyhidden'] = 'Masquer les activités cachées sur la page d\'accueil';
$string['hideconditionallyhidden_desc'] = 'Les activités sur la page d\'accueil masquées de manière conditionnelle ne sont pas visibles sauf si le mode édition et cette option sont activés.';
$string['homesecondarynav'] = 'Navigation de la page d\'accueil';
$string['homesecondarynav_desc'] = 'Qui voit le menu de navigation (Accueil, Paramètres, Participants, etc.) sous le titre de la page d\'accueil. « Administrateurs et gestionnaires seulement » désigne les utilisateurs qui peuvent modifier la page d\'accueil. Ils voient le menu même lorsque le mode édition est désactivé.';
$string['homesecondarynavalways'] = 'Activé (par défaut dans Moodle)';
$string['homesecondarynavediting'] = 'Seulement en mode édition';
$string['homesecondarynavmanagers'] = 'Administrateurs et gestionnaires seulement';
$string['homesecondarynavnever'] = 'Désactivé (jamais affiché)';

//
// Course lists tab.
//
$string['courselistsettings'] = 'Listes des cours';
$string['courselistsettings_desc'] = 'Lorsque vous affichez les listes de cours sur la page d\'accueil, dans Tous les cours, dans les catégories et dans les résultats de recherche, vous pouvez choisir les renseignements à afficher, la disposition et les filtres par langue et par étiquette.';
// Note: If you modify the list of layouts, you must change the language file, settings/general.php,
// scss/gcweb/_cards.scss, scss/gcweb/_course-list-legacy.scss and classes/output/course_renderer.php.
$string['courselistlayout'] = 'Disposition';
$string['courselistlayout_desc'] = 'Choisissez le style de mise en page pour les listes de cours.';
$string['courselistlayout-3'] = 'Liste extensible (nom/détails)';
$string['courselistlayout-2'] = 'Tableau';
$string['courselistlayout-1'] = 'Cartes – Maçonnerie';
$string['courselistlayout0'] = 'Liste de cours Moodle par défaut (améliorée)';
$string['courselistlayout1'] = 'Cartes';
$string['courselistlayout2'] = 'Cartes – Superposition (en haut)';
$string['courselistlayout3'] = 'Cartes – Superposition (en bas)';
$string['courselistlayout4'] = 'Cartes – Image étroite';
$string['courselistlayout5'] = 'Cartes – Flèche à gauche du nom du cours';
$string['cardheader'] = 'En-tête de carte';
$string['cardheader_desc'] = 'Ajouter un en-tête de carte. L\'information choisie apparaît dans l\'en-tête plutôt que dans le corps de la carte, mais le champ doit tout de même être activé.';
$string['cardheaderopt0'] = 'Aucun';
$string['cardheaderopt1'] = 'Catégorie';
$string['cardheaderopt2'] = 'Nom du cours';
$string['cardfooter'] = 'Pied de carte';
$string['cardfooter_desc'] = 'Ajouter un pied de carte. L\'information choisie apparaît dans le pied de carte plutôt que dans le corps de la carte, mais le champ doit tout de même être activé.';
$string['cardfooteropt0'] = 'Aucun';
$string['cardfooteropt1'] = 'Bouton';
$string['cardfooteropt2'] = 'Champs de cours personnalisés';
$string['cardfooteropt3'] = 'Contacts';
$string['cardfooteropt4'] = 'Barre de progression';
$string['cardfooteropt5'] = 'Barre de progression/Bouton';
$string['cardaspect'] = 'Rapport largeur/hauteur de l\'image de cours';
$string['cardaspect_desc'] = 'Le rapport entre la largeur et la hauteur de l\'image. Choisir le bon rapport permet d\'adapter les images de cours aux cartes de cours de la page d\'accueil, des pages de catégories de cours et du tableau de bord (Vue d\'ensemble des cours, affichage en cartes). Ne s\'applique pas à toutes les dispositions.';
$string['cardimage'] = 'Image de cours';
$string['cardimage_desc'] = 'Afficher l\'image du cours dans les listes de cours. Ne s\'applique pas à toutes les dispositions.';
$string['cardcategory'] = 'Catégorie';
$string['cardcategory_desc'] = 'Afficher la catégorie du cours. Ne s\'applique pas aux pages de catégories.';
$string['cardsummary'] = 'Résumé';
$string['cardsummary_desc'] = 'Quelle partie du résumé de chaque cours afficher. Court et Moyen affichent les premières lignes des longs résumés, suivies d\'un bouton « Montrer plus » qui révèle le reste. Les lecteurs d\'écran peuvent toujours lire le résumé au complet. Ne s\'applique pas à toutes les dispositions.';
$string['cardsummaryopt0'] = 'Aucun';
$string['cardsummaryopt1'] = 'Court (4 lignes)';
$string['cardsummaryopt2'] = 'Moyen (8 lignes)';
$string['cardsummaryopt3'] = 'Complet';
$string['cardcustomfields'] = 'Champs personnalisés';
$string['cardcustomfields_desc'] = 'Afficher les champs personnalisés du cours. Ne s\'applique pas à toutes les dispositions et n\'apparaît que si des champs personnalisés existent.';
$string['cardcontacts'] = 'Contacts de cours';
$string['cardcontacts_desc'] = 'Afficher les contacts du cours (p. ex. les enseignants). Ne s\'applique pas à toutes les dispositions et n\'apparaît que si des enseignants sont attribués au cours.';
$string['cardprogress'] = 'Barre de progression';
$string['cardprogress_desc'] = 'Afficher la barre de progression si le suivi d\'achèvement est activé et que l\'utilisateur est inscrit au cours. Ne s\'applique pas à toutes les dispositions.';
$string['cardbutton'] = 'Bouton';
$string['cardbutton_desc'] = 'Afficher le bouton Entrer / En savoir plus. Ne s\'applique pas à toutes les dispositions.';
$string['cardbuttonnone'] = 'Aucun';
$string['cardbuttonlink'] = 'Lien';
$string['cardbuttonprimary'] = 'Principal';
$string['cardbuttonprimaryoutline'] = 'Principal (contour)';
$string['cardbuttondefault'] = 'Par défaut';
$string['cardbuttondefaultoutline'] = 'Par défaut (contour)';
$string['cardbuttonsecondary'] = 'Secondaire';
$string['cardbuttonsecondaryoutline'] = 'Secondaire (contour)';
$string['cardbuttonlight'] = 'Clair';
$string['cardbuttonlightoutline'] = 'Clair (contour)';
$string['cardbuttoninfo'] = 'Information';
$string['cardbuttoninfooutline'] = 'Information (contour)';
$string['cardbuttonsuccess'] = 'Succès';
$string['cardbuttonsuccessoutline'] = 'Succès (contour)';
$string['cardbuttonwarning'] = 'Avertissement';
$string['cardbuttonwarningoutline'] = 'Avertissement (contour)';
$string['cardbuttondanger'] = 'Danger';
$string['cardbuttondangeroutline'] = 'Danger (contour)';
$string['cardbuttondark'] = 'Foncé';
$string['cardbuttondarkoutline'] = 'Foncé (contour)';

$string['filtercoursesbytag'] = 'Filtrer les cours par étiquette';
$string['filtercoursesbytag_desc'] = 'Filtrer les listes de cours selon cette étiquette. Par exemple, cela permet de n\'afficher que les cours <em>en vedette</em>. S\'applique uniquement à la <strong>page d\'accueil</strong>.';
$string['filtercoursesbylang'] = 'Filtrer les cours par langue imposée';
$string['filtercoursesbylang_desc'] = 'Les cours dont la langue imposée, si elle est définie, ne correspond pas à la langue actuelle sont retirés des listes de cours et des résultats de recherche.';

//
// Advanced tab (the settings use strings from the Boost theme).
//
$string['tabadvanced'] = 'Avancé';
$string['rawscssdisabled'] = 'Désactivé par la mise à niveau du thème GCWeb : ce SCSS empêchait la compilation des styles du thème. Corrigez-le, puis retirez les // au début de chaque ligne.';

//
// Profile tab (the rest are all built into Moodle).
//
$string['tabprofile'] = 'Profil';
$string['showprofile_heading'] = 'Choisissez les sections et les champs à afficher lorsque les utilisateurs modifient leur profil.';
$string['showprofilesection_desc'] = 'Afficher toute la section.';

//
// Header tab.
//
$string['header'] = 'En-tête';
$string['sitetype'] = 'Indicateur de type de site';
$string['sitetype_desc'] = 'Sélectionnez un type de site pour ajouter une bordure de couleur supérieure à toutes les pages. Par défaut, il n\'y a pas de bordure.';
$string['alternatelogoen'] = 'Logo de remplacement (anglais)';
$string['alternatelogoen_desc'] = 'Facultatif. Remplace la signature du gouvernement du Canada en haut de chaque page. Il est aussi utilisé sur les pages en français, sauf s\'il y a un logo de remplacement en français. Laissez vide pour afficher la signature du gouvernement du Canada.<br>Selon le <a href="https://www.canada.ca/fr/secretariat-conseil-tresor/services/communications-gouvernementales/norme-graphique/sites-web-gouvernement-canada-normeggraphique-pfim.html">Programme fédéral de l\'image de marque</a>, les sites Web externes doivent afficher la signature du gouvernement du Canada. Seuls les sites internes, comme les intranets, peuvent afficher une signature ministérielle. La signature doit être bilingue, avec l\'anglais en premier dans ce logo.<br>Le logo est affiché à au plus 40 pixels de hauteur, et l\'en-tête s\'adapte à sa largeur. Le format SVG est recommandé. Au lieu de l\'image, les lecteurs d\'écran lisent les noms indiqués plus bas.';
$string['alternatelogofr'] = 'Logo de remplacement (français)';
$string['alternatelogofr_desc'] = 'Facultatif. Remplace la signature du gouvernement du Canada ou le logo de remplacement en anglais sur les pages en français. La signature doit être bilingue, avec le français en premier.';
$string['alternatelogonameen'] = 'Nom dans le logo de remplacement (anglais)';
$string['alternatelogonameen_desc'] = 'Le nom de l\'organisation affiché en anglais dans les logos de remplacement, par exemple « <span lang="en">Innovation, Science and Economic Development Canada</span> ». Les lecteurs d\'écran lisent le nom dans la langue de la page, puis dans l\'autre langue officielle. Si les deux noms sont vides, les lecteurs d\'écran lisent le nom du site.';
$string['alternatelogonamefr'] = 'Nom dans le logo de remplacement (français)';
$string['alternatelogonamefr_desc'] = 'Le nom de l\'organisation affiché en français dans les logos de remplacement, par exemple « Innovation, Sciences et Développement économique Canada ».';
$string['sitetype-prod'] = 'Production';
$string['sitetype-test'] = 'Expérimental';
$string['sitetype-dev'] = 'Développement';
$string['sitetype-qa'] = 'Assurance qualité';
$string['sitetype-staging'] = 'Préproduction';
$string['titlesitename'] = 'Ajouter le nom du site au titre';
$string['titlesitename_desc'] = 'Ajouter le nom du site à la balise HTML <em lang="en">title</em> de chaque page.';
$string['showumprofilelink'] = 'Afficher le lien de profil';
$string['showumprofilelink_desc'] = 'Afficher ou masquer le lien de profil dans le menu utilisateur.';
$string['showumlogoutlink'] = 'Afficher le lien <em>Se déconnecter</em>';
$string['showumlogoutlink_desc'] = 'Afficher ou masquer le lien Se déconnecter dans le menu de l\'utilisateur.';
$string['showsignon'] = 'Afficher le bouton <em>Se connecter</em>';
$string['showsignon_desc'] = 'Afficher ou masquer le bouton Se connecter dans l\'en-tête.';
$string['showregister'] = 'Afficher le bouton <em>S\'inscrire</em>';
$string['showregister_desc'] = 'Afficher ou masquer le bouton S\'inscrire dans l\'en-tête. Le bouton n\'apparaît que si les visiteurs peuvent créer un compte, c\'est-à-dire lorsque l\'<strong>auto-inscription</strong> est activée dans les paramètres d\'authentification du site. Masquer le bouton n\'empêche pas la création de comptes. Pour l\'empêcher, réglez l\'<strong>auto-inscription</strong> à <em>Désactiver</em>.';
$string['showaccountsettings'] = 'Afficher le bouton <em>Paramètres du compte</em>';
$string['showaccountsettings_desc'] = 'Afficher ou masquer le bouton Paramètres du compte dans l\'en-tête.';
$string['showsearch'] = 'Afficher la recherche de cours';
$string['showsearch_desc'] = 'Afficher ou masquer le champ de recherche de cours dans l\'en-tête.';
$string['primarynavitems'] = 'Éléments du menu principal de Moodle';
$string['primarynavitems_desc'] = 'Choisissez lesquels des liens que Moodle ajoute au début du menu principal sont affichés. Ce paramètre ne modifie pas le menu personnalisé : les liens que vous y avez ajoutés restent, même s\'ils portent le même nom. Les pages elles-mêmes ne sont pas désactivées. Le calendrier n\'est affiché qu\'aux invités. Si vous masquez Administration du site, les administrateurs peuvent toujours y accéder à /admin/ ou par un lien du menu personnalisé. Dans les cours, les paramètres du tiroir de navigation peuvent aussi masquer certains de ces liens.';
$string['mainmenumore'] = 'Menu « Plus » du menu principal';
$string['mainmenumore_desc'] = 'Lorsque le menu principal contient plus d\'éléments que ce qui tient sur une seule ligne, déplacer les éléments en trop dans un menu « Plus » à la fin du menu, comme le fait Moodle. Si ce paramètre est désactivé, les éléments en trop dépassent le bord droit de la page.';
$string['showhomebreadcrumbs'] = 'Fil d\'Ariane sur la page d\'accueil';
$string['showhomebreadcrumbs_desc'] = 'Activer le fil d\'Ariane sur la page d\'accueil.';
$string['prebreadcrumbs'] = 'Début du fil d\'Ariane';
$string['prebreadcrumbs_desc'] = 'Ajouter des éléments facultatifs avant le fil d\'Ariane du site. Utile si ce site est une sous-section d\'un site Web.<br>Exemple&nbsp;: &lt;li&gt;&lt;a href="https://example.com/"&gt;Exemple&lt;/a&gt;&lt;/li&gt;';
$string['breadcrumbcurrentpage'] = 'Page actuelle dans le fil d\'Ariane';
$string['breadcrumbcurrentpage_desc'] = 'Afficher la page actuelle comme dernier élément du fil d\'Ariane. Le fil d\'Ariane de Canada.ca ne l\'affiche pas, car le titre de la page l\'indique déjà.';
$string['breadcrumbhome'] = 'Premier élément du fil d\'Ariane';
$string['breadcrumbhome_desc'] = 'Ce que montre le premier élément du fil d\'Ariane. Le nom du site et « Accueil » mènent tous deux à la page d\'accueil du site.';
$string['breadcrumbhomehide'] = 'Rien (ne pas l\'afficher)';
$string['breadcrumbhomehome'] = '« Accueil »';
$string['breadcrumbhomesitename'] = 'Nom du site';

//
// Alerts tab.
//
$string['alertsettings'] = 'Alertes';
$string['alertsheadingsub'] = 'Alertes aux utilisateurs';
$string['alertsdesc'] = 'Afficher une ou plusieurs alertes selon différents styles. N\'oubliez pas de les désactiver lorsqu\'elles ne sont plus nécessaires.';
$string['alertenable'] = 'Activer l\'alerte';
$string['alertenabledesc'] = 'Afficher ou masquer l\'alerte.';
$string['alerttype'] = 'Type';
$string['alerttypedesc'] = 'Choisissez le type d\'alerte le mieux adapté pour informer vos utilisateurs.';
$string['alertsuccess'] = 'Annonce (vert)';
$string['alertinfo'] = 'Information (bleu)';
$string['alertwarning'] = 'Avertissement (jaune)';
$string['alertdanger'] = 'Danger (rouge)';
$string['alerttitle'] = 'Titre';
$string['alerttitledesc'] = 'Titre de l\'alerte.';
$string['alerttext'] = 'Texte';
$string['alerttextdesc'] = 'Texte à afficher dans votre alerte.';

//
// Footer tab.
//
$string['footer'] = 'Pied de page';
$string['showproblem'] = 'Afficher le bouton Signaler un problème sur cette page';
$string['showproblem_desc'] = 'Afficher ou masquer le bouton Signaler un problème sur cette page. Les personnes connectées obtiennent un formulaire. Un problème lié au contenu d\'un cours est envoyé à un seul groupe, le premier trouvé&nbsp;: les enseignants du cours, les enseignants de la catégorie, les gestionnaires du cours, les gestionnaires de la catégorie, puis les gestionnaires du site. Pour recevoir les signalements, un rôle doit être basé sur Enseignant ou Gestionnaire et avoir la capacité « Recevoir les signalements Signaler un problème sur cette page du cours ». Les autres problèmes, et les problèmes de contenu que personne ne peut recevoir, sont envoyés au contact de soutien, ou à tous les administrateurs du site si aucun contact de soutien n\'est défini. Les personnes qui ne sont pas connectées sont dirigées vers la page Contacter le soutien du site.';
$string['problembuttonurl'] = 'URL de Signaler un problème';
$string['problembuttonurl_desc'] = 'Facultatif. Lier le bouton Signaler un problème à cette adresse au lieu d\'afficher le formulaire intégré, pour tout le monde.<br>Exemple&nbsp;: https://example.com/probleme/';
$string['footershowmoodlelogo'] = 'Image de marque Moodle';
$string['footershowmoodlelogo_desc'] = 'Afficher « Fourni par Moodle » au bas de chaque page, et le logo de Moodle dans le pied de page de la page d\'accueil du site.';
$string['footershowmoodledocs'] = 'Lien Documentation Moodle';
$string['footershowmoodledocs_desc'] = 'Afficher le lien vers la documentation Moodle dans le pied de page. Ne s\'applique pas aux étudiants.';
$string['footershowhomelink'] = 'Lien d\'accueil';
$string['footershowhomelink_desc'] = 'Afficher dans le pied de page un lien vers la page d\'accueil du site (ou vers le cours, sur les pages de cours). Il n\'est pas affiché sur la page d\'accueil du site elle-même.';
$string['footershowlogininfo'] = 'Lien d\'information de connexion';
$string['footershowlogininfo_desc'] = 'Afficher le lien Se connecter ou Se déconnecter dans le pied de page.';
$string['footershowsupportlink'] = 'Lien Contacter l\'assistance du site';
$string['footershowsupportlink_desc'] = 'Afficher le lien « Contacter l\'assistance du site » dans le pied de page. Moodle ne l\'affiche qu\'aux utilisateurs permis par le paramètre <strong>Disponibilité de l\'assistance</strong> (Administration du site > Serveur > Contact d\'assistance).';
$string['servicesandsupporturl'] = 'Lien Services et assistance';
$string['servicesandsupporturl_desc'] = 'Adresse du lien « Services et assistance » dans le pied de page. Seuls les administrateurs du site voient ce lien. Laissez vide pour retirer le lien. Par défaut, c\'est la page de contact du responsable du thème. Ce paramètre remplace le paramètre <strong>Lien services et assistance</strong> de Moodle (Administration du site > Serveur > Contact d\'assistance).';
$string['footnote'] = 'Note de bas de page';
$string['footnote_desc'] = 'Affiché au bas de chaque page. Par exemple&nbsp;: droit d\'auteur, politique de confidentialité, conditions d\'utilisation, numéro de téléphone. Exemple&nbsp;: &lt;li&gt;&lt;a href="https://example.com/page?id=4"&gt;Avis&lt;/a&gt;&lt;/li&gt;&lt;li&gt;Droit d\'auteur 2001.&lt;/li&gt;.';
$string['footertext'] = 'Pied de page';
$string['footertextdesc'] = 'Ajouter du contenu facultatif dans le pied de page.';

//
// Login tab.
//
$string['tablogin'] = 'Connexion';
$string['confirmlogout'] = 'Confirmer la déconnexion';
$string['confirmlogout_desc'] = 'Demander aux utilisateurs de confirmer avant de se déconnecter.';
$string['alternatelogouturl'] = 'URL de déconnexion alternative';
$string['alternatelogouturl_desc'] = 'Utilisée seulement pour les utilisateurs qui se sont connectés avec un compte qui n\'est pas un compte manuel ni un compte d\'auto-inscription par courriel.<br>Exemple : https://www.example.com/logout';

//
// About tab.
//
$string['abouttheme'] = 'À propos';

/**************************************
 * Visible to everyone.
 **************************************/
// Accessibility links
$string['skiptomain'] = 'Passer au contenu principal';
$string['skiptoabout'] = 'Passer à «&nbsp;À propos&nbsp;»';
$string['skiptosectnav'] = 'Passer au menu de la section';
// Language toggle.
$string['languageselection'] = 'Sélection de la langue';
// ALT text for Government of Canada logo.
$string['governmentofcanada'] = 'Gouvernement du Canada / <span lang="en">Government of Canada</span>';
// Search form.
$string['searchandmenus'] = 'Menu et recherche';
$string['searchwebsite'] = 'Rechercher le site Web';
$string['searchplaceholder'] = 'Rechercher les cours';
$string['search'] = 'Rechercher';
// Custom menu.
$string['mainmenu'] = 'Menu de navigation principal';
$string['youarehere'] = 'Vous êtes ici&nbsp;:';
$string['menu'] = 'Menu';
// TODO: Identify.
$string['esckey'] = 'touche Échap';
$string['close'] = 'Fermer';
// User menu.
$string['accountmenu'] = 'Menu du compte';
// Account buttons.
$string['register'] = 'S\'inscrire';
$string['accountsettings'] = 'Paramètres du compte';
$string['signon'] = 'Se connecter';
$string['signout'] = 'Se déconnecter';
// Report a problem on the page.
$string['reportaproblem'] = 'Signaler un problème sur cette page';
$string['selectallthatapply'] = 'Veuillez cocher toutes les réponses pertinentes :';
$string['somethingisbroken'] = 'Quelque chose ne fonctionne pas';
$string['providemoredetail'] = 'Fournir plus de détails (facultatif)&nbsp;:';
$string['spellinggrammarmistakes'] = 'Il y a des erreurs d\'orthographe ou de grammaire';
$string['informationwrong'] = 'L\'information est erronée';
$string['informationoutdated'] = 'L\'information n\'est plus à jour';
$string['notwhatlookingfor'] = 'Je ne trouve pas ce que je cherche';
$string['describewhatlookingfor'] = 'Décrivez ce que vous recherchez (facultatif)&nbsp;:';
$string['other'] = 'Autre';
$string['submit'] = 'Soumettre';
$string['thankyou'] = 'Merci pour votre aide!';
$string['problemreport_course'] = 'Cours&nbsp;:';
$string['problemreport_failed'] = 'Votre signalement n\'a pas pu être envoyé. Veuillez réessayer plus tard.';
$string['problemreport_intro'] = 'Un problème a été signalé avec le formulaire « Signaler un problème sur cette page ».';
$string['problemreport_noproblem'] = 'Cochez au moins un problème.';
$string['problemreport_note'] = 'Votre nom est envoyé avec votre signalement. Vous ne recevrez pas de réponse. N\'incluez aucun renseignement personnel.';
$string['problemreport_page'] = 'Page&nbsp;:';
$string['problemreport_problems'] = 'Problèmes&nbsp;:';
$string['problemreport_received'] = 'Votre signalement a été envoyé.';
$string['problemreport_reportedby'] = 'Signalé par&nbsp;:';
$string['problemreport_sent'] = 'Merci pour votre aide! Votre signalement a été envoyé.';
$string['problemreport_small'] = '{$a->name} a signalé un problème sur la page {$a->page}.';
$string['problemreport_subject'] = '{$a->site} : problème signalé sur la page {$a->page}';
$string['problemreport_toomany'] = 'Vous avez envoyé trop de signalements au cours de la dernière heure. Veuillez réessayer plus tard.';
// Footer.
$string['topofpage'] = 'Haut de la page';
$string['datemodified'] = 'Date de modification&nbsp;:';
$string['symbol'] = 'Symbole du gouvernement du Canada';
$string['footnoteheading'] = 'À propos de cette application Web';
// Buttons for course listings.
$string['courseinfo'] = 'En savoir plus<span class="sr-only"> sur le cours&nbsp;:</span>';
$string['courseenter'] = 'Entrer<span class="sr-only"> dans le cours&nbsp;:</span>';
$string['coursecontinue'] = 'Continuer<span class="sr-only"> le cours&nbsp;:</span>';
$string['coursereview'] = 'Réviser<span class="sr-only"> le cours terminé&nbsp;:</span>';
// 404 Error: Page not found.
$string['pagenotfound'] = 'Page non trouvée';
$string['pagenotfoundmessage'] = 'Nous sommes désolés que vous ayez abouti ici. Il arrive parfois qu\'une page ait été déplacée ou supprimée, mais nous espérons pouvoir vous aider à trouver ce que vous cherchez. Assurez-vous que l\'adresse Web (URL) est exacte.';
$string['pagenotfoundreturn'] = 'Retournez au site {$a}';
// Maintenance page.
$string['maintenancetitle'] = 'Entretien du système';

$string['styleguide'] = 'Style guide';

$string['styleguidehtml'] = '
<div class="alert alert-warning">
   <p>This page is still in development. Content is not rendered accurately.</p>
</div>
<section>
    <h2>Heading 2 (<code>h2</code>)</h2>
    <section>
        <h3>Heading 3 (<code>h3</code>)</h3>
        <section>
            <h4>Heading 4 (<code>h4</code>)</h4>
            <section>
                <h5>Heading 5 (<code>h5</code>)</h5>
                <section>
                    <h6>Heading 6 (<code>h6</code>)</h6>
                    <p>Paragraph - default appearance</p>
                </section>
            </section>
        </section>
    </section>
</section>
<p><a href="#">Link</a></p>
<ul>
    <li>
        unordered list (<code>ul</code>) - level 1
        <ul>
            <li>
                unordered list (<code>ul</code>) - level 2
                <ul>
                    <li>unordered list (<code>ul</code>) - level 3</li>
                </ul>
            </li>
        </ul>
    </li>
</ul>
<ol>
    <li>ordered list (<code>ol</code>) - level 1</li>
    <li>
        ordered list (<code>ol</code>) - level 1
        <ol>
            <li>ordered list (<code>ol</code>) - level 2</li>
            <li>
                ordered list (<code>ol</code>) - level 2
                <ol>
                    <li>ordered list (<code>ol</code>) - level 3</li>
                    <li>ordered list (<code>ol</code>) - level 3</li>
                </ol>
            </li>
        </ol>
    </li>
</ol>
<table class="table table-striped">
    <caption>Table caption</caption>
    <thead>
        <tr>
            <th scope="col">Table header (<code>th</code>)</th>
            <th scope="col">Table header (<code>th</code>)</th>
            <th scope="col">Table header (<code>th</code>)</th>
            <th scope="col">Table header (<code>th</code>)</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
        </tr>
        <tr>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
        </tr>
        <tr>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
        </tr>
    </tbody>
</table>
<form method="post" action="#" class="form-horizontal">
    <div class="form-group">
        <label for="data1" class="col-sm-3 control-label">Form <code>input</code></label>
        <div class="col-sm-9">
            <input type="text" id="data1" name="data1" class="form-control">
        </div>
    </div>
    <div class="form-group">
        <label for="data2" class="col-sm-3 control-label">Form <code>textarea</code></label>
        <div class="col-sm-9">
            <textarea id="data2" rows="3" cols="15" name="data2" class="form-control"></textarea>
        </div>
    </div>
    <div class="form-group">
        <label for="data4" class="col-sm-3 control-label">Form <code>select</code></label>
        <div class="col-sm-9">
            <select name="data4" id="data4" class="form-control">
                <option value="1">Option 1</option>
                <option value="2">Option 2</option>
                <option value="3">Option 3</option>
                <option value="4">Option 4</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <div class="col-sm-offset-3 col-sm-9">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
</form>
<blockquote>
    <p>"<code>blockquote</code>"</p>
    <footer><code>footer</code> <cite><code>cite</code></cite></footer>
</blockquote>
<h2 id="cnt-wdth-lmtd">Section with limited width content</h2>
<p>Add the CSS class name <code>.cnt-wdth-lmtd</code> to a sectioning element <code>&lt;section class="cnt-wdth-lmtd"&gt;...&lt;section&gt;</code> inside the main content of your page. More guidance are provided in the Content and IA specification.</p>
<section class="cnt-wdth-lmtd">
    <h3>Section example with limited width content</h3>
    <p>Different example text. Different example text. Different example text. Different example text. Different example text. Different example text. Different example text. Different example text.</p>
</section>
<h2 id="call-to-action">Call to action button</h2>
<p>Add the CSS class name <code>.btn-call-to-action</code> to a your button or link that define the main call for action for a page. For example the initiation button/link in a service initiation pages. More guidance are provided in the Content and IA specification.</p>
<div class="row">
    <div class="col-sm-6">
        <h3>Link</h3>
        <p class="mrgn-bttm-0"><a class="btn btn-call-to-action" href="#">[Call to action]</a></p>
        <pre><code>&lt;p&gt;&lt;a class="btn <strong>btn-call-to-action</strong>" href="#"&gt;[Call to action]&lt;/a&gt;&lt;/p&gt;</code></pre>
    </div>
    <div class="col-sm-6">
        <h3>Button</h3>
        <button class="btn btn-call-to-action" type="button">[Call to action]</button>
        <pre><code>&lt;button class="btn <strong>btn-call-to-action</strong>" type="button"&gt;[Call to action]&lt;/button&gt;</code></pre>
    </div>
</div>
';
