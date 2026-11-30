<?php
declare(strict_types=1);
require __DIR__.'/../app/bootstrap.php';
function check176(bool $ok):void {if(!$ok)throw new RuntimeException('Falha de segurança administrativa');}
$t=bin2hex(random_bytes(32));
check176(igua_csrf_valid($t,$t));
foreach([null,[],123,false,'',str_repeat('0',64)] as $bad)check176(!igua_csrf_valid($bad,$t));
check176(!igua_csrf_valid('', ''));
check176(!igua_csrf_valid($t,null));
foreach(['public/admin.php','app/auth_remember.php'] as $f){$s=file_get_contents(__DIR__.'/../'.$f);check176(str_contains($s,"unset(\$_SESSION['csrf'])"));}
$s=file_get_contents(__DIR__.'/../public/admin.php');check176(str_contains($s,'Cache-Control: private, no-store'));check176(str_contains($s,'X-Frame-Options: SAMEORIGIN'));
echo "Segurança administrativa: 13 verificações aprovadas.\n";
