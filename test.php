<?php
include "koneksi.php";

echo "<h2>TES category</h2>";

$cats = mysqli_query($conn, "SELECT * FROM categories");

if (!$cats) {
  die("Query categories gagal");
}

while ($c = mysqli_fetch_assoc($cats)) {
  echo "<b>".$c['name']."</b><br>";

  $subs = mysqli_query(
    $conn,
    "SELECT * FROM subcategories WHERE category_id=".$c['id']
  );

  if (!$subs) {
    echo " - sub query error<br>";
    continue;
  }

  while ($s = mysqli_fetch_assoc($subs)) {
    echo " - ".$s['name']."<br>";
  }

  echo "<br>";
}
