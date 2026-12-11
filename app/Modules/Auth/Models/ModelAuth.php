<?php

namespace App\Modules\Auth\Models;

use CodeIgniter\Model;
use RuntimeException;

class ModelAuth extends Model
{
    public function login(string $username, string $password): ?object
    {
        $sql = <<<'SQL'
            SELECT A.USER_ID
            FROM SR01_GEN_USER_DATA A
            WHERE A.AKTIF = '1'
                AND UPPER(A.USER_ID) = UPPER(?)
                AND UPPER(A.PASSWORD) = UPPER(?)
            SQL;

        $query = $this->db->query($sql, [$username, $password]);
        if ($query === false) {
            throw new RuntimeException('Query autentikasi pengguna gagal.');
        }

        return $query->getRow();
    }

    public function datasession(string $userid): ?object
    {
        $sql = <<<'SQL'
            SELECT A.USER_ID, A.NAMA, A.DOKTER_ID
            FROM SR01_GEN_USER_DATA A
            WHERE A.AKTIF = '1'
                AND UPPER(A.USER_ID) = UPPER(?)
            SQL;

        $query = $this->db->query($sql, [$userid]);
        if ($query === false) {
            throw new RuntimeException('Query data sesi pengguna gagal.');
        }

        return $query->getRow();
    }
}
