<?php

namespace App\Modules\Developer\Models;

use CodeIgniter\Model;
use RuntimeException;

class ModelModules extends Model
{
    /** @return array<int, array<string, mixed>> */
    public function getDatacatalog(string $location, string $source): array
    {
        $query = <<<'SQL'
            SELECT
                A.MODULES_ID,
                A.MODULES_NAME,
                A.MODULES_HEADER_ID,
                A.PARENT,
                A.PACKAGE,
                A.DEF_CONTROLLER,
                A.ICON,
                A.AKTIF,
                A.URUT
            FROM SR01_GEN_MODULES_MS A
            WHERE A.LOKASI_ID = ?
                AND A.SOURCECODE = ?
            ORDER BY A.URUT, A.MODULES_ID
            SQL;

        $recordset = $this->db->query($query, [$location, $source]);
        if ($recordset === false) {
            throw new RuntimeException('Query katalog menu gagal.');
        }

        return $recordset->getResultArray();
    }
    public function updateCatalog(string $id, array $data): bool
    {
        return $this->db->table('SR01_GEN_MODULES_MS')
            ->where('LOKASI_ID', '001')
            ->where('SOURCECODE', 'SATUSEHAT')
            ->where('MODULES_ID', $id)
            ->update($data);
    }
}
