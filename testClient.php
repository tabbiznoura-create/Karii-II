<?php

require_once "classes/Client.php";

$client1 = new Client("Amrani", "Sara");
$client2 = new Client("Bennani", "Karim");


echo $client1->nomComplet();
echo '<br>';
echo $client2->nomComplet();

?>