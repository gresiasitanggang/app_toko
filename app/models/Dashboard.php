<?php

class Dashboard {
    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getCounts() {
        $counts = [
            'barang' => 0,
            'barang_masuk' => 0,
            'transaksi' => 0,
            'user' => 0
        ];

        $sql = "SELECT COUNT(*) AS c FROM barang";
        $counts['barang'] = (int)$this->pdo->query($sql)->fetchColumn();

        $sql = "SELECT COUNT(*) AS c FROM barang_masuk";
        $counts['barang_masuk'] = (int)$this->pdo->query($sql)->fetchColumn();

        $sql = "SELECT COUNT(*) AS c FROM transaksi";
        $counts['transaksi'] = (int)$this->pdo->query($sql)->fetchColumn();

        $sql = "SELECT COUNT(*) AS c FROM user";
        $counts['user'] = (int)$this->pdo->query($sql)->fetchColumn();

        return $counts;
    }

    public function getTransactionsByDate($days = 30) {
    
        $sql = "SELECT DATE(tgl) AS dt, COUNT(*) AS cnt, SUM(total_harga) AS total
                FROM transaksi
                WHERE DATE(tgl) >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
                GROUP BY DATE(tgl)
                ORDER BY DATE(tgl) ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':days' => $days]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $result = [];
        $start = new DateTimeImmutable('-' . $days . ' days');
        $end = new DateTimeImmutable('now');
        $period = new DatePeriod($start, new DateInterval('P1D'), $end->modify('+1 day'));

        $map = [];
        foreach ($rows as $r) {
            $map[$r['dt']] = ['count' => (int)$r['cnt'], 'total' => (float)$r['total']];
        }
        foreach ($period as $d) {
            $k = $d->format('Y-m-d');
            $result[] = [
                'date' => $k,
                'count' => isset($map[$k]) ? $map[$k]['count'] : 0,
                'total' => isset($map[$k]) ? $map[$k]['total'] : 0.0
            ];
        }
        return $result;
    }
}
