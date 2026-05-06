<?php
require_once 'Database.php';

class Pembelian extends Database {

    private $table = 'pembelian_bahanbaku';

    public function __construct() {
        parent::__construct();
    }

    public function createPembelian($data) {

        $sql = "
            INSERT INTO $this->table
            (id_bahan, jumlah_beli, harga, total_harga, tgl_beli)
            VALUES (?, ?, ?, ?, ?)
        ";

        $stmt = $this->connection->prepare($sql);

        if (!$stmt) {
            die("SQL ERROR: " . $this->connection->error);
        }

        $stmt->bind_param(
            "iiiis",
            $data['id_bahan'],
            $data['jumlah_beli'],
            $data['harga'],
            $data['total_harga'],
            $data['tgl_beli']
        );

        return $stmt->execute();
    }

    public function getPembelianByBahanId($id_bahan)
    {
        $sql = "SELECT * FROM $this->table WHERE id_bahan = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id_bahan);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updatePembelianByBahanId($id_bahan, $data)
    {
        $sql = "UPDATE $this->table 
                SET jumlah_beli = ?, harga = ?, total_harga = ?, tgl_beli = ?
                WHERE id_bahan = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param(
            "iiisi",
            $data['jumlah_beli'],
            $data['harga'],
            $data['total_harga'],
            $data['tgl_beli'],
            $id_bahan
        );

        return $stmt->execute();
    }

    public function deletePembelian($id_bahan) {
    // ...
        $stmt = $this->connection->prepare("DELETE FROM pembelian_bahanbaku WHERE id_bahan = ?"); 
        $stmt->bind_param("i", $id_bahan); 
        return $stmt->execute();
    }

    /**
     * Ambil riwayat pembelian per rentang tanggal.
     */
    public function getPembelianRange($startDate, $endDate) {
        $sql = "SELECT pb.*, b.nama_bahan 
                FROM {$this->table} pb
                LEFT JOIN bahan_baku b ON pb.id_bahan = b.id_bahan
                WHERE pb.tgl_beli BETWEEN ? AND ?
                ORDER BY pb.tgl_beli DESC, pb.id_pembelian DESC";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getTotalPembelianRange($startDate, $endDate) {
            $sql = "SELECT SUM(total_harga) AS total 
                    FROM {$this->table} 
                    WHERE tgl_beli BETWEEN ? AND ?";
            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param("ss", $startDate, $endDate);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            return $result['total'] ?? 0;
        }

    public function getPembelianByPeriode($periode = 'custom', $startInput = null, $endInput = null) {
        if ($periode === 'minggu') {
            if ($startInput && $endInput) {
                $start = $startInput;
                $end   = $endInput;
            } else {
                $start = date('Y-m-d', strtotime('monday this week'));
                $end   = date('Y-m-d', strtotime('sunday this week'));
            }
        } elseif ($periode === 'bulan') {
            if ($startInput) {
                $start = date('Y-m-01', strtotime($startInput));
                $end   = date('Y-m-t', strtotime($startInput));
            } else {
                $start = date('Y-m-01');
                $end   = date('Y-m-t');
            }
        } else { // custom
            $start = $startInput ?? date('Y-m-01');
            $end   = $endInput ?? date('Y-m-d');
        }

        $data  = $this->getPembelianRange($start, $end);
        $total = $this->getTotalPembelianRange($start, $end);

        return [
            'data'  => $data,
            'total' => $total,
            'start' => $start,
            'end'   => $end
        ];
    }



}

?>
