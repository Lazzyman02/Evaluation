<?php
namespace App\Service;

use App\Repository\UserRepository;
use App\Repository\ClientRepository;
use App\Entity\WalletEntity;
use App\Entity\TransactionEntity;
use App\Core\Validator;
use Exception;

class UserService {
    private UserRepository $walletRepo;
    private ClientRepository $transactionRepo;

    public function __construct() {
    }
}