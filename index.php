<?php
// CONFIGURACIÓ INICIAL
$file = 'data.json';

// 1. LÒGICA PER LLEGIR LES DADES
$transaccions = [];
if (file_exists($file)) {
    $contingut = file_get_contents($file);
    $transaccions = json_decode($contingut, true) ?? [];
}

// 2. LÒGICA PER GUARDAR (A implementar pels alumnes)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // REBRE DADES: $_POST['moneda'], $_POST['preu'], $_POST['tipus']
    $_POST['moneda'] = trim($_POST['moneda'] ?? '');
    $_POST['preu'] = floatval($_POST['preu'] ?? 0);
    $_POST['tipus'] = $_POST['tipus'] ?? 'compra';
    $moneda="Bitcoin, Ethereum, Tether, BNB, USD Coin, XRP, Cardano, Dogecoin, Polygon, Solana";
    // TODO: Validar dades (min 3 caràcters, preu > 0)
    if (strlen($_POST['moneda']) < 3) {
        die("Nom de moneda invàlid.");
    }
    if (array_search($_POST['moneda'], explode(", ", $moneda)) === false) {
        die("Moneda no permesa.");
    }
    if ($_POST['preu'] <= 0) {
        die("Preu invàlid.");
    }

    // TODO: Afegir al array $transaccions
    $transaccions[] = [
        'moneda' => $_POST['moneda'],
        'preu' => $_POST['preu'],
        'tipus' => $_POST['tipus']
    ];

    // TODO: Guardar al fitxer data.json (file_put_contents + json_encode)
    file_put_contents($file, json_encode($transaccions));

    // Redireccionar per evitar re-enviament de formulari
    header("Location: index.php");
    exit;
    }


// 3. CÀLCUL DEL TOTAL (A implementar pels alumnes)
$total = 0;
// TODO: Recórrer l'array i sumar/restar segons el tipus
foreach ($transaccions as $t) {
    if ($t['tipus'] == 'compra') {
        $total += $t['preu'];
    } else {
        $total -= $t['preu'];
    }
}
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>PHP Hackathon: Crypto Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h1 class="mb-4">💰 El meu Portfolio Cripto</h1>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="moneda" class="form-control" placeholder="Ex: Bitcoin" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="preu" class="form-control" placeholder="Preu (€)" required>
                    </div>
                    <div class="col-md-3">
                        <select name="tipus" class="form-select">
                            <option value="compra">Compra</option>
                            <option value="venda">Venda</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Afegir</button>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-striped table-hover bg-white shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>Moneda</th>
                    <th>Preu</th>
                    <th>Tipus</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transaccions as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t['moneda']) ?></td>
                        <td><?= number_format($t['preu'], 2) ?> €</td>
                        <td>
                            <span class="badge <?= $t['tipus'] == 'compra' ? 'bg-success' : 'bg-danger' ?>">
                                <?= ucfirst($t['tipus']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="table-info">
                    <td colspan="2"><strong>Valor Total de la Cartera:</strong></td>
                    <td><strong><?= number_format($total, 2) ?> €</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
</body>
</html>