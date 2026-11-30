<?php
require_once __DIR__.'/../app/gemini_api.php';
foreach(['summary','seo','audit'] as $task){
 $job=igua_gemini_prompt($task,'Notícia','','Evento em Iguatama.');
 if($job['limit']!==($task==='audit'?4000:150))throw new RuntimeException('Limite incorreto');
 if($task==='audit'&&($job['field']!=='audit'||!str_contains($job['prompt'],'Não afirme ter consultado fontes externas')))throw new RuntimeException('Auditoria incorreta');
}
echo "Assistência editorial: contratos aprovados.\n";
