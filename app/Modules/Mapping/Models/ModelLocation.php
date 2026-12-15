<?php

namespace App\Modules\Mapping\Models;

use CodeIgniter\Model;

class ModelLocation extends Model
{
    public function getDataroom(?string $roomId = null): array
    {
        $query = "
            SELECT
                A.RUANGRWT_ID
            FROM SR01_MED_RUANG_PRWT A
            WHERE A.LOKASI_ID = ?
                AND (? IS NULL OR A.RUANGRWT_ID = ?)
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_LOCATION B
                    WHERE B.VALUE = A.RUANGRWT_ID
                )
            ORDER BY A.RUANGRWT_ID
        ";
        $recordset = $this->db->query($query, ['001', $roomId, $roomId]);
        return $recordset->getResultArray();
    }

    public function createRoomLocation(array $data): bool
    {
        return $this->db->table('SR01_SATUSEHAT_LOCATION')->insert($data);
    }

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

    public function getDatalocationdetail(string $id): array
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
                AND A.SATUSEHAT_ID = ?
        ";
        $recordset = $this->db->query($query, ['001', $id]);
        return $recordset->getResultArray();
    }

    public function updateLocation(string $id, array $data): bool
    {
        return $this->db->table('SR01_SATUSEHAT_LOCATION')->where('LOKASI_ID', '001')->where('SATUSEHAT_ID', $id)->update($data);
    }
}
