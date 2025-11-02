<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
echo "autoload ok\n";
print_r(PhpOffice\PhpSpreadsheet\Settings::getZipClass());