<?php

$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_24nasywa";

$link = mysqli_connect($host, $user, $pass, $database);
$hapus  =   "delete from nasywa_xsija2 where no='$_GET[pilno]'";

if ($dataquery  =   mysqli_query($link, $hapus)) {

echo "data sudah di hapus";

}