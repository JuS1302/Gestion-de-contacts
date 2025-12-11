<?php

require_once 'DBConnect.php';
require_once 'Contact.php';

class ContactManager {

  function findAll(): array
  {
      // on instancie la class DBconnect
      $db = new DBConnect();
      $db->connection();
      $pdo = $db->getPDO(); // on récupère l'objet PDO

      // requête SQL pour récupérer tous les contacts
      $select = 'SELECT * FROM contacts';

      // préparation et exécution
      $query = $pdo->prepare($select);
      $query->execute();

      // on récupère les données sous forme de tableau
      $rows = $query->fetchAll(PDO::FETCH_ASSOC);

      // on contruit le tableau avec les valeurs des colonnes de la db
      $contacts = [];

      foreach ($rows as $row) {
        $contact = new Contact();

        $contact->setId($row['id']);
        $contact->setName($row['name']);
        $contact->setEmail($row['email']);
        $contact->setPhoneNumber($row['phone_number']);

        $contacts[] = $contact;

      }

    return $contacts;
  }

  public function findById(int $id)
  {

      $db = new DBConnect();
      $db->connection();
      $pdo = $db->getPDO();

      $query = $pdo->prepare('SELECT * FROM contacts WHERE id = :id');
      $query->execute(['id' => $id]);

      $row = $query->fetch(PDO::FETCH_ASSOC);

      if (!$row) {
        return null;
      }

      $contact = new Contact();
      $contact->setId($row['id']);
      $contact->setName($row['name']);
      $contact->setEmail($row['email']);
      $contact->setPhoneNumber($row['phone_number']);

      return $contact;
  }

  public function create(string $name, string $email, string $phone): void
  {
      $db = new DBConnect();
      $db->connection();
      $pdo = $db->getPDO();

      $query = $pdo->prepare(
          'INSERT INTO contacts (name, email, phone_number) VALUES (:name, :email, :phone)'
      );

      $query->execute([
          'name'  => $name,
          'email' => $email,
          'phone' => $phone
      ]);
  }

  public function delete(?int $id): void
  {
      $db = new DBConnect();
      $db->connection();
      $pdo = $db->getPDO();

      $query = $pdo->prepare(
          'DELETE FROM contacts WHERE id = :id'
      );

      $query->execute(['id' => $id]);
  }
}

?>
