<?php
	function access(){
		return new PDO("mysql:host=localhost;dbname=gestock;charset=utf8", "root", "");
	}
	function insert($table, $field, $values){
		$db=access();
		$db->query('INSERT INTO '.$table.'('.$field.') VALUES('.$values.')');
	}
	function read($table, $field, $condition){
		$db=access();
		$req=($condition==null)? $db->query('SELECT '.$field.' FROM '.$table.'') : $db->query('SELECT '.$field.' FROM '.$table.' WHERE '.$condition.'') ; 
		return $req;
	}
	function update($table, $field, $condition){
		$db=access(); 
		$db->query('UPDATE '.$table.' SET '.$field.' WHERE '.$condition.'');
	}
	function delete($table, $condition){
		$db=access(); 
		$db->query('DELETE FROM '.$table.' WHERE '.$condition.'');
	}

?>