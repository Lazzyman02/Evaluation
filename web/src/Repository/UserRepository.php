<?php
namespace App\Repository;

use App\Core\Repository;
use App\Entity\WalletEntity;

class UserRepository extends Repository {
    
    public function findByTelephone(string $telephone): ?WalletEntity {
        $db = $this->getDB();
        $stmt = $db->prepare("SELECT * FROM wallets WHERE telephone = ?");
        $stmt->execute([$telephone]);
        $row = $stmt->fetch();

        if (!$row) return null;

        return new WalletEntity();
    }
    
    public function create(): bool {
        $db = $this->getDB();
        $stmt = $db->prepare("INSERT INTO wallets (code, telephone, nom, prenom, solde) VALUES (?, ?, ?, ?, ?)");
        $wallet= new WalletEntity();
        return $stmt->execute([
            $wallet->getCode(),
            $wallet->getTelephone(),
            $wallet->getNom(),
            $wallet->getPrenom(),
            $wallet->getSolde()
        ]);
    }
    public function updateSolde(WalletEntity $wallet): bool {
        $db = $this->getDB();
        $stmt = $db->prepare("UPDATE wallets SET solde = ? WHERE id = ?");
        return $stmt->execute([$wallet->getSolde(), $wallet->getId()]);
    }
}