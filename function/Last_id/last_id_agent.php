<?php
$table = $bdd->prepare("SHOW TABLE STATUS LIKE 'agent'");
$table->execute();
$sonuc = $table->get_result();
$satir = $sonuc ? $sonuc->fetch_assoc() : null;
$LastAutoIncrement_agent = $satir['Auto_increment'] ?? 1;
