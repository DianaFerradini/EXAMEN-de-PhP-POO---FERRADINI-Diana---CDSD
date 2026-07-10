<?php require_once dirname(__DIR__) . "/entity/type_plat_enum.php"; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle commande</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php
    require_once __DIR__ . "/header.php";
    ?>

    <main>
        <div class="container">
            <div class="card">
                <div class="card-header">Prise de commande</div>
                <div class="card-body">
                    <?php
                    $errors = $errors ?? [];
                    $oldData = $oldData ?? [];
                    $alert = $alert ?? '';
                    ?>
                    <?php if ($alert !== '') : ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo htmlspecialchars($alert); ?>
                        </div>
                    <?php endif; ?>
                    <form action="http://localhost:8080/commande-create" method="post">
                        <div class="mb-3">
                            <label for="nom_table" class="form-label">Table</label>
                            <input
                                type="text"
                                class="form-control"
                                name="nom_table"
                                id="nom_table"
                                placeholder="ex : Table 4"
                                value="<?php echo isset($errors['nom_table']) ? '' : htmlspecialchars($oldData['nom_table'] ?? ''); ?>" />
                            <small class="form-text text-body-secondary">
                                <?php echo $errors['nom_table'] ?? ''; ?>
                            </small>
                        </div>
                        <div class="mb-3">
                            <label for="nom_plat" class="form-label">Plat</label>
                            <input
                                type="text"
                                class="form-control"
                                name="nom_plat"
                                id="nom_plat"
                                value="<?php echo isset($errors['nom_plat']) ? '' : htmlspecialchars($oldData['nom_plat'] ?? ''); ?>" />
                            <small class="form-text text-body-secondary">
                                <?php echo $errors['nom_plat'] ?? ''; ?>
                            </small>
                        </div>
                        <div class="mb-3">
                            <label for="quantite" class="form-label">Quantité</label>
                            <input
                                type="number"
                                class="form-control"
                                name="quantite"
                                id="quantite"
                                min="1"
                                value="<?php echo isset($errors['quantite']) ? '' : htmlspecialchars($oldData['quantite'] ?? ''); ?>" />
                            <small class="form-text text-body-secondary">
                                <?php echo $errors['quantite'] ?? ''; ?>
                            </small>
                        </div>
                        <div class="mb-3">
                            <label for="type_plat" class="form-label">Type de plat</label>
                            <select class="form-select" name="type_plat" id="type_plat">
                                <option value="">-- Choisir --</option>
                                <?php foreach (type_plat_enum::cases() as $case) : ?>
                                    <option value="<?php echo $case->value; ?>"
                                        <?php echo (($oldData['type_plat'] ?? '') === $case->value) ? 'selected' : ''; ?>>
                                        <?php echo $case->value; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="form-text text-body-secondary">
                                <?php echo $errors['type_plat'] ?? ''; ?>
                            </small>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            Enregistrer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
