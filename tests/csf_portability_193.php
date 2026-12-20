<?php
declare(strict_types=1);
define('IGUA_STORAGE',__DIR__.'/../storage');
function ulen(string $s):int{return function_exists('mb_strlen')?mb_strlen($s,'UTF-8'):strlen($s);}
require __DIR__.'/../app/csf_portability.php';
function portability_assert(bool $ok,string $msg):void{if(!$ok)throw new RuntimeException($msg);}
$review=['caption'=>'Legenda histórica','credit'=>'Crédito','notes'=>'Documento 01','rights'=>'documented'];
$reviews=['CSF-0001'=>$review];
$backup=igua_csf_export_reviews($reviews);
portability_assert(igua_csf_import_reviews($backup)===$reviews,'Backup não recuperou os mesmos campos');
portability_assert(igua_csf_import_reviews(igua_csf_export_reviews([]))===[],'Backup vazio inválido');
$data=json_decode($backup,true,16,JSON_THROW_ON_ERROR);
$cases=[];
$invalid=$data;$invalid['archive_sha256']=str_repeat('0',64);$cases[]=json_encode($invalid);
$invalid=$data;$invalid['reviews']['../app/config.php']=$review;$cases[]=json_encode($invalid);
$invalid=$data;$invalid['reviews']['CSF-0001']['role']='admin';$cases[]=json_encode($invalid);
$invalid=$data;$invalid['reviews']['CSF-0001']['rights']='public';$cases[]=json_encode($invalid);
$invalid=$data;$invalid['reviews']['CSF-0001']['notes']='';$cases[]=json_encode($invalid);
$cases[]='not json';$cases[]=str_repeat('a',IGUA_CSF_REVIEW_LIMIT+1);
foreach($cases as $test){
    try{igua_csf_import_reviews($test);throw new RuntimeException('Backup inválido aceito');}catch(InvalidArgumentException $expected){}
}
echo "Portabilidade: ida e volta, edição incorreta, IDs, campos e limites verificados.\n";
