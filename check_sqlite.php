<?php
$db = new SQLite3('C:\wamp64\www\ng-organic\database\database.sqlite');
$tables = $db->querySingle("SELECT name FROM sqlite_master WHERE type='table'");
echo "Tables: " . print_r($tables, true);
$db->close();