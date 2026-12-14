<?php

namespace App\Modules\Mapping\Models;

use CodeIgniter\Model;

class ModelLocation extends Model
{
    public function getDatalocation(): array
    {
        $query = "
            SELECT
                A.VALUE,
                A.NAME,
                A.DESCRIPTION,
                A.PARTOF,
                A.TYPE,
                A.STATUS,
                A.FLOOR,
                A.AKTIF,
                A.SATUSEHAT_ID
            FROM SR01_SATUSEHAT_LOCATION A
            WHERE A.LOKASI_ID = ?
            ORDER BY A.NAME, A.VALUE
        ";
        $recordset = $this->db->query($query, ['001']);
        return $recordset->getResultArray();
    }

    public function matchesLocation(string $id): bool
    {
        return $this->db->table('SR01_SATUSEHAT_LOCATION')->where('LOKASI_ID', '001')->where('SATUSEHAT_ID', $id)->countAllResults() === 1;
    }

    public function updateLocation(string $id, array $data): bool
    {
        return $this->db->table('SR01_SATUSEHAT_LOCATION')->where('LOKASI_ID', '001')->where('SATUSEHAT_ID', $id)->update($data);
    }
}
