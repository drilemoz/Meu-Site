<?php
declare(strict_types=1);
require_once __DIR__.'/../app/category_migration.php';
require_once __DIR__.'/../app/admin_controllers/post_routes.php';
function mig188(bool $ok,string $msg):void{if(!$ok)throw new RuntimeException($msg);echo "OK: $msg\n";}
mig188(count(igua_migration_definitions())===6,'seis categorias únicas');
mig188(igua_migration_key('Região')==='regional'&&igua_migration_key('Brasil-2')==='brasil'&&igua_migration_key('Saúde')===null,'aliases e duplicatas');
mig188(igua_migration_suggest(['key'=>null,'title'=>'Obra em Iguatama'])==='cidade','sugestão local');
mig188(igua_migration_suggest(['key'=>null,'title'=>'Campeonato de Iguatama'])==='esportes','esportes por título');
mig188(igua_migration_suggest(['key'=>null,'title'=>'Novo tratamento'])===null,'ambiguidade não recebe destino arbitrário');
$s=['rows'=>['a1'=>[], 'd1_0'=>[]]];
igua_migration_validate($s,['a1'=>'cidade','d1_0'=>'mundo']);
foreach([['a1'=>'cidade'],['a1'=>'cidade','d1_0'=>'geral'],['a1'=>'cidade','a2'=>'mundo']] as $bad){$rejected=false;try{igua_migration_validate($s,$bad);}catch(RuntimeException){$rejected=true;}mig188($rejected,'plano incompleto ou inválido rejeitado');}
mig188(igua_migration_remap_extras([1,2,3,4,5],[1=>'brasil',2=>'brasil',3=>null,4=>'regional',5=>'cidade'],['brasil'=>10,'regional'=>11,'cidade'=>12],12)===[10,11],'associações secundárias remapeadas sem duplicatas');
mig188(igua_admin_post_module('portal_migration_apply')==='editorial'&&igua_admin_post_module('portal_migration_suggest')==='editorial','rotas privadas');
