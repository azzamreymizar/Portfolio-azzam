<?php
session_start();
session_destroy(); // hapus semua data session
header("Location: form.php");
exit;
