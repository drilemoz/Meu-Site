<?php
require_once __DIR__.'/../../category_migration.php';
$cats=$db->query('SELECT c.*, (SELECT COUNT(*) FROM articles a WHERE a.category_id=c.id) AS total FROM categories c ORDER BY sort_order,name')->fetchAll();
$defs=igua_migration_definitions();$history=json_decode(setting('portal_category_migrations',''),true)?:[];$canMigrate=role_allowed($me['role'],'backup');
$review=$canMigrate&&isset($_GET['migration']);
$names=array_column($cats,'name','id');
?>
<div class="panel"><h2>Categorias do portal</h2><p class="muted"><?=count($cats)?> categorias · <?=array_sum(array_column($cats,'total'))?> matérias com categoria principal</p>
<div class="form-grid"><?php foreach($cats as $c):?><div><strong><?=h($c['name'])?></strong> <small class="muted">· <?=(int)$c['total']?> matérias</small></div><?php endforeach;?></div>
<?php if($canMigrate&&!$review):?><p><a class="btn primary" href="<?=h(admin_link('categories').'&migration=1')?>"><?=$history?'Revisar classificação do acervo':'Migrar para as seis categorias'?></a></p><?php elseif(!$canMigrate):?><p class="muted">A migração definitiva é restrita a administradores.</p><?php endif;?></div>
<?php if($review):try{$snapshot=igua_migration_snapshot($db);$rows=$snapshot['rows'];$pending=count(array_filter($rows,static fn($r)=>igua_migration_suggest($r)===null));?>
<div class="panel"><h2>1. Revisar a migração</h2><p>Modelo final: <?=h(implode(' · ',$defs))?>. <?=count($snapshot['articles'])?> matérias, <?=count($snapshot['drafts'])?> rascunhos automáticos e <?=count($snapshot['revisions'])?> revisões serão preservados. Feche outras abas de edição antes de migrar. Escolha a categoria de cada item. As sugestões não alteram nada até a confirmação.</p>
<form method="post" action="<?=h(admin_link('portal_migration_apply'))?>" id="category-migration-form"><?=csrf_field()?>
<input type="hidden" name="fingerprint" value="<?=h($snapshot['hash'])?>"><input type="hidden" name="choices_json" value="">
<p><button type="button" class="btn outline" id="migration-ai">Sugerir com Gemini</button> <button type="button" class="btn outline" id="migration-filter" aria-pressed="false">Somente pendentes</button></p>
<small class="muted">Gemini é opcional: envia título, resumo e trecho do texto dos itens sem categoria definitiva à API configurada. Confira as sugestões antes de aplicar.</small>
<p id="migration-status" role="status"><?= $pending ?> sem sugestão inicial.</p>
<div id="migration-items">
<?php foreach($rows as $key=>$row):$suggest=igua_migration_suggest($row);$known=$row['key']!==null;?>
<div class="migration-item" data-item="<?=h($key)?>" data-known="<?=$known?'1':'0'?>"><strong><?=h($row['title']?:'Sem título')?></strong><small class="muted"> <?=h($row['status']==='autosave'?'Rascunho automático':($row['status']==='draft'?'Rascunho':'Publicada'))?> · <?=h($names[$row['category_id']]??'Sem categoria')?></small>
<label>Categoria final<select required name="choices[<?=h($key)?>]" data-choice><option value="">Escolha a categoria</option><?php foreach($defs as $slug=>$name):?><option value="<?=h($slug)?>" <?=$slug===$suggest?'selected':''?>><?=h($name)?></option><?php endforeach;?></select></label><small data-suggestion class="muted"><?=$known?'Categoria atual compatível':($suggest?'Sugestão pelo título — revise':'Aguardando classificação')?></small></div>
<?php endforeach;?></div>
<h2>2. Confirmar migração</h2><p>O sistema fará um backup protegido, corrigirá as referências e excluirá somente categorias antigas. Links individuais das notícias permanecem. Categorias antigas homogêneas redirecionam para a nova; categorias mistas abrem a busca geral.</p>
<label><input type="checkbox" name="confirm_migration" value="1" required> Revisei as categorias e autorizo a exclusão das antigas.</label>
<p><button class="btn primary" id="migration-submit">Aplicar migração definitiva</button> <a class="btn outline" href="<?=h(admin_link('categories'))?>">Cancelar</a></p></form></div>
<script src="/assets/js/category-migration.js?v=<?=h(igua_updater_version())?>" defer></script>
<link rel="stylesheet" href="/assets/css/category-migration.css?v=<?=h(igua_updater_version())?>">
<?php }catch(Throwable $e){igua_health_log('CATEGORY_MIGRATION_PREVIEW_FAILED',$e);?><div class="panel"><p>Não foi possível preparar o diagnóstico. Confira a Central de Saúde. Nenhuma mudança foi realizada.</p></div><?php }endif;?>
<?php if($history):?><div class="panel"><h2>Histórico de migrações</h2><?php foreach($history as $r):?><details><summary><?=h($r['date'])?> · <?=(int)$r['articles']?> matérias preservadas</summary><p><?=(int)$r['changed']?> reclassificadas · <?=(int)$r['removed']?> categorias removidas · <?=(int)$r['drafts']?> rascunhos · <?=(int)$r['revisions']?> revisões.</p><?php if($canMigrate):?><p>Backup protegido: <?=h($r['backup'])?>. <a href="<?=h(admin_link('backups'))?>">Abrir backups para recuperar</a></p><?php endif;?></details><?php endforeach;?></div><?php elseif(!$review):?><details class="panel"><summary>Ferramentas antigas (avançado)</summary><?php require __DIR__.'/../partials/categories_legacy.php';?></details><?php endif;?>
