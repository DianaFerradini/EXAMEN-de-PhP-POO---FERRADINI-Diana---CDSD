<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des commandes</title>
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
                <div class="card-header">Commandes en attente</div>
                <div class="card-body">
                    <div class="d-flex justify-content-end">
                        <a name="" id="" class="btn btn-dark my-1 " href="http://localhost:8080/commande-form"
                            role="button">Nouvelle commande</a>
                    </div>

                    <?php $alert = $alert ?? ''; ?>
                    <?php if ($alert !== '') : ?>
                        <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($alert); ?></div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <?php $commandes = $commandes ?? []; ?>
                        <table class="table table-striped table-hover  table-light  align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Table</th>
                                    <th>Plat</th>
                                    <th>Quantité</th>
                                    <th>Type</th>
                                    <th>Statut</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody class="table-group-divider">
                                <?php if (empty($commandes)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">Aucune commande en attente</td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($commandes as $commande): ?>
                                    <tr class="table-light">
                                        <td scope="row"><?php echo $commande->getId() ?></td>
                                        <td><?php echo htmlspecialchars($commande->getNomTable()) ?></td>
                                        <td><?php echo htmlspecialchars($commande->getNomPlat()) ?></td>
                                        <td><?php echo $commande->getQuantite() ?></td>
                                        <td><?php echo $commande->getTypePlat()->value ?></td>
                                        <td><?php echo $commande->getStatut()->value ?></td>
                                        <td>
                                            <?php if ($commande->getStatut() === statut_enum::EN_ATTENTE): ?>
                                                <form action="http://localhost:8080/commande-servie" method="post">
                                                    <input type="hidden" name="id" value="<?php echo $commande->getId() ?>">
                                                    <button type="submit" class="btn btn-success btn-sm">Servi</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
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
