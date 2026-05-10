<?php
session_start();
require_once __DIR__ . "/config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$message = "";
$resultat = null;

$products = $db->query("SELECT * FROM product");

if(isset($_POST['btn'])){
    $prod_id = $_POST['product_id'];
    $qty = (int) $_POST['quantity'];

    $stmt = $db->prepare("SELECT * FROM product WHERE prod_id=?");
    $stmt->execute([$prod_id]);
    $p = $stmt->fetch();

    if($p){

        if($qty > $p['prod_quantity']){
            $message = "Stock insuffisant ❌";
        } else {

            $prix = $p['prod_price'];
            $sous_total = $qty * $prix;
            $tva = $sous_total * 0.18;
            $total = $sous_total + $tva;

            // diminuer stock
            $stmt = $db->prepare("UPDATE product SET prod_quantity = prod_quantity - ? WHERE prod_id=?");
            $stmt->execute([$qty, $prod_id]);

            $resultat = [
                "label" => $p['prod_label'],
                "prix" => $prix,
                "qty" => $qty,
                "sous_total" => $sous_total,
                "tva" => $tva,
                "total" => $total
            ];

            $message = "Facture générée ✅";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Facture</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>🧾 Générer une facture</h2>

<form method="POST">

    <select name="product_id" required>
        <option value="">Choisir produit</option>
        <?php while($p = $products->fetch()){ ?>
            <option value="<?= $p['prod_id'] ?>">
                <?= htmlspecialchars($p['prod_label']) ?> (Stock: <?= $p['prod_quantity'] ?>)
            </option>
        <?php } ?>
    </select>

    <br><br>

    <input type="number" name="quantity" placeholder="Quantité" required>

    <br><br>

    <button type="submit" name="btn">Valider</button>

</form>

<?php if($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<?php if($resultat): ?>

<hr>

<h3>📄 FACTURE</h3>

<p>Produit : <?= htmlspecialchars($resultat['label']) ?></p>
<p>Prix unitaire : <?= $resultat['prix'] ?> FCFA</p>
<p>Quantité : <?= $resultat['qty'] ?></p>

<hr>

<p>Sous-total : <?= $resultat['sous_total'] ?> FCFA</p>
<p>TVA (18%) : <?= $resultat['tva'] ?> FCFA</p>

<h3>Total TTC : <?= $resultat['total'] ?> FCFA</h3>

<?php endif; ?>

<br>

<a href="dashboard.php">⬅ Retour dashboard</a>

</body>
</html>