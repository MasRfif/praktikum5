<?php
if (isset($_COOKIE["user"])) {
    echo "Cookie user: " . $_COOKIE["user"];
} else {
    echo "Cookie tidak ditemukan.";
}
?>