<?php

namespace App\Core;
namespace App\Models;

use App\Core\MYT_Model;

class Template_crud extends MYT_Model
{
    protected $table = 'template_crud';
    protected $primaryKey = 'id';
    protected $allowedFields = [
modelFields
    ];

    public function get_details($where = null, $page = null) {
        $binds = [];
        $sql = <<<EOT
SELECT template_crud.*
FROM template_crud
WHERE template_crud.is_deleted = 0
EOT;

    foreach($where AS $key => $value) {
        $sql .= <<<EOT

AND template_crud.$key ?
EOT;
    $binds[] = $value;
    }

        if ($page) {
            $page -= 1;
            $offset = $page * 10;
            $sql .= " LIMIT $offset, 10";
        }

        $query = $this->db->query($sql, $binds);
        return $query ? $query->getResultArray() : false;
    }
}

?>