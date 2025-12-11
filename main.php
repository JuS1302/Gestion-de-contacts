<?php

require_once 'DBConnect.php';
require_once 'ContactManager.php';
require_once 'ContactManager.php';
require_once 'Command.php';

while (true) {
    $line = readline("Entrez votre commande (help pour voir toutes les commandes) : ");

    $command = new Command();

    if ($line === "list") {

      $contacts = $command->list();

      echo $contacts;


      // ^	      début de la ligne
      // detail	  le mot “detail”
      // \s+	    un ou plusieurs espaces
      // (\d+)	  un nombre (1 ou plusieurs chiffres)
      // $	      fin de la ligne

    } elseif (preg_match('/^detail\s+(\d+)$/', $line, $matches)) {


      $id = (int)$matches[1];
      $contact = $command->detail($id);

      echo $contact;


      // ^          début de la ligne
      // add        le mot “add”
      // \s+        un ou plusieurs espaces
      // ([^,]+)    capture le nom : tous les caractères sauf la virgule
      // ,          une virgule obligatoire
      // \s*        zéro ou plusieurs espaces
      // ([^,]+)    capture l’email : tous les caractères sauf la virgule
      // ,          une virgule obligatoire
      // \s*        zéro ou plusieurs espaces
      // (.+)       capture le téléphone : tout ce qu’il reste jusqu’à la fin
      // $          fin de la ligne

    } elseif (preg_match('/^add\s+([^,]+),\s*([^,]+),\s*(.+)$/', $line, $matches)) {

      $name = $matches[1];
      $email = $matches[2];
      $phone = $matches[3];

      $command->add($name, $email, $phone);


      // ^          début de la ligne
      // delete     le mot “delete”
      // \s+        un ou plusieurs espaces
      // (\d+)	    un nombre (1 ou plusieurs chiffres)
      // $          fin de la ligne

    } elseif (preg_match('/^delete\s+(\d+)$/', $line, $matches)) {

      $id = (int)$matches[1];

      $command->delete($id);

    } elseif ($line === 'help') {

      echo <<<TEXT
      - list -> lister les contacts
      - detail id -> consulter un contact
      - add prénom nom, email, numéro -> ajouter un contact
      - delete id -> supprimer un contact

      TEXT;

    } else {
      echo "Cette commande n'existe pas \n
      ";
    }
}
