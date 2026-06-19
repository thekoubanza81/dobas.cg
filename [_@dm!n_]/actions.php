<?php
    session_start();
    require('@@db-connect.php');
    require('functions.php');
    isAdminConnected();
?><!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html') ?>
        <title>Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('./program-files/code/html/header.html') ?>
        <section class="admin-main actions">
            <?php if (isset($_SESSION['message'])): ?>
                <?php foreach ($_SESSION['message'] as $type => $value): ?>
                    <div class="window-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></div>
                <?php endforeach; ?>
                <?php unset($_SESSION['message']); ?>
            <?php endif; ?>
            <h4 class="main-title">Actions</h4>
            <div class="grid actions">
                <div class="box">
                    <h3>Créer un admin</h3>
                    <a href="actions/creer-un-admin.php"><button href="more">Go</button></a>
                </div>
                <div class="box">
                    <h3>Ajouter un announce</h3>
                    <a href="actions/ajouter-une-annonce.php"><button href="more">Go</button></a>
                </div>
                <div class="box">
                    <h3>Ajouter une école</h3>
                    <a href="actions/ajouter-une-ecole.php"><button href="more">Go</button></a>
                </div>
                <div class="box">
                    <h3>Envoyer un message</h3>
                    <a href="actions/envoyer-un-message.php"><button href="more">Go</button></a>
                </div>
                <div class="box">
                    <h3>Attribuer une bourse</h3>
                    <a href="actions/attribuer-une-bourse.php"><button href="more">Go</button></a>
                </div>
                <div class="box">
                    <h3>Modifier la FAQ</h3>
                    <a href="actions/modifier-la-faq.php"><button href="more">Go</button></a>
                </div>
                <!-- <div class="box">
                    <h3>Ajouter une filière</h3>
                    <a href="actions/ajouter-un-cours.php"><button href="more">Go</button></a>
                </div> -->
                <div class="box">
                    <h3>Modifier les utilisateurs</h3>
                    <a href="actions/modifier-les-utilisateurs.php"><button href="more">Go</button></a>
                </div>
                <!-- <div class="box">
                    <h3>Ajouter un domaine d'étude</h3>
                    <a href="actions/ajouter-un-domaine-d'etude.php"><button href="more">Go</button></a>
                </div> -->
                <!-- <div class="box">
                    <h3></h3>
                    <a href="actions/.php"><button href="more">Go</button></a>
                </div> -->
                <div class="box">
                    <h3>Ajouter un témoignage</h3>
                    <a href="actions/ajouter-un-temoignage.php"><button href="more">Go</button></a>
                </div>
                <div class="box">
                    <h3>Gérer les étudiants</h3>
                    <a href="actions/gerer-les-etudiants.php"><button href="more">Go</button></a>
                </div>
                <div class="box">
                    <h3>Mettre à jour la description</h3>
                    <a href="actions/modifier-la-description.php"><button href="more">Go</button></a>
                </div>
                <div class="box">
                    <h3>Programmer un entretien</h3>
                    <a href="actions/programmer-un-entretien.php"><button href="more">Go</button></a>
                </div>
                <div class="box">
                    <h3>Gérer les demandes</h3>
                    <a href="actions/gerer-les-demandes.php"><button href="more">Go</button></a>
                </div>
                <div class="box">
                    <h3>Mettre à jour les termes et conditions</h3>
                    <a href="actions/modifier-les-termes-et-conditions.php"><button href="more">Go</button></a>
                </div>
                <div class="box">
                    <h3>Mettre à jour les politiques de confidentialité</h3>
                    <a href="actions/modifier-les-politiques-de-confidentialite.php"><button href="more">Go</button></a>
                </div>
                <!-- <div class="box">
                    <h3></h3>
                    <a href="actions/modifier-le-manuel.php"><button href="more">Go</button></a>
                </div> -->
            </div>
        </section>
    </body>
</html>