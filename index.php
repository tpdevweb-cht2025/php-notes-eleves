<?php


//Tableau de notes
$notesEleves = [
    "Alvin" => 13,
    "Diego" => 6.5,
    "Mathilde" => 12,
    "Frederico" => 6.5,
    "Hatem" => 17,
    "Louis" => 8.5,
];


// Lui ajouter les valeurs suivantes
// • Alain : 12.5
// • Virginie : 14
// • Louison : 11
$notesEleves["Alain"] = 12.5;
$notesEleves["Virginie"] = 14;
$notesEleves["Louison"] = 11;

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>EXERCICE SUR LES STRUCTURES DE CONTROLE</h1>
    <p>Moyenne des notes de 4<sup>ème</sup> D</p>
    <!-- Afficher via la boucle foreach la moyenne de chacun des élèves de la classe -->
    <h3>Moyenne par élève :</h3>
    <ul>
        <?php foreach ($notesEleves as $nom => $note) : ?>
            <li>La moyenne de l'élève <?php echo $nom; ?> est de <?php echo $note; ?> / 20</li>
        <?php endforeach; ?>
    </ul>
    <!-- Calculez la moyenne générale de la classe en utilisant en utilisant le tableau $notesEleves complet -->
    <h3>Moyenne générale de la classe :</h3>
    <p>La moyenne générale est de :
        <?php
        // Moyenne générale de la classe;
        $moyenneAvecAlvin = array_sum($notesEleves) / count($notesEleves);
        echo round($moyenneAvecAlvin, 2);
        ?>
    </p>
    <p>
        <!-- // Retirez Alvin du tableau de notes -->
        <?php
        // On retire Alvin 
        unset($notesEleves["Alvin"]);
        ?>
    </p>
    <p>Sans Alvin, la moyenne générale est de :
        <!-- // Ré-effectuez et affichez la nouvelle moyenne de classe en dessous de la moyenne précédente. -->
        <?php
        // On refait la moyenne sans Alvin
        $moyenneSansAlvin = array_sum($notesEleves) / count($notesEleves);
        echo round($moyenneSansAlvin, 2);
        ?>
    </p>
    <?php
    // Colorions les notes de chacun des élèves en fonction de leur moyenne, toujours dans notre boucle, voici les correspondances :
    // En dessous de 10, afficher la moyenne en rouge
    // De 10 inclus à 12, en orange
    // De 12 inclus à 14.7, en bleu
    // Au dessus de 14.7, en vert
    // La moyenne générale héritera des mêmes réglages
    ?>
    <ul>
        <?php foreach ($notesEleves as $nom => $note) {
            if ($note < 10) {
                $color = "red";
            } elseif ($note >= 10 && $note < 12) {
                $color = "orange";
            } elseif ($note >= 12 && $note < 14.7) {
                $color = "blue";
            } else {
                $color = "green";
            }
            // $color = match (true) {
            //     $note < 10 => "red",
            //     $note >= 10 && $note < 12 => "orange",
            //     $note >= 12 && $note < 14.7 => "blue",
            //     default => "green"
            // };
            echo "<li>$nom : <span style='color: $color'>$note</span></li>";
        } ?>
    </ul>

</body>

</html>