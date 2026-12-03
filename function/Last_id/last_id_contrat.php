<?php
$table = $bdd->prepare("SHOW TABLE STATUS LIKE 'contrat'");
$table->execute();
$sonuc = $table->get_result();
$satir = $sonuc ? $sonuc->fetch_assoc() : null;
$LastAutoIncrement_contrat = $satir['Auto_increment'] ?? 1;
