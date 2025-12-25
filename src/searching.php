<?php
require_once 'business.php';

if($_SERVER['REQUEST_METHOD'] === 'GET')
{
    if(isset($_GET['searchValue']))
        echo $_GET['searchValue'];
}
else
{
    // cos
    echo "dupa";
}
