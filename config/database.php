<?php
require_once "constants.php";

/*
 * Use manual (return-value based) error handling so failures can be
 * detected, logged and reported instead of surfacing as uncaught
 * exceptions or being silently ignored.
 */
mysqli_report(MYSQLI_REPORT_OFF);

$connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$connection || mysqli_connect_errno()) {
  error_log('Database connection failed: ' . mysqli_connect_error());
  die('Sorry, we are unable to connect to the database right now. Please try again later.');
}

/**
 * Run a query and make failures loud instead of silent.
 *
 * On failure the underlying MySQL error and the offending SQL are written
 * to the server error log and false is returned, so callers can branch on
 * the result (e.g. via mysqli_errno()) instead of the error being swallowed.
 *
 * @param mysqli $connection
 * @param string $sql
 * @return mysqli_result|bool
 */
function db_query($connection, $sql) {
  $result = mysqli_query($connection, $sql);
  if ($result === false) {
    error_log('Database query failed: ' . mysqli_error($connection) . ' | SQL: ' . $sql);
  }
  return $result;
}
