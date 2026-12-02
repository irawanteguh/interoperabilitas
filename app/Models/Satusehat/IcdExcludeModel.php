<?php

namespace App\Models\Satusehat;

use CodeIgniter\Model;

class IcdExcludeModel extends Model
{
    public function saveCode(string $code, string $locationId = '001'): bool
    {
        if (!preg_match('/\A[A-Za-z0-9.-]{1,10}\z/', $code)) {
            return false;
        }

        $where = ['LOKASI_ID' => $locationId, 'KODE' => $code];
        $existing = $this->db->table('SR01_SATUSEHAT_ICD_EXCLUDE')->where($where)->countAllResults();
        if ($existing > 0) {
            return $this->db->table('SR01_SATUSEHAT_ICD_EXCLUDE')->where($where)->update(['AKTIF' => '1']);
        }

        return $this->db->table('SR01_SATUSEHAT_ICD_EXCLUDE')->insert([
            'LOKASI_ID' => $locationId,
            'KODE' => $code,
            'AKTIF' => '1',
            'CREATED_BY' => 'INTEROPERABILITAS',
        ]);
    }
}
