<?php

require_once 'DBConnect.php';
require_once 'ContactManager.php';

Class Contact {

  private ?int $id = null;
  private ?string $name = null;
  private ?string $email = null;
  private ?string $phone_number = null;


  // GET

  public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getPhoneNumber(): ?string
    {
        return $this->phone_number;
    }


    // SET

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function setPhoneNumber(?string $phone_number): void
    {
        $this->phone_number = $phone_number;
    }

    // to string

    public function __toString(): string
    {
        return "Contact {$this->id} : {$this->name} – {$this->email} – {$this->phone_number}";
    }
}

?>
