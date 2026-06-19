<!DOCTYPE html>
<html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html'); ?>
        <title>A propos | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
    <?php require('./program-files/code/html/header.html'); ?>
        <section class="main about-main">
            <h4>A propos</h4>
            <?php
                $query = "select * from about";
                $data = $db_connect -> query($query);
                foreach ($data as $item) {
                    ?>
                    <p class="big-paragraph"><?=$item[1]?></p>
                    <?php
                }
            ?>
            <!-- <p class="big-paragraph">Bienvenue à la DOBAS, une institution de premier plan qui se consacre à l'autonomisation des individus par le biais de l'éducation. En tant qu'organisation réputée offrant des bourses d'études, notre mission première est de fournir une aide financière et un soutien aux étudiants méritants qui poursuivent leurs objectifs académiques.</p>             -->
            <!-- <p class="big-paragraph">Chez la DOBAS, nous croyons fermement que chaque individu, indépendamment de ses antécédents ou de sa situation financière, devrait avoir la possibilité d'accéder à une éducation de qualité. Nous nous efforçons de combler le fossé entre le talent et les ressources en offrant des bourses qui permettent aux étudiants de libérer tout leur potentiel et de réaliser leurs rêves.</p>            
            <p class="big-paragraph">Nos programmes de bourses s'adressent à un large éventail de disciplines, ce qui permet aux étudiants de divers domaines d'études de bénéficier de notre soutien. Que vous poursuiviez des études supérieures en sciences, en lettres, en arts ou dans tout autre domaine, notre objectif est de vous donner les moyens d'exceller et d'avoir un impact durable dans le domaine que vous avez choisi.</p>            
            <p class="big-paragraph">Nous comprenons que les obstacles financiers empêchent souvent les personnes talentueuses de réaliser leurs ambitions académiques. C'est pourquoi nous travaillons avec diligence pour offrir des bourses d'études basées sur le mérite, les besoins ou une combinaison des deux. Notre processus de sélection rigoureux permet d'identifier les candidats méritants, et les bourses sont attribuées à ceux qui font preuve d'une réussite scolaire exceptionnelle, d'un potentiel de leadership et d'une véritable passion pour le domaine qu'ils ont choisi.</p>            
            <p class="big-paragraph">Au-delà de l'aide financière, la DOBAS favorise également l'émergence d'une communauté d'érudits. Nous croyons qu'il faut cultiver les talents de manière globale, en offrant des opportunités de mentorat, des événements de mise en réseau et l'accès à des ressources qui améliorent l'expérience éducative dans son ensemble. Grâce à cette approche globale, nous visons à responsabiliser les étudiants non seulement au cours de leur parcours académique, mais aussi lorsqu'ils se lancent dans une carrière réussie et deviennent des agents de changement positif au sein de leur communauté.</p>            
            <p class="big-paragraph">Rejoignez-nous à la DOBAS et ouvrez les portes de vos aspirations éducatives. Explorez nos possibilités de bourses, apprenez à connaître notre équipe dévouée et découvrez les histoires des personnes exceptionnelles dont nous avons transformé la vie. Ensemble, construisons un avenir meilleur grâce à l'éducation.</p> -->
        </section>
    <?php require('./program-files/code/html/footer.html'); ?>
    </body>
</html>