<?php
$table = $bdd->prepare("SHOW TABLE STATUS LIKE 'facture'");
$table->execute();
$sonuc = $table->get_result();
$satir = $sonuc ? $sonuc->fetch_assoc() : null;
$LastAutoIncrement_facture = $satir['Auto_increment'] ?? 1;
