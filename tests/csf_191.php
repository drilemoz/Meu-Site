<?php
declare(strict_types=1);
define('IGUA_STORAGE', __DIR__.'/../storage');
require __DIR__.'/../app/csf.php';
function csf_check(bool $condition,string $message):void{
    if(!$condition)throw new RuntimeException($message);
}
$m=igua_csf_manifest();
csf_check(count($m['entries'])===243,'Manifesto incompleto');
foreach(array_keys($m['entries']) as $name)csf_check(igua_csf_entry($name)!==null,'Entrada rejeitada: '.$name);
foreach(['../app/config.php','/index.html','fotos/../index.html','fotos/CSF-0001.png?x=1','index.html'.chr(0),'',[],null] as $name)
  csf_check(igua_csf_entry($name)===null,'Caminho indevido');
$html=igua_csf_rewrite_html('<a href="galeria.html?tema=paisagens_e_hidrografia#conteudo">Galeria</a><img src="fotos/CSF-0001.png"><a href="#conteudo">Âncora</a><a href="https://example.org">Externo</a>');
csf_check(str_contains($html,'/csf.php?file=galeria.html&amp;tema=paisagens_e_hidrografia#conteudo'),'Consulta ou âncora perdida');
csf_check(str_contains($html,'href="#conteudo"')&&str_contains($html,'href="https://example.org"'),'Links externos alterados');
$photo=array_values(array_filter(array_keys($m['entries']),static fn($name)=>str_starts_with($name,'fotos/')))[0];
csf_check(str_contains(igua_csf_rewrite_html('<img src="'.$photo.'">'),igua_csf_url($photo)),'Imagem não encaminhada');
if(is_file(igua_csf_archive())){
    csf_check(igua_csf_verify(igua_csf_archive()),'ZIP divergente');
    if(class_exists('ZipArchive'))foreach($m['entries'] as $name=>$meta)csf_check(igua_csf_read($name)!==null,'Arquivo inacessível: '.$name);
}else{echo "Acervo opcional não instalado.\n";}
echo "CSF: manifesto, URLs e caminhos seguros verificados.\n";
