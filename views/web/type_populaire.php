<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plat le plus populaire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php
    require_once __DIR__ . "/header.php";
    ?>

    <main>
        <div class="container mt-5">
            <div class="card">
                <div class="card-header">Type de plat le plus populaire</div>
                <div class="card-body">
                    <?php $type_populaire = $type_populaire ?? []; ?>

                    <?php if (empty($type_populaire)): ?>
                        <div class="alert alert-secondary" role="alert">
                            Aucune commande enregistrée pour le moment
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info" role="alert">
                            Le plat le plus commandé est <strong><?php echo htmlspecialchars($type_populaire['type']); ?></strong>
                            avec <strong><?php echo $type_populaire['quantite']; ?></strong> unités vendues.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
