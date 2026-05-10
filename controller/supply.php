<?php 
session_start();
require_once __DIR__ . "/config.php";
/*
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
//*/
$stock_id = '';
$stock_date = ''; 
$stock_quantity = ''; 
$prod_id = '';

// 🔄 Charger produits
$reqProducts = $db->query("SELECT prod_id, prod_label FROM product");

// ✅ AJOUT
if(isset($_POST['btn']) && $_POST['btn'] == 'add'){

    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $date = $_POST['date'];

    if(!empty($product_id) && !empty($quantity) && !empty($date)){

        // Ajouter supply
        $stmt = $db->prepare("INSERT INTO supply (stock_date, stock_quantity, prod_id) VALUES (?, ?, ?)");
        $stmt->execute([$date, $quantity, $product_id]);

        // Mettre à jour stock produit
        $stmt = $db->prepare("UPDATE product SET prod_quantity = prod_quantity + ? WHERE prod_id = ?");
        $stmt->execute([$quantity, $product_id]);
    }
}

// ✅ MODIFIER
if(isset($_POST['btn']) && $_POST['btn'] == 'update'){

    $id = $_POST['id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $date = $_POST['date'];

    // 🔥 récupérer ancienne quantité
    $stmt = $db->prepare("SELECT stock_quantity, prod_id FROM supply WHERE stock_id = ?");
    $stmt->execute([$id]);
    $old = $stmt->fetch();

    if($old){

        // 🔥 corriger stock produit
        $diff = $quantity - $old['stock_quantity'];

        $stmt = $db->prepare("UPDATE product SET prod_quantity = prod_quantity + ? WHERE prod_id = ?");
        $stmt->execute([$diff, $product_id]);

        // update supply
        $stmt = $db->prepare("
            UPDATE supply 
            SET stock_date=?, stock_quantity=?, prod_id=? 
            WHERE stock_id=?
        ");
        $stmt->execute([$date, $quantity, $product_id, $id]);
    }
}

// ✅ SUPPRIMER
if(isset($_GET['task']) && $_GET['task']=='suppr' && isset($_GET['id'])){

    $id = $_GET['id'];

    // récupérer quantité
    $stmt = $db->prepare("SELECT stock_quantity, prod_id FROM supply WHERE stock_id=?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();

    if($data){
        // soustraire du stock produit
        $stmt = $db->prepare("UPDATE product SET prod_quantity = prod_quantity - ? WHERE prod_id=?");
        $stmt->execute([$data['stock_quantity'], $data['prod_id']]);
    }

    // supprimer
    $stmt = $db->prepare("DELETE FROM supply WHERE stock_id=?");
    $stmt->execute([$id]);

    header("Location: supply.php");
    exit();
}

// ✅ CHARGER POUR MODIF
if(isset($_GET['task']) && $_GET['task']=='modif' && isset($_GET['id'])){

    $stmt = $db->prepare("SELECT * FROM supply WHERE stock_id=?");
    $stmt->execute([$_GET['id']]);
    $stock = $stmt->fetch();

    if($stock){
        $stock_id = $stock['stock_id'];
        $stock_date = $stock['stock_date'];
        $stock_quantity = $stock['stock_quantity'];
        $prod_id = $stock['prod_id'];
    }
}
?> 
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Ajouter / Modifier Supply</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $stock_id ?>">

    <select name="product_id" required>
        <option value="">Choisir produit</option>
        <?php while($p = $reqProducts->fetch()) { ?>
            <option value="<?= $p['prod_id'] ?>" <?= ($p['prod_id']==$prod_id)?'selected':'' ?>>
                <?= htmlspecialchars($p['prod_label']) ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <input type="date" name="date" value="<?= htmlspecialchars($stock_date) ?>" required>
    <input type="number" name="quantity" placeholder="Quantité"
           value="<?= htmlspecialchars($stock_quantity) ?>" required>

    <br><br>

    <button type="submit" name="btn" value="add">Ajouter</button>
    <button type="submit" name="btn" value="update">Modifier</button>
</form>

<h2>Tableau de stock</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Produit</th>
    <th>Date</th>
    <th>Quantité</th>
    <th>Action</th>
</tr>

<?php
$req = $db->query("
    SELECT * 
    FROM supply s
    JOIN product p ON s.prod_id = p.prod_id
    ORDER BY s.stock_id DESC
");

while($dt = $req->fetch()){
?>
<tr>
    <td><?= $dt['stock_id'] ?></td>
    <td><?= htmlspecialchars($dt['prod_label']) ?></td>
    <td><?= $dt['stock_date'] ?></td>
    <td><?= $dt['stock_quantity'] ?></td>
    <td>
        <a href="supply.php?task=modif&id=<?= $dt['stock_id'] ?>">Modifier</a> |
        <a href="supply.php?task=suppr&id=<?= $dt['stock_id'] ?>"
           onclick="return confirm('Supprimer ?')">Supprimer</a>
    </td>
</tr>
<?php } ?>

</table>
</body>
</html>