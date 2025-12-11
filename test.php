<?php

require_once 'DBConnect.php';
require_once 'ContactManager.php';
require_once 'ContactManager.php';

$db = new DBConnect();
var_dump($db->getPDO());

//---------------

$contact_manager = new ContactManager();

    $contacts = $contact_manager->findAll();

    var_dump($contacts);


//---------------


$contact_manager = new ContactManager();
$contacts = $contact_manager->findAll();

// DEBUG : pour voir si on reçoit bien un tableau d'objets Contact
var_dump($contacts);


foreach ($contacts as $contact) {
    echo $contact->toString(), PHP_EOL;
}
