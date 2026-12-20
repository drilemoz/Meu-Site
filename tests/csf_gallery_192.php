<?php
declare(strict_types=1);
define('IGUA_STORAGE',__DIR__.'/../storage');
function ulen(string $s):int{return function_exists('mb_strlen')?mb_strlen($s,'UTF-8'):strlen($s);}
require __DIR__.'/../app/csf_gallery.php';
function csf_assert(bool $ok,string $msg):void {if(!$ok)throw new RuntimeException($msg);}
$rev=igua_csf_review_input(['caption'=>'  Complemento  ','rights'=>'pending']);
csf_assert($rev['caption']==='Complemento','Revisão inválida');
foreach([['rights'=>'published'],['rights'=>'documented'],['caption'=>['x']],['notes'=>str_repeat('a',2001)]] as $bad){
    try{igua_csf_review_input($bad);throw new RuntimeException('Entrada inválida aceita');}catch(InvalidArgumentException $expected){}
}
csf_assert(igua_csf_review_input(['rights'=>'documented','notes'=>'Documento 01'])['rights']==='documented','Registro de direitos falhou');
$sample=['CSF-0001'=>['id'=>'CSF-0001','title'=>'As uvas','credit'=>'Sérgio','theme'=>'a','theme_label'=>'Agricultura','search'=>'Petrolina']];
csf_assert(count(igua_csf_filter($sample,[],'Petrolina','a','pending'))===1,'Filtro de busca');
csf_assert(count(igua_csf_filter($sample,['CSF-0001'=>['rights'=>'denied','credit'=>'Revisão']],'Revisão','a','denied'))===1,'Filtro de revisão');
csf_assert(!igua_csf_filter($sample,[],'','b',''),'Filtro de tema');
csf_assert(!igua_csf_filter($sample,[],'','','documented'),'Filtro de direitos');
csf_assert(str_contains(igua_csf_gallery_url(['photo'=>'CSF-0001']),'action=csf_gallery&photo=CSF-0001'),'Link inválido');
if(igua_csf_present()&&class_exists('ZipArchive')){
    $rows=igua_csf_gallery();
    csf_assert(count($rows)===116,'Catálogo incompleto');
    csf_assert(count(igua_csf_filter($rows,[],'','paisagens_e_hidrografia',''))===11,'Tema incompleto');
    csf_assert(str_contains($rows['CSF-0001']['credit'],'Sérgio Ferreira'),'Crédito original perdido');
}
echo "Galeria integrada: contratos OK.\n";
