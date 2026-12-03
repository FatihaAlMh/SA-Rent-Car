<?php
$table = $bdd->prepare("SHOW TABLE STATUS LIKE 'vehicule'");
$table->execute();
$sonuc = $table->get_result();
$satir = $sonuc ? $sonuc->fetch_assoc() : null;
$LastAutoIncrement_vehicule = $satir['Auto_increment'] ?? 1;
