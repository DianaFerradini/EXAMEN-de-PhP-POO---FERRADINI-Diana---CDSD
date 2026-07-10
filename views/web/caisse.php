<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caisse du jour</title>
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
                <div class="card-header">Caisse du jour</div>
                <div class="card-body">
                    <?php
                    $commandes = $commandes ?? [];
                    $total = $total ?? 0;
                    ?>

                    <div class="alert alert-success" role="alert">
                        Total encaissé : <strong><?php echo number_format($total, 0, ',', ' '); ?> FCFA</strong>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-light align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Table</th>
                                    <th>Type</th>
                                    <th>Quantité</th>
                                    <th>Prix total</th>
                                </tr>
                            </thead>
                            <tbody class="table-group-divider">
                                <?php if (empty($commandes)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">Aucune commande servie pour le moment</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($commandes as $ligne): ?>
                                        <tr class="table-light">
                                            <td scope="row"><?php echo $ligne->getId() ?></td>
                                            <td><?php echo htmlspecialchars($ligne->getNomTable()) ?></td>
                                            <td><?php echo $ligne->getTypePlat()->value ?></td>
                                            <td><?php echo $ligne->getQuantite() ?></td>
                                            <td><?php echo number_format($ligne->prixTotal(), 0, ',', ' ') ?> FCFA</td>
                                        </tr>
                                    <?php endforeach ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
