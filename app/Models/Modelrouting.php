<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;

class Modelrouting extends Model
{
    /**
     * @return array<string, string> Label menu dengan rute terdaftar sebagai key.
     */
    public function menu(string $userid, array $getRoutes): array
    {
        $sql = <<<'SQL'
            SELECT A.*
            FROM SR01_GEN_MODULES_MS A
            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.SOURCECODE = 'SATUSEHAT'
            ORDER BY A.URUT, A.MODULES_ID
            SQL;

        $query = $this->db->query($sql);
        if ($query === false) {
            throw new RuntimeException('Query katalog menu gagal.');
        }

        $items = [];
        foreach ($query->getResultArray() as $row) {
            $row        = array_change_key_case($row, CASE_UPPER);
            $package    = trim((string) ($row['PACKAGE'] ?? ''), " /");
            $controller = trim((string) ($row['DEF_CONTROLLER'] ?? ''), " /");
            $route      = strtolower(trim($package . '/' . $controller, '/'));
            $label      = trim((string) ($row['MODULES_NAME'] ?? ''));

            if ($label !== '' && preg_match('~\A[a-z0-9_-]+(?:/[a-z0-9_-]+)*\z~', $route) && isset($getRoutes[$route]) && ! isset($items[$route])) {
                $items[$route] = $label;
            }
        }

        return $items;
    }

    /** @return array<int, array<string, mixed>> */
    public function catalog(string $userid): array
    {
        $sql = <<<'SQL'
            SELECT A.*
            FROM SR01_GEN_MODULES_MS A
            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.SOURCECODE = 'SATUSEHAT'
            ORDER BY A.URUT, A.MODULES_ID
            SQL;

        $query = $this->db->query($sql);
        if ($query === false) {
            throw new RuntimeException('Query katalog menu gagal.');
        }

        return array_map(static fn (array $row): array => array_change_key_case($row, CASE_LOWER), $query->getResultArray());
    }
}
