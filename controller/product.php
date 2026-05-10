<?php
	function product(){
		$prod_id = ''; $prod_label = ''; $prod_quantity = ''; $prod_price = '';

		if(isset($_POST['btn']) && $_POST['btn'] == 'add'){
			$table='product'; $field='prod_label, prod_qt, prod_price'; $value='"'.$_POST['label'].'", "'.$_POST['quantity'].'", "'.$_POST['price'].'"';
			insert($table, $field, $value);
		}elseif(isset($_POST['btn']) && $_POST['btn'] == 'update'){
			$table='product'; $field='prod_label="'.$_POST['label'].'", prod_quantity="'.$_POST['quantity'].'", prod_price="'.$_POST['price'].'"'; $condition='prod_id="'.$_POST['id'].'"';
			update($table, $field, $condition);
		}
		
		if(isset($_GET['task']) && $_GET['task'] == 'modif' && isset($_GET['id'])){
			//$prod_id = $p['prod_id']; $prod_label = $p['prod_label']; $prod_quantity = $p['prod_quantity']; $prod_price = $p['prod_price'];
		}elseif(isset($_GET['task']) && $_GET['task'] == 'suppr' && isset($_GET['id'])){
			$table='product'; $condition='prod_id ="'.$_GET['id'].'"';
			delete($table, $condition);
		}	
	
		$table='product'; $field='*'; $condition=null;
		$req = read($table, $field, $condition);
		require './view/product.html';
	}
?>