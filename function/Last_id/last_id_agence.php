<?php
$table = $bdd->prepare("SHOW TABLE STATUS LIKE 'agence'");
$table->execute();
$sonuc = $table->get_result();
$satir = $sonuc ? $sonuc->fetch_assoc() : null;
$LastAutoIncrement_agence = $satir['Auto_increment'] ?? 1;
