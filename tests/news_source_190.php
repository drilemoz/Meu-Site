<?php
declare(strict_types=1);
require __DIR__.'/../app/news_editor/format.php';
function ulen(string $s):int{return function_exists('mb_strlen')?mb_strlen($s,'UTF-8'):strlen($s);}
function expect190(array $expected,array $actual):void{if($expected!==$actual)throw new RuntimeException(json_encode($actual));}
$brand='Iguatama Online';
expect190([$brand,'',0],news_article_source('  ','Antiga','https://old.example',12,['name'=>'Antiga','url'=>'https://old.example'],$brand));
expect190(['Prefeitura','',0],news_article_source('Prefeitura','','',0,[],$brand));
expect190(['gov.br','https://gov.br/noticia',0],news_article_source('https://gov.br/noticia','','',0,[],$brand));
expect190(['IBGE','https://ibge.gov.br',9],news_article_source('https://ibge.gov.br','','',9,['name'=>'IBGE','url'=>'https://ibge.gov.br'],$brand));
expect190(['Fonte manual','https://example.org',0],news_article_source('https://example.org','Fonte manual','https://example.org',0,[],$brand));
expect190(['Outra fonte','',0],news_article_source('Outra fonte','Antiga','https://old.example',12,['name'=>'Antiga','url'=>'https://old.example'],$brand));
expect190([$brand,'',0],news_article_source(null,'','',0,[],$brand));
foreach(['http://example.org','https://','ftp://example.org',str_repeat('a',161)] as $bad){
    $rejected=false;try{news_article_source($bad,'','',0,[],$brand);}catch(RuntimeException){$rejected=true;}
    if(!$rejected)throw new RuntimeException('Entrada inválida aceita: '.$bad);
}
echo "Fonte 1.0.190: padrão, nome, URL, edição, legado e rejeição verificados.\n";
