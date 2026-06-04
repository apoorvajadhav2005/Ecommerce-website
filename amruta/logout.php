<?php
session_start();
session_unset();
session_destroy();
header('Location: website/home/index.html?logout=success');
exit;
