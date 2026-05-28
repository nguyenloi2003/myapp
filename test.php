<?php
echo extension_loaded('sqlsrv') ? "sqlsrv OK<br>" : "sqlsrv lỗi<br>";
echo extension_loaded('pdo_sqlsrv') ? "pdo_sqlsrv OK" : "pdo_sqlsrv lỗi";
?>