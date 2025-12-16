<?php
require_once 'index.html';
session_destroy();
header('Location: Dashboard.php');
exit;
