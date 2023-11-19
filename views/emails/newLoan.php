<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Nouvel Emprunt</title>
</head>
<body>
    <p>
        Cher(e) <?= $nomEmprunteur ?>,
    </p>
    <p>
        Nous vous remercions d'avoir emprunté un article à la médiathèque MédiaTout.
        Voici les Détails de votre emprunt :
    </p>
    <ul>
        <li><strong>Date de l'emprunt : </strong> <?= $dateEmprunt ?></li>
        <li><strong>Titre de l'Oeuvre : </strong> <?= $oeuvre ?></li>
    </ul>
    <p>
        La date d'échéance pour le retour de cet article est le <strong><?= $dateRetour ?></strong>.
        Veuillez vous assurez de retourner l'article à la médiathèque à cette date pour éviter tout retard ou pénalité.
    </p>
    <p>
        Merci de votre confiance en notre médiathèque.
    </p>
    <p>
        Cordialement, l'Équipe de la Médiathèque MediaTout.
    </p>
</body>
</html>