<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class EocModel extends Model
{
    public function episodeNeonate(string $environment): array
    {
        $query = <<<'SQL'
            SELECT
                A.PASIEN_ID,
                A.NOMOR_KODE,
                A.IHS_ID,
                A.NAMA_BAYI,
                TO_CHAR(NVL(A.TGL_LAHIR_BAYI, A.CREATED_DATE) - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS PERIOD_START
            FROM SR01_MED_LOGIN_BAYI A
            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.SATUSEHAT = 'Y'
                AND A.IHS_ID IS NOT NULL
                AND A.IBU_NO_IDENTITAS IS NOT NULL
                AND A.AYAH_NO_IDENTITAS IS NOT NULL
                AND A.NO_KK IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_EOC E
                    WHERE E.LOKASI_ID = A.LOKASI_ID
                        AND E.PASIEN_ID = A.PASIEN_ID
                        AND E.TYPE = 'Neonate'
                        AND E.AKTIF = '1'
                        AND E.ENVIRONMENT = ?
                )
            ORDER BY A.TGL_LAHIR_BAYI DESC, A.PASIEN_ID
            FETCH FIRST 1 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function dataanc(string $env = 'development'): array
    {
        $query = <<<'SQL'
            SELECT DISTINCT A.IBU_PASIEN_ID, B.SATUSEHAT_ID
            FROM SR01_MED_LOGIN_BAYI A
            JOIN SR01_GEN_PASIEN_MS B
            ON   B.AKTIF='1'
            AND  B.SATUSEHAT_ID NOT IN ('NOT FOUND', 'X')
            AND  B.PASIEN_ID=A.IBU_PASIEN_ID
            AND  B.LOKASI_ID=A.LOKASI_ID
            WHERE A.LOKASI_ID='001'
            AND   A.AKTIF='1'
            AND NOT EXISTS (
                SELECT 1
                FROM SR01_SATUSEHAT_EOC E
                WHERE E.LOKASI_ID = A.LOKASI_ID
                    AND E.PASIEN_ID = A.IBU_PASIEN_ID
                    AND E.TYPE = 'ANC'
                    AND E.AKTIF = '1'
                    AND E.STATUS IN ('active', 'finished')
                    AND E.ENVIRONMENT = ?
            )
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$env])->getResult();
    }

    public function episodeAnc(string $environment): array
    {
        $query = <<<'SQL'
            SELECT A.PASIEN_ID,
                MIN(A.EPISODE_ID) KEEP (DENSE_RANK FIRST ORDER BY A.TGL_MASUK DESC, A.EPISODE_ID, P.SATUSEHAT_ID, U.IHS_ID) AS EPISODE_ID,
                MIN(P.SATUSEHAT_ID) KEEP (DENSE_RANK FIRST ORDER BY A.TGL_MASUK DESC, A.EPISODE_ID, P.SATUSEHAT_ID, U.IHS_ID) AS PATIENT_ID,
                MIN(U.IHS_ID) KEEP (DENSE_RANK FIRST ORDER BY A.TGL_MASUK DESC, A.EPISODE_ID, P.SATUSEHAT_ID, U.IHS_ID) AS PRACTITIONER_ID,
                TO_CHAR(MAX(A.TGL_MASUK) - INTERVAL '7' HOUR, 'YYYY-MM-DD"T"HH24:MI:SS"+00:00"') AS PERIOD_START
            FROM SR01_KEU_EPISODE A
            JOIN SR01_GEN_PASIEN_MS P
                ON P.PASIEN_ID = A.PASIEN_ID
                AND P.LOKASI_ID = A.LOKASI_ID
                AND P.AKTIF = '1'
                AND P.SATUSEHAT_ID NOT IN ('NOT FOUND', 'X')
                AND REGEXP_LIKE(P.SATUSEHAT_ID, '^[A-Za-z0-9.-]{1,64}$')
            JOIN SR01_GEN_USER_DATA U
                ON U.DOKTER_ID = A.DOKTER_ID
                AND U.LOKASI_ID = A.LOKASI_ID
                AND U.AKTIF = '1'
                AND U.IHS_ID NOT IN ('NOT FOUND', 'X')
                AND REGEXP_LIKE(U.IHS_ID, '^[A-Za-z0-9.-]{1,64}$')
            WHERE A.LOKASI_ID = '001'
                AND A.AKTIF = '1'
                AND A.JENIS_EPISODE = 'I'
                AND A.TGL_MASUK IS NOT NULL
                AND EXISTS (
                    SELECT 1
                    FROM SR01_MED_LOGIN_BAYI E
                    WHERE E.LOKASI_ID = A.LOKASI_ID
                        AND E.IBU_PASIEN_ID = A.PASIEN_ID
                        AND E.EPISODE_IBU = A.EPISODE_ID
                        AND E.AKTIF = '1'
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM SR01_SATUSEHAT_EOC E
                    WHERE E.LOKASI_ID = A.LOKASI_ID
                        AND E.PASIEN_ID = A.PASIEN_ID
                        AND E.TYPE = 'ANC'
                        AND E.AKTIF = '1'
                        AND E.STATUS IN ('active', 'finished')
                        AND E.ENVIRONMENT = ?
                )
            GROUP BY A.PASIEN_ID
            ORDER BY MAX(A.CREATED_DATE) DESC NULLS LAST, A.PASIEN_ID
            FETCH FIRST 10 ROWS ONLY
        SQL;

        return $this->db->query($query, [$environment])->getResult();
    }

    public function saveEoc(string $patientId, object $resource, string $type, string $environment): bool
    {
        $organizationReference = $resource->managingOrganization->reference ?? '';
        $organizationId = is_string($organizationReference) && preg_match('~(?:^|/)Organization/([A-Za-z0-9.-]{1,50})$~D', $organizationReference, $matches) ? $matches[1] : null;
        $identifier = null;
        $identifiers = $resource->identifier ?? [];
        foreach (is_array($identifiers) ? $identifiers : [] as $candidate) {
            $value = $candidate->value ?? null;
            if (! is_string($value) || $value === '') {
                continue;
            }

            $identifier = $identifier ?? $value;
            if ($organizationId !== null && ($candidate->system ?? null) === 'http://sys-ids.kemkes.go.id/episode-of-care/' . $organizationId) {
                $identifier = $value;
                break;
            }
        }

        $where = [
            'LOKASI_ID' => '001',
            'PASIEN_ID' => $patientId,
            'RESOURCE_ID' => $resource->id,
            'ENVIRONMENT' => $environment,
        ];
        $data = [
            'ORG_ID' => $organizationId,
            'IDENTIFIER' => $identifier,
            'STATUS' => $resource->status,
            'PERIOD_START' => $resource->period->start ?? null,
            'PERIOD_END' => $resource->period->end ?? null,
            'TYPE' => $type,
            'AKTIF' => '1',
        ];
        $existing = $this->db->table('SR01_SATUSEHAT_EOC')->where($where)->countAllResults();
        $builder = $this->db->table('SR01_SATUSEHAT_EOC')->set('LAST_UPDATE_DATE', 'SYSDATE', false);
        if ($existing > 0) {
            return $builder->where($where)->update($data);
        }

        return $builder->insert(array_merge($where, $data));
    }

}
