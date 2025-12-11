<?php

require_once 'DBConnect.php';
require_once 'ContactManager.php';
require_once 'ContactManager.php';

class Command {

  private ContactManager $contactManager;

  public function __construct()
  {
    $this->contactManager = new ContactManager();
  }

  public function list() :void
  {
    $contacts = $this->contactManager->findAll();

      foreach ($contacts as $contact) {
        echo $contact, PHP_EOL;
      }
  }


  public function detail(?int $id) :void
  {
    $contact = $this->contactManager->findById($id);

    if ($contact === null) {
      echo "Aucun contact trouvé avec l'id $id\n";
      return;
    }

    echo $contact, PHP_EOL;
  }


  public function add(string $name, string $email, string $phone): void
  {
    $this->contactManager->create($name, $email, $phone);

    echo "Contact ajouté\n";
  }


  public function delete(?int $id) :void
  {
    $this->contactManager->delete($id);

    echo "Contact supprimé\n";
  }
}

?>
