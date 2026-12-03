<?php
$table = $bdd->prepare("SHOW TABLE STATUS LIKE 'devis'");
$table->execute();
$sonuc = $table->get_result();
$satir = $sonuc ? $sonuc->fetch_assoc() : null;
$LastAutoIncrement_devis = $satir['Auto_increment'] ?? 1;
