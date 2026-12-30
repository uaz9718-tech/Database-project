<?php
require_once 'includes/functions.php';
$_SESSION=[];session_destroy();session_start();$_SESSION['flash']=['type'=>'success','message'=>'You have been logged out.'];redirect('index.php');
