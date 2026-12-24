<?php
/*
* Created on August 16, 2026
*
* Bispark Software Services
* www.bispark.com
*/


//import, unzip first.
//mysql --binary-mode --init-command="SET SESSION sql_mode='';" -u root -p xyz < db_backup_2026-08-16_12-06-26.sql

function db_backup_run() {
  $ci = & get_instance();
  // --- 1. CONFIGURATION ---
  $backup_dir   = FCPATH . 'backups/';
  $days_to_keep = 5;
  $file_name     = $ci->db->database.'_' . date('Y-m-d_H-i-s') . '.sql.gz';

  // Ensure the target directory exists
  if (!is_dir($backup_dir)) {
    mkdir($backup_dir, 0755, true);
  }

  $backup_file = $backup_dir. $file_name;

  logi('db_backup_run: Database backup process started.');

  $host = $ci->db->hostname;
  $user = $ci->db->username;
  $pass = $ci->db->password;
  $name = $ci->db->database;


  $mysqldump = "/bin/mysqldump";
  $gzip = "/bin/gzip";
  if(ENVIRONMENT == 'development') {
    $mysqldump = '/usr/local/mysql/bin/mysqldump';
    $gzip = "/usr/bin/gzip";
  }

  // Construct the command string
  // '2>&1' redirects error messages to the output array for easier debugging
  $command = sprintf(
    '%s --host=%s --user=%s --password=%s %s | %s > %s 2>&1',
    $mysqldump,
    escapeshellarg($host),
    escapeshellarg($user),
    escapeshellarg($pass),
    escapeshellarg($name),
    $gzip,
    escapeshellarg($backup_file)
  );

  // Execute the system command
  $output ="";
  $result_code="";
  exec($command, $output, $result_code);

  // Check if the execution was successful (0 means success)
  if ($result_code === 0) {
    logi("db_backup_run: Backup created successfully: " . basename($backup_file)) ;
    db_backup_purge_old_files($backup_dir, $days_to_keep);
  } else {
    loge("db_backup_run: backup failed. Error details - $output");

  }






}

function db_backup_purge_old_files($dir, $days) {
  $ci = & get_instance();
  $ci->load->helper('directory');
  $files = directory_map($dir);
  $expiry_time = time() - ($days * 24 * 60 * 60);
  $deleted_count = 0;

  if (!empty($files)) {
    foreach ($files as $file) {
      // Ensure we only touch gzipped sql files matching our naming scheme
      if (is_string($file) && pathinfo($file, PATHINFO_EXTENSION) === 'gz') {
        $file_path = $dir . $file;

        if (filemtime($file_path) < $expiry_time) {
          if (unlink($file_path)) {
            $deleted_count++;
            logi('db_backup_purge_old_files: Deleted old backup file: ' . $file);
          }
        }
      }
    }
  }
  logi("db_backup_purge_old_files: Cleanup complete. Removed {$deleted_count} outdated backup file(s).");
}
