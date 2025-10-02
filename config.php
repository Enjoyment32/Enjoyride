<?php

# Connection
$connect = mysqli_connect("localhost", "root",  "", "reg_db");

if (!$connect) {
  die("Something Went Wrong: " . mysqli_connect_error());
}
