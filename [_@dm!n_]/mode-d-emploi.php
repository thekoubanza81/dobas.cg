<?php
    session_start();
    require('@@db-connect.php');
    require('functions.php');
    isAdminConnected();
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html') ?>
        <title>Mode d'emploi | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('./program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <h4 class="main-title">Mode d'emploi</h4>
            <!-- <h5>Bienvenue sur le mode d'emploi de l'application "admin<span style="color: var(--medium-grey);">Panel</span>".</h5> -->
            <p class="big-paragraph">
                Voici ce que vous devez savoir sur l'application <span style="color: var(--blue); font-weight: bold;">admin</span><span style="color: var(--medium-grey); font-weight: bold;">Panel</span></p>
                <h5>1. Les privilèges</h5>
                <p class="big-paragraph">
                <!-- <span style="color: var(--blue); font-weight: bold;">Super Admin</span><br> -->
                Le <b class="blue">Super Admin</b> est un administrateur du site internet. Les droits du <b class="blue">Super Admin</b> sont généralement portés sur la modification et l'ajout d'éléments ne concernant uniquement la plateforme. C'est pourquoi il ne peut que :
                    <ul>
                        <li class="big-paragraph">créer, modifier, supprimer, activer et désactiver un compte administrateur;</li>
                        <li class="big-paragraph">ajouter, modifier, supprimer, activer et désactiver une annonce;</li>
                        <li class="big-paragraph">ajouter, modifier et supprimer une question-réponse dans la FAQ;</li>
                        <li class="big-paragraph">ajouter, modifier et supprimer un témoignage;</li>
                        <li class="big-paragraph">ajouter, modifier et supprimer les termes et conditions d'utilisation;</li>
                        <li class="big-paragraph">ajouter, modifier et supprimer les politiques de confidentialité.</li>
                        <!-- <li class="big-paragraph"></li>
                        <li class="big-paragraph"></li>
                        <li class="big-paragraph"></li> -->
                    </ul>
                <!-- <br><br>
                <span style="color: var(--blue); font-weight: bold;">Directeur</span><br> -->
                <p class="big-paragraph">Le <b class="blue">Directeur</b> est le seul administrateur capable de consulter toutes les actions de l'application. En revanche, le <b class="blue">Directeur</b> ne peut ni ajouter, ni modifier, ni supprimer un élément de la base de données. Etant donné que les tâches ont été déléguées à travers l'administration, comme il y a des personnes chargées du maintien de la plateforme et comme il y a des personnes chargées du bon fonctionnement interne de l'institution, le directeur lui pour modifier quoi que ce soit doit passer par le chef d'un département là où il y doit y avoir un changement, mais il ne peut que consulter.</p>
                <!-- <br><br>
                <span style="color: var(--blue); font-weight: bold;">Admin :</span><br> -->
                <p class="big-paragraph">L'<b class="blue">Admin</b> lui a le droit d'attribuer une bourse, de consulter la liste des demandes de bourses, de modifier les informations sur les écoles partenaires, de programmer un entretien avec un candidat.</p>
                <br><br>
            </p>
            <h5>2. Oublie de mot de passe</h5>
            <p class="big-paragraph">
                Afin de ne pas permettre à un intru d'entrer sur la plateforme et de changer le mot de passe d'un quelconque administrateur, pour tous ceux qui ont oublié le mot de passe, veuillez contacter un <b class="blue">Super Admin</b> afin qu'il modifie le mot de passe pour vous et que vous ayez de nouveau accès à la plateforme. Parce que seuls les <b class="blue">Super Admin</b>s sont autorisés à modifier les informations des administrateurs et des utilisateurs.
                <br><br>
            </p>
            <h5>3. Sécurité</h5>
            <p class="big-paragraph">
                Pour des raisons de sécurité, il est demandé à tous les administrateurs de ne partager le lien de l'application à personne, de ne surtout pas écrire le mot de passe de son compte sur quelques supports que ce soit et d'être sûr de vous être déconnecté après chaque session.
            </p>
        </section>
    </body>
</html>