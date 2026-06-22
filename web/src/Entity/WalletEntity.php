<?php
namespace App\Entity;

class WalletEntity {
    private ?int $id;
    private string $code;
    private string $telephone;
    private string $nom;
    private string $prenom;
    private float $solde;

    public function __construct(){
    }
    public function getId(): ?int { 
        return $this->id; 
    }
    public function setId(int $id): void { 
        $this->id = $id; 
    }
    public function getCode(): string { 
        return $this->code; 
    }
    public function setCode(string $code): void { 
        $this->code = $code; 
    }
    public function getTelephone(): string { 
        return $this->telephone; 
    }
    public function setTelephone(string $telephone): void { 
        $this->telephone = $telephone; 
    }
    public function getNom(): string { 
        return $this->nom; 
    }
    public function setNom(string $nom): void { 
        $this->nom = $nom; 
    }
    public function getPrenom(): string { 
        return $this->prenom; 
    }
    public function setPrenom(string $prenom): void { 
        $this->prenom = $prenom; 
    }
    public function getSolde(): float { 
        return $this->solde; 
    }
    public function setSolde(float $solde): void { 
        $this->solde = $solde; 
        }
}