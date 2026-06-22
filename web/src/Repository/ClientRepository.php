<?php
namespace App\Repository;

use App\Core\Repository;
use App\Entity\TransactionEntity;

class ClientRepository extends Repository {

    public function createTransaction(TransactionEntity $transaction): bool {
        $db = $this->getDB();
        $stmt = $db->prepare("INSERT INTO transactions (code, montant, type_transaction, wallet_id) VALUES (?, ?, ?, ?)");
        return $stmt->execute([
            $transaction->getCode(),
            $transaction->getMontant(),
            $transaction->getTypeTransaction(),
            $transaction->getWalletId()
        ]);
    }

    public function getAllTransactions(): array {
        $db = $this->getDB();
        $stmt = $db->prepare("
            SELECT *, w.telephone, w.nom, w.prenom 
            FROM transactions t 
            JOIN wallets w ON t.wallet_id = w.id 
            ORDER BY t.date_heure DESC
        ");
        $rows = $stmt->fetchAll();
        
        $transactions = [];
        foreach ($rows as $transac) {
            $tran = new TransactionEntity();
            $tran->setId($transac['id']);
            $tran->setCode($transac['code']);
            $tran->setMontant($transac['montant']);
            $tran->setTypeTransaction($transac['type_transaction']);
            $tran->setDateHeure($transac['date_heure']);
            $tran->setWalletId($transac['wallet_id']);
            $tran->setTitulaireNom($transac['nom'], $transac['prenom']);
            $tran->setTitulaireTelephone($transac['telephone']);
            
            $transactions[] = $tran;
        }
        return $transactions;
    }
}