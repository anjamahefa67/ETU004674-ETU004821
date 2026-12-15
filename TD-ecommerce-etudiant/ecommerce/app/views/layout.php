<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($titre) ?></title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <!-- ... les autres CSS du template, avec / au début ... -->
</head>
<body>
<?= $header ?>
<?= $contenu ?>
<?= $footer ?>
<script src="/assets/js/jquery-2.1.0.min.js"></script>
<!-- ... les autres scripts du template, avec / au début ... -->
</body>
</html>