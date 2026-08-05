<?php
require_once "../config/database.php";

if (isset($_GET['delete_officers_id_number'])) {

  $officer_id = filter_var($_GET['delete_officers_id_number'], FILTER_SANITIZE_NUMBER_INT);
  $query = " SELECT * FROM officers WHERE id={$officer_id} ";
  $query_results = db_query($connection, $query);
  if ($query_results === false) {
    $_SESSION['delete-officer'] = "Failed to delete officer";
    header('location: ' . ROOT_URL . 'officers.php');
  } elseif (mysqli_num_rows($query_results) > 0) {
    $member = mysqli_fetch_assoc($query_results);
    $profil_name = $member['profile'];
    $profile_path = '../thumbnails/' . $profil_name;
    #removing image
    if (is_file($profile_path) && !unlink($profile_path)) {
      error_log('Failed to remove profile image: ' . $profile_path);
    }
    #deleting member
    $delete_query = " DELETE FROM officers WHERE id={$officer_id} LIMIT 1";
    $delete_query_results = db_query($connection, $delete_query);
    if (mysqli_errno($connection)) {
      $_SESSION['delete-officer'] = "Failed to delete officer";
      header('location: ' . ROOT_URL . 'officers.php');
    } else {
      $_SESSION['delete-officer-success'] = "Officer deleted successfully";
      header('location: ' . ROOT_URL . 'officers.php');
    }
  } else {
    $_SESSION['delete-officer'] = "Officer not found";
    header('location: ' . ROOT_URL . 'officers.php');
  }
} else {
  header('location: ' . ROOT_URL . 'officers.php');
  die();
}
