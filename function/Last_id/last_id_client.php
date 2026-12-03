<?php
$table = $bdd->prepare("SHOW TABLE STATUS LIKE 'client'");
$table->execute();
$sonuc = $table->get_result();
$satir = $sonuc ? $sonuc->fetch_assoc() : null;
$LastAutoIncrement_client = $satir['Auto_increment'] ?? 1;
