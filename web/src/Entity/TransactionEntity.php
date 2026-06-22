<?php
namespace App\Entity;

class TransactionEntity {
    private ?int $id;
    private string $code;
    private float $montant;
    private string $typeTransaction;
    private string $dateHeure;
    private int $walletId;
    
    private ?string $titulaireNom = null;
    private ?string $titulaireTelephone = null;

    public function __construct(){
    }

    
    public function getId(): ?int { 
        return $this->id; 
    }

    public function setId(int $id): void { 
        $this->id = $id; 
    }

    public function setCode(string $code): void { 
        $this->code = $code; 
    }

    public function getCode(): string { 
        return $this->code; 
    }
    public function getMontant(): float { 
        return $this->montant; 
    }

    public function setMontant(float $montant): void { 
        $this->montant = $montant; 
    }

    public function setTypeTransaction(string $typeTransaction): void { 
        $this->typeTransaction = $typeTransaction; 
    }

    public function getTypeTransaction(): string { 
        return $this->typeTransaction; 
    }

    public function setDateHeure(string $dateHeure): void { 
        $this->dateHeure = $dateHeure; 
    }

    public function getDateHeure(): string { return $this->dateHeure;
    }

    public function setWalletId(int $walletId): void { 
        $this->walletId = $walletId; 
    }

    public function getWalletId(): int { 
        return $this->walletId; 
    }

    public function getTitulaireNom(): ?string { 
        return $this->titulaireNom; 
    }

    public function setTitulaireNom(string $nom, string $prenom): void {
        $this->titulaireNom = $prenom . ' ' . $nom;
    }

    public function getTitulaireTelephone(): ?string { 
        return $this->titulaireTelephone; 
    }

    public function setTitulaireTelephone(string $telephone): void {
        $this->titulaireTelephone = $telephone;
    }
}