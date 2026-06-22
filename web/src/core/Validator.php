<?php
namespace App\Core;

class Validator {
    private $errors = [];

    public function validateWallet(array $data, $exist) {
        if (empty($data['telephone'])) {
            self::$errors[] = "Le numéro de téléphone est obligatoire.";
        } elseif ($exist($data['telephone'])) {
            self::$errors[] = "Ce numéro de téléphone est déjà associé à un wallet (Unique).";
        }

        if (empty($data['nom']) || empty($data['prenom'])) {
            self::$errors[] = "Le nom et le prénom du titulaire sont obligatoires.";
        }

        if (isset($data['solde']) && $data['solde'] < 0) {
            self::$errors[] = "Le solde initial doit être positif ou nul.";
        }

        return empty(self::$errors);
    }

    public function validateTransaction($type, $wallet, $montant) {
        if (!$wallet) {
            self::$errors[] = "Le numéro de téléphone associé au wallet $type n'existe pas.";
            return false;
        }

        if ($montant <= 0) {
            self::$errors[] = "Le montant doit être strictement positif.";
            return false;
        }

        if ($type === 'Retrait') {
            $frais = $montant * 0.01;
            if ($frais > 5000) $frais = 5000;
            
            if ($wallet['solde'] < ($montant + $frais)) {
                self::$errors[] = "Le montant retiré + frais (" . ($montant + $frais) . " CFA) n'est pas disponible dans le wallet.";
            }
        }

        return empty(self::$errors);
    }

    public function getErrors() {
        return self::$errors;
    }
}