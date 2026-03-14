<?php

declare(strict_types=1);

namespace TokenPay;

final class UserStore
{
    private const DATA_FILE = __DIR__ . '/../data/users.json';
    private const DEFAULT_BALANCE = 1000;
    private const MAX_USERS = 1000;

    /** @var array<int, array{id: int, amount: int, transactionHistory: array<int, array{amount: int, fromId: int, toId: int, description: string}>}> */
    private array $users = [];

    public function __construct()
    {
        $this->load();
    }

    private function load(): void
    {
        if (is_file(self::DATA_FILE)) {
            $json = file_get_contents(self::DATA_FILE);
            if ($json === false) {
                throw new \RuntimeException('Tilidataa ei voitu lukea: ' . self::DATA_FILE);
            }
            $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
            $raw = $data['users'] ?? [];
            $this->users = [];
            foreach ($raw as $key => $u) {
                $id = (int) ($u['id'] ?? $key);
                if ($id >= 1 && $id <= self::MAX_USERS) {
                    $this->users[$id] = [
                        'id' => $id,
                        'amount' => (int) ($u['amount'] ?? self::DEFAULT_BALANCE),
                        'transactionHistory' => is_array($u['transactionHistory'] ?? null) ? $u['transactionHistory'] : [],
                    ];
                }
            }
            if ($this->users === []) {
                $this->initializeUsers();
                $this->save();
            }
            return;
        }
        $this->initializeUsers();
        $this->save();
    }

    private function initializeUsers(): void
    {
        for ($id = 1; $id <= self::MAX_USERS; $id++) {
            $this->users[$id] = [
                'id' => $id,
                'amount' => self::DEFAULT_BALANCE,
                'transactionHistory' => [],
            ];
        }
    }

    private function save(): void
    {
        $dir = dirname(self::DATA_FILE);
        if (!is_dir($dir)) {
            if (!@mkdir($dir, 0755, true)) {
                throw new \RuntimeException('Tilidata-kansiota ei voitu luoda: ' . $dir);
            }
        }
        $json = json_encode(['users' => $this->users], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $written = @file_put_contents(self::DATA_FILE, $json, LOCK_EX);
        if ($written === false || $written !== strlen($json)) {
            throw new \RuntimeException('Tilien tallennus epäonnistui. Tarkista että data-kansio on kirjoitettavissa (esim. chmod 775 data).');
        }
    }

    public function getUserById(int $id): ?array
    {
        if ($id < 1 || $id > self::MAX_USERS) {
            return null;
        }
        return $this->users[$id] ?? null;
    }

    public function userExists(int $id): bool
    {
        return isset($this->users[$id]);
    }

    /**
     * @return array{success: bool, error?: string}
     */
    public function transfer(int $fromUserId, int $toUserId, int $amount): array
    {
        if ($amount <= 0) {
            return ['success' => false, 'error' => 'Summan tulee olla positiivinen.'];
        }
        $from = $this->getUserById($fromUserId);
        $to = $this->getUserById($toUserId);
        if (!$from || !$to) {
            return ['success' => false, 'error' => 'Tiliä ei löydy.'];
        }
        if ($from['amount'] < $amount) {
            return ['success' => false, 'error' => 'Saldo ei riitä.'];
        }
        if ($fromUserId === $toUserId) {
            return ['success' => false, 'error' => 'Et voi siirtää omalle tilillesi.'];
        }

        $this->users[$fromUserId]['amount'] -= $amount;
        $this->users[$toUserId]['amount'] += $amount;

        $tx = [
            'amount' => $amount,
            'fromId' => $fromUserId,
            'toId' => $toUserId,
            'description' => "Siirto tililtä {$fromUserId} tilille {$toUserId}",
        ];

        $this->users[$fromUserId]['transactionHistory'][] = $tx;
        $this->users[$toUserId]['transactionHistory'][] = $tx;

        $this->save();
        return ['success' => true];
    }

    /** @return array<int, array{id: int, amount: int, transactionHistory: array}> */
    public function getAllUsers(): array
    {
        return $this->users;
    }
}
