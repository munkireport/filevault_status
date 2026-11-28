<?php

/**
 * Filevault_status module class
 *
 * @package munkireport
 * @author
 **/
class Filevault_status_controller extends Module_controller
{

    /*** Protect methods with auth! ****/
    public function __construct()
    {
        // Store module path
        $this->module_path = dirname(__FILE__);
    }

    /**
     * Default method
     *
     * @author AvB
     **/
    public function index()
    {
        echo "You've loaded the filevault_status module!";
    }
    
    /**
    * Retrieve FileVault status
    *
    * @return JSON object
    * @author tuxudo
    **/
    public function get_filevault_status()
    {
        if (! $this->authorized()) {
            jsonView(['error' => 'Not authorized']);
            return;
        }
  
        $queryobj = new Filevault_status_model();
        $sql = "SELECT COUNT(1) as total,
                        COUNT(CASE WHEN `filevault_status` = 1 AND `filevault_status` <> '' THEN 1 END) AS 'On',
                        COUNT(CASE WHEN `filevault_status` = 0 AND `filevault_status` <> '' THEN 1 END) AS 'Off',
                        COUNT(CASE WHEN `filevault_status` IS NULL THEN 1 WHEN `filevault_status` = '' THEN 1 END) AS 'Unknown'
                        FROM filevault_status
                        LEFT JOIN reportdata USING (serial_number)
                        WHERE
                            ".get_machine_group_filter('');
        jsonView(current($queryobj->query($sql)));
    }
    
    /**
    * Retrieve auth restart supported
    *
    * @return JSON object
    * @author tuxudo
    **/
    public function get_auth_restart_support()
    {
        if (! $this->authorized()) {
            jsonView(['error' => 'Not authorized']);
            return;
        }
  
        $queryobj = new Filevault_status_model();
        $sql = "SELECT COUNT(1) as total,
                        COUNT(CASE WHEN `auth_restart_support` = 1 THEN 1 END) AS 'yes',
                        COUNT(CASE WHEN `auth_restart_support` = 0 THEN 1 END) AS 'no',
                        COUNT(CASE WHEN `auth_restart_support` IS NULL THEN 1 END) AS 'unknown'
                        FROM filevault_status
                        LEFT JOIN reportdata USING (serial_number)
                        WHERE
                            ".get_machine_group_filter('');
        jsonView(current($queryobj->query($sql)));
    }
    
    /**
    * Retrieve if institutional recovery key is present supported
    *
    * @return JSON object
    * @author tuxudo
    **/
    public function get_institutional_recovery_key()
    {
        if (! $this->authorized()) {
            jsonView(['error' => 'Not authorized']);
            return;
        }
  
        $queryobj = new Filevault_status_model();
        $sql = "SELECT COUNT(1) as total,
                        COUNT(CASE WHEN `has_institutional_recovery_key` = 1 THEN 1 END) AS 'yes',
                        COUNT(CASE WHEN `has_institutional_recovery_key` = 0 THEN 1 END) AS 'no',
                        COUNT(CASE WHEN `has_institutional_recovery_key` IS NULL THEN 1 END) AS 'unknown'
                        from filevault_status
                        LEFT JOIN reportdata USING (serial_number)
                        WHERE
                            ".get_machine_group_filter('');
        jsonView(current($queryobj->query($sql)));
    }
    
    /**
    * Retrieve if personal recovery key is present
    *
    * @return JSON object
    * @author tuxudo
    **/
    public function get_personal_recovery_key()
    {
        if (! $this->authorized()) {
            jsonView(['error' => 'Not authorized']);
            return;
        }
  
        $queryobj = new Filevault_status_model();
        $sql = "SELECT COUNT(1) as total,
                        COUNT(CASE WHEN `has_personal_recovery_key` = 1 THEN 1 END) AS 'yes',
                        COUNT(CASE WHEN `has_personal_recovery_key` = 0 THEN 1 END) AS 'no',
                        COUNT(CASE WHEN `has_personal_recovery_key` IS NULL THEN 1 END) AS 'unknown'
                        FROM filevault_status
                        LEFT JOIN reportdata USING (serial_number)
                        WHERE
                            ".get_machine_group_filter('');
        jsonView(current($queryobj->query($sql)));
    }
    
    /**
    * Retrieve conversion state of HFS drives
    *
    * @return JSON object
    * @author tuxudo
    **/
    public function get_conversion_state()
    {
        if (! $this->authorized()) {
            jsonView(['error' => 'Not authorized']);
            return;
        }
  
        $queryobj = new Filevault_status_model();
        $sql = "SELECT COUNT(1) as total,
                        COUNT(CASE WHEN `fv_progress_status` = '%Encryption%' THEN 1 END) AS 'encrypting',
                        COUNT(CASE WHEN `fv_progress_status` = '%Decryption%' THEN 1 END) AS 'decrypting',
                        COUNT(CASE WHEN `fv_progress_status` = 'FileVault is Off, but needs to be restarted to finish.' THEN 1 WHEN `fv_progress_status` = 'FileVault is On, but needs to be restarted to finish.' THEN 1 END) AS 'restart'
                        FROM filevault_status
                        LEFT JOIN reportdata USING (serial_number)
                        WHERE
                            ".get_machine_group_filter('');
        jsonView(current($queryobj->query($sql)));
    }

    /**
     * Retrieve data in json format for filevault_escrow tab
     * (Will be removed once filevault_escrow tab is rewritten)
     *
     **/
    public function get_data($serial_number = '')
    {
        if (! $this->authorized()) {
            jsonView(['error' => 'Not authorized'], 403);
            return;
        }

        // Sanitize input
        $serial_number = preg_replace("/[^A-Za-z0-9_\-]+/", '', $serial_number);
        
        // Additional validation: length limit and empty check
        if (empty($serial_number) || strlen($serial_number) > 50) {
            jsonView([]);
            return;
        }

        try {
            $filevault_escrow = new Filevault_escrow_model($serial_number);
            $filevault_status = new Filevault_status_model($serial_number);

            // Add relevant keys to escrow object
            $filevault_escrow->rs['filevault_status'] = $filevault_status->rs['filevault_status'];
            $filevault_escrow->rs['filevault_users'] = $filevault_status->rs['filevault_users'];

            jsonView($filevault_escrow->rs);
        } catch (\Exception $e) {
            // Missing ENCRYPTION_KEY (or bad key) used to 500 HTML and leave the tab
            // stuck on "Loading data from server" with no .fail path.
            jsonView(['error' => $e->getMessage()]);
        }
    }

    /**
     * Retrieve data in json format for filevault_status tab
     *
     **/
    public function get_status_data($serial_number = '')
    {
        if (! $this->authorized()) {
            jsonView(['error' => 'Not authorized'], 403);
            return;
        }

        // Sanitize input
        $serial_number = preg_replace("/[^A-Za-z0-9_\-]+/", '', $serial_number);
        
        // Additional validation: length limit and empty check
        if (empty($serial_number) || strlen($serial_number) > 50) {
            jsonView([]);
            return;
        }
        
        $sql = "SELECT filevault_status, filevault_users, auth_restart_support, fv_master_keychain, has_institutional_recovery_key, has_personal_recovery_key, using_recovery_key, fv_progress_status, conversion_percent, bytes_converted, volume_size, conversion_state, pvdeviceid, device_identifier, volume_name, pv_uuid, lvf_uuid, lvg_uuid, uuid, deferral_info, bootstraptoken_supported, bootstraptoken_escrowed, crypto_users
                        FROM filevault_status 
                        LEFT JOIN reportdata USING (serial_number)
                        ".get_machine_group_filter()."
                        AND serial_number = ?";
        
        $queryobj = new Filevault_status_model();
        jsonView($queryobj->query($sql, [$serial_number])); 
    }

    /**
    * Retrieve boostraptoken supported
    *
    * @return JSON object
    * @author eholtam
    **/
    public function get_bootstraptoken_supported()
    {
        if (! $this->authorized()) {
            jsonView(['error' => 'Not authorized']);
            return;
        }
  
        $queryobj = new Filevault_status_model();
        $sql = "SELECT COUNT(1) as total,
                        COUNT(CASE WHEN `bootstraptoken_supported` = 1 THEN 1 END) AS 'yes',
                        COUNT(CASE WHEN `bootstraptoken_supported` = 0 THEN 1 END) AS 'no',
                        COUNT(CASE WHEN `bootstraptoken_supported` IS NULL THEN 1 END) AS 'unknown'
                        FROM filevault_status
                        LEFT JOIN reportdata USING (serial_number)
                        WHERE
                            ".get_machine_group_filter('');
        jsonView(current($queryobj->query($sql)));
    }

    /**
    * Retrieve boostraptoken supported
    *
    * @return JSON object
    * @author eholtam
    **/
    public function get_bootstraptoken_escrowed()
    {
        if (! $this->authorized()) {
            jsonView(['error' => 'Not authorized']);
            return;
        }
  
        $queryobj = new Filevault_status_model();
        $sql = "SELECT COUNT(1) as total,
                        COUNT(CASE WHEN `bootstraptoken_escrowed` = 1 THEN 1 END) AS 'yes',
                        COUNT(CASE WHEN `bootstraptoken_escrowed` = 0 THEN 1 END) AS 'no',
                        COUNT(CASE WHEN `bootstraptoken_escrowed` IS NULL THEN 1 END) AS 'unknown'
                        FROM filevault_status
                        LEFT JOIN reportdata USING (serial_number)
                        WHERE
                            ".get_machine_group_filter('');
        jsonView(current($queryobj->query($sql)));
    }

    /**
     * Get list data for widgets
     *
     * @param string $column
     * @return void
     **/
    public function get_list($column = '')
    {
        if (! $this->authorized()) {
            jsonView(['error' => 'Not authorized'], 403);
            return;
        }

        // Sanitize input
        $column = preg_replace("/[^A-Za-z0-9_\-]+/", '', $column);
        
        // Additional validation: length limit
        if (strlen($column) > 50) {
            jsonView([]);
            return;
        }
        
        // Whitelist allowed columns
        $allowed_columns = [
            'filevault_status', 'auth_restart_support', 'has_institutional_recovery_key', 
            'has_personal_recovery_key', 'conversion_state', 'bootstraptoken_supported', 
            'bootstraptoken_escrowed'
        ];
        
        if (!in_array($column, $allowed_columns)) {
            jsonView(['error' => "Column '$column' not allowed"]);
            return;
        }
        
        $queryobj = new Filevault_status_model();
        
        // Special handling for filevault_status column
        if ($column === 'filevault_status') {
            $sql = "SELECT COUNT(1) as total,
                            COUNT(CASE WHEN `filevault_status` = 1 THEN 1 END) AS 'on',
                            COUNT(CASE WHEN `filevault_status` = 0 THEN 1 END) AS 'off',
                            COUNT(CASE WHEN `filevault_status` IS NULL OR `filevault_status` = '' THEN 1 END) AS 'unknown'
                            FROM filevault_status
                            LEFT JOIN reportdata USING (serial_number)
                            WHERE ".get_machine_group_filter('');

            $out = [];
            foreach($queryobj->query($sql)[0] as $label => $value){
                if($label !== 'total'){
                    $out[] = ['label' => $label, 'count' => $value];
                }
            }
            jsonView($out);
            return;
        }
        // Special handling for auth_restart_support column
        elseif ($column === 'auth_restart_support') {
            $sql = "SELECT COUNT(1) as total,
                            COUNT(CASE WHEN `auth_restart_support` = 1 THEN 1 END) AS 'yes',
                            COUNT(CASE WHEN `auth_restart_support` = 0 THEN 1 END) AS 'no',
                            COUNT(CASE WHEN `auth_restart_support` IS NULL THEN 1 END) AS 'unknown'
                            FROM filevault_status
                            LEFT JOIN reportdata USING (serial_number)
                            WHERE ".get_machine_group_filter('');

            $out = [];
            foreach($queryobj->query($sql)[0] as $label => $value){
                if($label !== 'total'){
                    $out[] = ['label' => $label, 'count' => $value];
                }
            }
            jsonView($out);
            return;
        }
        // Special handling for has_institutional_recovery_key column
        elseif ($column === 'has_institutional_recovery_key') {
            $sql = "SELECT COUNT(1) as total,
                            COUNT(CASE WHEN `has_institutional_recovery_key` = 1 THEN 1 END) AS 'yes',
                            COUNT(CASE WHEN `has_institutional_recovery_key` = 0 THEN 1 END) AS 'no',
                            COUNT(CASE WHEN `has_institutional_recovery_key` IS NULL THEN 1 END) AS 'unknown'
                            FROM filevault_status
                            LEFT JOIN reportdata USING (serial_number)
                            WHERE ".get_machine_group_filter('');

            $out = [];
            foreach($queryobj->query($sql)[0] as $label => $value){
                if($label !== 'total'){
                    $out[] = ['label' => $label, 'count' => $value];
                }
            }
            jsonView($out);
            return;
        }
        // Special handling for has_personal_recovery_key column
        elseif ($column === 'has_personal_recovery_key') {
            $sql = "SELECT COUNT(1) as total,
                            COUNT(CASE WHEN `has_personal_recovery_key` = 1 THEN 1 END) AS 'yes',
                            COUNT(CASE WHEN `has_personal_recovery_key` = 0 THEN 1 END) AS 'no',
                            COUNT(CASE WHEN `has_personal_recovery_key` IS NULL THEN 1 END) AS 'unknown'
                            FROM filevault_status
                            LEFT JOIN reportdata USING (serial_number)
                            WHERE ".get_machine_group_filter('');

            $out = [];
            foreach($queryobj->query($sql)[0] as $label => $value){
                if($label !== 'total'){
                    $out[] = ['label' => $label, 'count' => $value];
                }
            }
            jsonView($out);
            return;
        }
        // Special handling for conversion_state column
        elseif ($column === 'conversion_state') {
            $sql = "SELECT 
                        CASE 
                            WHEN fv_progress_status LIKE '%Encryption%' THEN 'converting'
                            WHEN fv_progress_status LIKE '%Decryption%' THEN 'decrypting'
                            WHEN fv_progress_status = 'FileVault is Off, but needs to be restarted to finish.' OR fv_progress_status = 'FileVault is On, but needs to be restarted to finish.' THEN 'restart'
                            WHEN fv_progress_status IS NULL OR fv_progress_status = '' OR (fv_progress_status NOT LIKE '%Encryption%' AND fv_progress_status NOT LIKE '%Decryption%' AND fv_progress_status != 'FileVault is Off, but needs to be restarted to finish.' AND fv_progress_status != 'FileVault is On, but needs to be restarted to finish.') THEN 'unknown'
                            ELSE 'unknown'
                        END AS label,
                        COUNT(*) AS count 
                    FROM filevault_status 
                    LEFT JOIN reportdata USING (serial_number)
                    ".get_machine_group_filter()."
                    GROUP BY label 
                    ORDER BY count DESC";
            
            $result = $queryobj->query($sql);
            jsonView($result);
            return;
        }
        // Special handling for bootstraptoken_supported column
        elseif ($column === 'bootstraptoken_supported') {
            $sql = "SELECT COUNT(1) as total,
                            COUNT(CASE WHEN `bootstraptoken_supported` = 1 THEN 1 END) AS 'yes',
                            COUNT(CASE WHEN `bootstraptoken_supported` = 0 THEN 1 END) AS 'no',
                            COUNT(CASE WHEN `bootstraptoken_supported` IS NULL THEN 1 END) AS 'unknown'
                            FROM filevault_status
                            LEFT JOIN reportdata USING (serial_number)
                            WHERE ".get_machine_group_filter('');

            $out = [];
            foreach($queryobj->query($sql)[0] as $label => $value){
                if($label !== 'total'){
                    $out[] = ['label' => $label, 'count' => $value];
                }
            }
            jsonView($out);
            return;
        }
        // Special handling for bootstraptoken_escrowed column
        elseif ($column === 'bootstraptoken_escrowed') {
            $sql = "SELECT COUNT(1) as total,
                            COUNT(CASE WHEN `bootstraptoken_escrowed` = 1 THEN 1 END) AS 'yes',
                            COUNT(CASE WHEN `bootstraptoken_escrowed` = 0 THEN 1 END) AS 'no',
                            COUNT(CASE WHEN `bootstraptoken_escrowed` IS NULL THEN 1 END) AS 'unknown'
                            FROM filevault_status
                            LEFT JOIN reportdata USING (serial_number)
                            WHERE ".get_machine_group_filter('');

            $out = [];
            foreach($queryobj->query($sql)[0] as $label => $value){
                if($label !== 'total'){
                    $out[] = ['label' => $label, 'count' => $value];
                }
            }
            jsonView($out);
            return;
        }
    }

} // End class Filevault_status_controller
