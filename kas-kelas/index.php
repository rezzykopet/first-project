<?php
require_once __DIR__ . '/config/functions.php';
if (current_user()) redirect(current_user()['role']==='bendahara'?'admin/dashboard.php':'siswa/dashboard.php');
redirect('login.php');
