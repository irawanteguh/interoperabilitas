<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;
use RuntimeException;

class PractitionerModel extends Model
{
    public function datapratitioner(): array
    {
        $query = "
            SELECT A.USER_ID, A.NAMA, B.NO_KTP
            FROM SR01_GEN_USER_DATA A
            JOIN HRD_KARYAWAN_MS B
            ON B.NIK=A.NIK
            AND B.NO_KTP IS NOT NULL
            AND B.NO_KTP NOT IN ('\\', '-', '`')
            AND LENGTH(B.NO_KTP) = 16
            
            WHERE A.LOKASI_ID='001'
            AND     A.AKTIF='1'
            AND     A.IHS_ID IS NULL
            AND     A.USER_ID='1521369'
            ORDER BY NAMA ASC
            FETCH FIRST 1 ROWS ONLY
        ";

        $recordset = $this->db->query($query);
        if ($recordset === false) {
            throw new RuntimeException('Query daftar pasien gagal dijalankan.');
        }

        $recordset = $recordset->getResult();

        return $recordset;
    }

    public function updatedatapratitioner($userid, array $data): bool
    {
        $sql = $this->db->table('SR01_GEN_USER_DATA')->update($data, [
            'USER_ID' => $userid,
            'LOKASI_ID' => '001',
            'AKTIF'     => '1',
        ]);

        return $sql;
    }
}
