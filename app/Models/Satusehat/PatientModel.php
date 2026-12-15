<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;
use RuntimeException;

class PatientModel extends Model
{
    public function datapasien(): array
    {
        $query = "
            SELECT
                A.PASIEN_ID,
                A.NO_IDENTITAS,
                A.NAMA,
                DBMS_RANDOM.VALUE AS SORT_ORDER
            FROM SR01_GEN_PASIEN_MS A
            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.SATUSEHAT_ID IS NULL
                AND A.NO_IDENTITAS IS NOT NULL
                AND REGEXP_LIKE(A.NO_IDENTITAS, '^[0-9]{16}$')
            ORDER BY SORT_ORDER ASC
            FETCH FIRST 50 ROWS ONLY
        ";

        $recordset = $this->db->query($query);
        if ($recordset === false) {
            throw new RuntimeException('Query daftar pasien gagal dijalankan.');
        }

        $recordset = $recordset->getResult();

        return $recordset;
    }

    public function getdatapasiennotfound(): array
    {
        $query = "
            SELECT
                A.PASIEN_ID,
                A.NO_IDENTITAS,
                A.NAMA,
                DBMS_RANDOM.VALUE AS SORT_ORDER
            FROM SR01_GEN_PASIEN_MS A
            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.SATUSEHAT_ID IN ('X', 'NOT FOUND')
                AND A.NO_IDENTITAS IS NOT NULL
                AND REGEXP_LIKE(A.NO_IDENTITAS, '^[0-9]{16}$')
            ORDER BY SORT_ORDER ASC
            FETCH FIRST 50 ROWS ONLY
        ";

        $recordset = $this->db->query($query);
        if ($recordset === false) {
            throw new RuntimeException('Query getdatapasiennotfound gagal dijalankan.');
        }

        return $recordset->getResult();
    }

    public function datapasienrawatinap(string $environment): array
    {
        $query = <<<'SQL'
            SELECT A.PASIEN_ID, MAX(P.NO_IDENTITAS) AS NO_IDENTITAS, MAX(P.NAMA) AS NAMA
            FROM SR01_KEU_EPISODE A

            JOIN SR01_GEN_PASIEN_MS P
                ON P.LOKASI_ID = A.LOKASI_ID
                AND P.PASIEN_ID = A.PASIEN_ID
                AND P.AKTIF = '1'
                AND (P.SATUSEHAT_ID IS NULL OR P.SATUSEHAT_ID = 'X')
                AND REGEXP_LIKE(P.NO_IDENTITAS, '^[0-9]{16}$')

            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS_EPISODE = 'I'
                AND A.STATUS_EPISODE = '55'
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_GEN_PASIEN_MS M
                    WHERE M.LOKASI_ID = A.LOKASI_ID
                        AND M.PASIEN_ID = A.PASIEN_ID
                        AND M.AKTIF = '1'
                        AND M.SATUSEHAT_ID NOT IN ('X', 'NOT FOUND')
                )
                AND EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_LOCATION L
                    WHERE L.VALUE = A.RUANGRWT_ID
                        AND L.LOKASI_ID = A.LOKASI_ID
                        AND L.AKTIF = '1'
                        AND L.STATUS = 'active'
                )
                AND EXISTS (
                    SELECT 1
                    FROM SR01_GEN_USER_DATA U
                    WHERE U.DOKTER_ID = A.DOKTER_ID
                        AND U.LOKASI_ID = A.LOKASI_ID
                        AND U.AKTIF = '1'
                        AND U.IHS_ID <> 'NOT FOUND'
                )
                AND EXISTS (
                    SELECT 1
                    FROM SR01_RESUME_MEDIS R
                    WHERE R.EPISODE_ID = A.EPISODE_ID
                        AND R.LOKASI_ID = A.LOKASI_ID
                        AND R.AKTIF IN ('1', '2')
                        AND R.APPROVE_DR = 'Y'
                        AND R.IS_CASEMIX = 'Y'
                )
                AND EXISTS (
                    SELECT 1
                    FROM SR01_RM_RESUME_ICD10 D
                    WHERE D.EPISODE_ID = A.EPISODE_ID
                        AND D.LOKASI_ID = A.LOKASI_ID
                        AND D.AKTIF = '1'
                        AND D.JNS_R = 'F'
                        AND D.TIPE = 'IDRG'
                        AND D.ICD10_ID NOT IN (SELECT KODE FROM SR01_SATUSEHAT_ICD_EXCLUDE)
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_TRANS_ENCOUNTER E
                    WHERE E.LOKASI_ID = A.LOKASI_ID
                        AND E.PASIEN_ID = A.PASIEN_ID
                        AND E.EPISODE_ID = A.EPISODE_ID
                        AND E.AKTIF = '1'
                        AND E.JENIS = '3'
                        AND E.ENVIRONMENT = ?
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_MED_LOGIN_BAYI B
                    WHERE B.LOKASI_ID = A.LOKASI_ID
                        AND B.IBU_PASIEN_ID = A.PASIEN_ID
                        AND B.EPISODE_IBU = A.EPISODE_ID
                        AND B.AKTIF = '1'
                )

            GROUP BY A.PASIEN_ID
            HAVING COUNT(DISTINCT P.NO_IDENTITAS) = 1
            ORDER BY MAX(A.CREATED_DATE) DESC NULLS LAST, A.PASIEN_ID
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function updatedatapatient($pasienid, array $data): bool
    {
        $sql = $this->db->table('SR01_GEN_PASIEN_MS')->update($data, [
            'PASIEN_ID' => $pasienid,
            'LOKASI_ID' => '001',
            'AKTIF'     => '1',
        ]);

        return $sql;
    }
}
