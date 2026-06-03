<?php

namespace App\Models;

namespace App\Core;

use CodeIgniter\Model;

/**
 * MYT Model Class
 *
 * @package       MYT
 * @subpackage    Application
 * @category      Core
 * @author        MYT SoftDev Solutions, Inc.
 * @link          http://mytsoftdevsolutions.com
 */
class MYT_Model extends Model
{
    protected $db;
    protected $router;
    protected $fetch_class;
    protected $fetch_method;
    protected $encryption_key = ENCRYPTION_KEY;

    /**
     * Constructor
     *
     * @access public
     */
    public function __construct($db = null)
    {
        // Use the passed DB if provided, otherwise fallback to DBGroup
        $this->db = $db ?? \Config\Database::connect($this->DBGroup ?? null);

        $this->router       = service('router');
        $this->fetch_class  = $this->router->controllerName();
        $this->fetch_method = $this->router->methodName();
    }

    /**
     * Generic Select
     *
     * @access    public
     * @param     string   table columns
     * @param     mixed    where conditions in this format - array('column' => 'data') - or - "name='Joe' AND status='boss' OR status='active'"
     * @param     int      limit; single select must be implicitly set
     * @param     mixed    order by in this format - 'title desc, name asc, id random' - or - 'rand()'
     * @return    array/object
     */
    public function select($columns = null, $conditions = null, $limit = null, $order = null)
    {

        $builder = $this->db->table($this->table);

        if (!empty($columns)) {
            $builder->select($columns);
        }

        if (!empty($order)) {
            $builder->orderBy($order);
        }

        if (!empty($conditions)) {
            $query = $builder->getWhere($conditions);
        } else {
            if (isset($limit) and isset($offset)) {
                $query = $builder->get($limit, $offset);
            } else {
                $query = $builder->get();
            }
        }

        if (!$query) {
            log_message('error', 'Experiencing query error:');
            log_message('error', $this->db->error()['code'] . ' ' . $this->db->error()['message'] ? $this->db->error()['code'] . ' ' . $this->db->error()['message'] : '');
            log_message('error', 'in ' . $this->fetch_class . '/' . $this->fetch_method);
            log_message('error', 'SQL Query:');
            log_message('error', $this->db->getLastQuery());

            return false;

        } else {
            if ($this->db->DBDebug) {
                log_message('debug', 'SQL Query in ' . $this->fetch_class . '/' . $this->fetch_method . ':');
                log_message('debug', $this->db->getLastQuery());
            }

            if ($limit !== 1) {
                return $query->getResult();
            } else {
                return $query->getRow();
            }
        }
    }

    /**
     * Select Decrypt
     *
     * @access    public
     * @param     string   table columns
     * @param     mixed    where conditions in this format - array('column' => 'data') - or - "name='Joe' AND status='boss' OR status='active'"
     * @param     int      limit; single select must be implicitly set
     * @param     mixed    order by in this format - 'title desc, name asc, id random' - or - 'rand()'
     * @return    array/object
     */
    public function select_decrypt($columns = null, $conditions = null, $limit = null, $order = null, $fieldsToDecrypt = null)
    {
        $builder = $this->db->table($this->table);

        // Check if columns are provided, and apply AES_DECRYPT for encrypted fields
        if (!empty($columns)) {
            // Replace fields that need decryption with AES_DECRYPT
            $decryptedColumns = [];
            foreach ($columns as $column) {
                // Check if the column needs to be decrypted
                if (in_array($column, $fieldsToDecrypt)) { // Add more encrypted fields if necessary
                    $decryptedColumns[] = "AES_DECRYPT({$column}, '" . ENCRYPTION_KEY . "') AS {$column}";
                } else {
                    $decryptedColumns[] = $column;
                }
            }
            $builder->select(implode(', ', $decryptedColumns));
        }

        if (!empty($order)) {
            $builder->orderBy($order);
        }

        if (!empty($conditions)) {
            $query = $builder->getWhere($conditions);
        } else {
            if (isset($limit) && isset($offset)) {
                $query = $builder->get($limit, $offset);
            } else {
                $query = $builder->get();
            }
        }

        if (!$query) {
            log_message('error', 'Experiencing query error:');
            log_message('error', $this->db->error()['code'] . ' ' . ($this->db->error()['message'] ?? ''));
            log_message('error', 'in ' . $this->fetch_class . '/' . $this->fetch_method);
            log_message('error', 'SQL Query:');
            log_message('error', $this->db->getLastQuery());

            return false;
        } else {
            if ($this->db->DBDebug) {
                log_message('debug', 'SQL Query in ' . $this->fetch_class . '/' . $this->fetch_method . ':');
                log_message('debug', $this->db->getLastQuery());
            }

            if ($limit !== 1) {
                return $query->getResult();
            } else {
                return $query->getRow();
            }
        }
    }

    /**
     * Generic Insert
     *
     * @access    public
     * @param     array    values in this format - array('column' => 'value')
     * @return    int     id of inserted row
     */
    public function insert($data = null, bool $returnID = true)
    {

        $builder = $this->db->table($this->table);
        $query   = $builder->insert($data);

        if (!$query) {
            log_message('error', 'Experiencing query error:');
            log_message('error', $this->db->error()['code'] . ' ' . $this->db->error()['message']);
            log_message('error', 'in ' . $this->fetch_class . '/' . $this->fetch_method);
            log_message('error', 'SQL Query:');
            log_message('error', $this->db->getLastQuery());

            return false;
        } else {
            if ($this->db->DBDebug) {
                log_message('debug', 'SQL Query in ' . $this->fetch_class . '/' . $this->fetch_method . ':');
                log_message('debug', $this->db->getLastQuery());
            }

            if ($returnID) {
                return $this->db->insertID();
            } else {
                return $query;
            }

        }
    }

    /**
     * Insert data with AES encryption on specific fields
     *
     * @param array $data           Key-value array of columns and values
     * @param bool  $returnID       Return inserted ID if true
     * @param array $fieldsToEncrypt List of fields to encrypt
     * @return mixed                Insert ID, true/false
     */
    public function insert_encrypt(array $data, bool $returnID = true, array $fieldsToEncrypt = [])
    {
        if (empty($data)) {
            log_message('error', 'No data provided for insert_encrypt.');
            return false;
        }

        $encryptionKey = ENCRYPTION_KEY;

        foreach ($data as $key => $value) {
            if (in_array($key, $fieldsToEncrypt)) {
                if (is_null($value) || $value === '') {
                    // Store actual SQL NULL if value is empty
                    $data[$key] = "NULL";
                } else {
                    // Encrypt normally
                    $data[$key] = "AES_ENCRYPT('" . $this->db->escapeString($value) . "', '{$encryptionKey}')";
                }
            } else {
                // Non-encrypted fields
                $data[$key] = is_null($value) ? "NULL" : "'" . $this->db->escapeString($value) . "'";
            }
        }

        $builder = $this->db->table($this->table);

        // set() second param false = raw SQL
        $query = $builder->set($data, '', false)->insert();

        if (! $query) {
            log_message('error', 'Insert encrypt query failed: ' . json_encode($this->db->error()));
            log_message('error', 'SQL Query: ' . $this->db->getLastQuery());
            return false;
        }

        if ($returnID) {
            return $this->db->insertID();
        }

        return true;
    }

    /**
     * Batch Insert
     *
     * @access    public
     * @param     array    data
     * @return    int     id of inserted row
     */
    public function insert_batch($data)
    {
        $builder = $this->db->table($this->table);
        $query   = $builder->insertBatch($data);

        if (!$query) {
            log_message('error', 'Experiencing query error:');
            log_message('error', $this->db->error()['code'] . ' ' . $this->db->error()['message']);
            log_message('error', 'in ' . $this->fetch_class . '/' . $this->fetch_method);
            log_message('error', 'SQL Query:');
            log_message('error', $this->db->getLastQuery());
        } else {
            if ($this->db->DBDebug) {
                log_message('debug', 'SQL Query in ' . $this->fetch_class . '/' . $this->fetch_method . ':');
                log_message('debug', $this->db->getLastQuery());
            }
        }

        return $query;
    }

    /**
     * Generic Update
     *
     * @access    public
     * @param     array    where conditions in this format - array('column' => 'data')
     * @param     array    values this format - array('column' => 'value')
     * @return    boolean if update query is successful
     */
    public function update($conditions = null, $values = null): bool
    {
        $builder = $this->db->table($this->table);
        $query   = $builder->set($values)->where($conditions)->update();

        if (!$query) {
            log_message('error', 'Experiencing query error:');
            log_message('error', $this->db->error()['code'] . ' ' . $this->db->error()['message']);
            log_message('error', 'in ' . $this->fetch_class . '/' . $this->fetch_method);
            log_message('error', 'SQL Query:');
            log_message('error', $this->db->getLastQuery());

            return false;
        } elseif ($this->db->DBDebug) {
            log_message('debug', 'SQL Query in ' . $this->fetch_class . '/' . $this->fetch_method . ':');
            log_message('debug', $this->db->getLastQuery());
        }

        return true;

    }

    /**
     * Update Encrypt
     *
     * @access    public
     * @param     array    where conditions in this format - array('column' => 'data')
     * @param     array    values this format - array('column' => 'value')
     * @return    boolean if update query is successful
     */
    public function update_encrypt($conditions = null, $values = null, $fieldsToEncrypt = []): bool
    {
        // Check if conditions and values are provided
        if (is_null($conditions) || is_null($values)) {
            log_message('error', 'Conditions or values for update are not provided.');
            return false;
        }

        // Specify the encryption key
        $encryptionKey = ENCRYPTION_KEY;

        // Loop through the values and apply AES_ENCRYPT where necessary
        foreach ($values as $key => $value) {
            if (in_array($key, $fieldsToEncrypt)) {
                // If the value is null, produce SQL NULL (no quotes)
                if (is_null($value)) {
                    $values[$key] = "NULL";
                    continue;
                }

                // If encryption key is missing, store escaped plain value
                if (empty($encryptionKey)) {
                    $values[$key] = "'" . $this->db->escapeString($value) . "'";
                    continue;
                }

                // Otherwise encrypt the non-null value
                $escaped      = $this->db->escapeString($value);
                $values[$key] = "AES_ENCRYPT('{$escaped}', '{$encryptionKey}')";
            } else {
                // Non-encrypted fields: use escaped string in quotes (or NULL)
                if (is_null($value)) {
                    $values[$key] = "NULL";
                } else {
                    $values[$key] = "'" . $this->db->escapeString($value) . "'";
                }
            }
        }

        // Build the query with encryption for specific fields
        $builder = $this->db->table($this->table);

        // Use set() with second parameter as false to allow raw SQL for encrypted fields
        $query = $builder->set($values, '', false)->where($conditions)->update();

        if (!$query) {
            log_message('error', 'Experiencing query error:');
            log_message('error', $this->db->error()['code'] . ' ' . $this->db->error()['message']);
            log_message('error', 'in ' . $this->fetch_class . '/' . $this->fetch_method);
            log_message('error', 'SQL Query:');
            log_message('error', $this->db->getLastQuery());

            return false;
        } elseif ($this->db->DBDebug) {
            log_message('debug', 'SQL Query in ' . $this->fetch_class . '/' . $this->fetch_method . ':');
            log_message('debug', $this->db->getLastQuery());
        }

        return true;
    }

    /**
     * Batch Update
     *
     * @access    public
     * @param     array    data
     * @param     string    where key
     * @return    int if update query is successful
     */
    public function update_batch($data, $where_key)
    {
        $builder = $this->db->table($this->table);
        $query   = $builder->updateBatch($data, $where_key);

        if (!$query) {
            log_message('error', 'Experiencing query error:');
            log_message('error', $this->db->error()['code'] . ' ' . $this->db->error()['message']);
            log_message('error', 'in ' . $this->fetch_class . '/' . $this->fetch_method);
            log_message('error', 'SQL Query:');
            log_message('error', $this->db->getLastQuery());

            return false;
        } elseif ($this->db->DBDebug) {
            log_message('debug', 'SQL Query in ' . $this->fetch_class . '/' . $this->fetch_method . ':');
            log_message('debug', $this->db->getLastQuery());
        }

        return true;
    }

    /**
     * Update if data already exist, else insert
     *
     * @access    public
     * @param     array    where conditions in this format - array('column' => 'data')
     * @param     array    values this format - array('column' => 'value')
     * @return    int if update query is successful
     */
    public function insert_on_duplicate($conditions, $values)
    {
        if ($data = $this->select('', $conditions, 1)) {
            return $this->update($conditions, $values) ? $data->id : 0;
        } else {
            return $this->insert($values);
        }
    }
}

/*End of file MYT_Model.php*/
/*Location .application/Core/MYT_Model.php*/
