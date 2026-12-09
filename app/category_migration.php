<?php
declare(strict_types=1);
require_once __DIR__.'/portal_options.php';

function igua_migration_definitions(): array {
    return ['cidade'=>'Cidade','regional'=>'Regional','minas-gerais'=>'Minas Gerais','brasil'=>'Brasil','mundo'=>'Mundo','esportes'=>'Esportes'];
}
function igua_migration_key(string $name): ?string {
    $s=strtolower(trim((string)iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$name)));
    $s=trim((string)preg_replace('/[^a-z0-9]+/','-',$s),'-');
    return match($s){'cidade','iguatama'=>'cidade','regional','regiao','noticias-da-regiao'=>'regional','minas-gerais','mg'=>'minas-gerais','brasil','brasil-2','nacional'=>'brasil','mundo','internacional'=>'mundo','esportes','esporte'=>'esportes',default=>null};
}
function igua_migration_json(mixed $v): string {return json_encode($v,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);}
function igua_migration_setting(PDO $db,string $name): string {
    $s=$db->prepare('SELECT value FROM settings WHERE name=?');$s->execute([$name]);return (string)$s->fetchColumn();
}
function igua_migration_snapshot(PDO $db,bool $lock=false): array {
    $suffix=$lock?' FOR UPDATE':'';
    $cats=$db->query('SELECT * FROM categories ORDER BY id'.$suffix)->fetchAll(PDO::FETCH_ASSOC);
    $articles=$db->query('SELECT id,category_id,title,summary,body,slug,status FROM articles ORDER BY id'.$suffix)->fetchAll(PDO::FETCH_ASSOC);
    $drafts=$db->query('SELECT user_id,article_id,payload FROM article_drafts ORDER BY user_id,article_id'.$suffix)->fetchAll(PDO::FETCH_ASSOC);
    $extras=$db->query('SELECT article_id,category_id FROM article_categories ORDER BY article_id,category_id'.$suffix)->fetchAll(PDO::FETCH_ASSOC);
    $revisions=$db->query('SELECT id,article_id,snapshot_json FROM article_revisions ORDER BY id'.$suffix)->fetchAll(PDO::FETCH_ASSOC);
    $map=[];foreach($cats as $c)$map[(int)$c['id']]=igua_migration_key($c['name'])??igua_migration_key($c['slug']);
    $rows=[];
    foreach($articles as $a){$id=(int)$a['id'];$rows['a'.$id]=['id'=>$id,'title'=>$a['title'],'summary'=>$a['summary'],'body'=>$a['body'],'category_id'=>(int)$a['category_id'],'status'=>$a['status'],'key'=>$map[(int)$a['category_id']]??null];}
    foreach($drafts as $d){
        $p=json_decode($d['payload'],true,64,JSON_THROW_ON_ERROR);if(!is_array($p['fields']??null))throw new RuntimeException('Rascunho inválido. Recupere-o antes de migrar.');
        $f=$p['fields'];$cid=(int)($f['category_id']??0);$id=(int)$d['article_id'];
        $rows['d'.$d['user_id'].'_'.$id]=['id'=>$id,'title'=>(string)($f['title']??'Rascunho sem título'),'summary'=>(string)($f['summary']??''),'body'=>(string)($f['body']??''),'category_id'=>$cid,'status'=>'autosave','key'=>$map[$cid]??($rows['a'.$id]['key']??null)];
    }
    $hash=hash('sha256',igua_migration_json([$cats,$articles,$drafts,$extras,$revisions]));
    return compact('cats','articles','drafts','extras','revisions','rows','map','hash');
}
function igua_migration_suggest(array $row): ?string {
    if($row['key']!==null)return $row['key'];
    $t=strtolower((string)iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$row['title']));
    if(preg_match('/\b(futebol|campeonato|libertadores|copa do mundo|brasileirao|atletico-mg|cruzeiro esporte|vole(i|ibol)|olimpiadas)\b/',$t))return 'esportes';
    if(preg_match('/\biguatama\b/',$t))return 'cidade';
    if(preg_match('/\b(arcos|bambui|pains|formiga|corrego fundo|divinopolis|piumhi|doresopolis)\b/',$t))return 'regional';
    if(preg_match('/\b(minas gerais|governo de minas|almg)\b/',$t))return 'minas-gerais';
    if(preg_match('/\b(brasil|governo federal|congresso nacional|inss|bolsa familia)\b/',$t))return 'brasil';
    return null;
}
function igua_migration_validate(array $snapshot,array $choices): void {
    if(count($choices)!==count($snapshot['rows'])||array_diff_key($choices,$snapshot['rows'])||array_diff_key($snapshot['rows'],$choices))throw new RuntimeException('A lista está incompleta ou mudou. Recarregue e revise todas as matérias e rascunhos.');
    foreach($choices as $key=>$value)if(!is_string($value)||!isset(igua_migration_definitions()[$value]))throw new RuntimeException('Escolha uma das seis categorias para cada item.');
}
function igua_migration_remap_extras(array $extras,array $oldMap,array $ids,int $primary): array {
    $out=[];foreach($extras as $old){$key=$oldMap[(int)$old]??null;if($key!==null&&isset($ids[$key])&&$ids[$key]!==$primary)$out[]=$ids[$key];}return array_values(array_unique($out));
}
function igua_migration_write_setting(PDO $db,string $name,array $value): void {
    $json=igua_migration_json($value);if(strlen($json)>60000)throw new RuntimeException('Histórico de categorias excede o limite seguro. Nenhuma alteração foi confirmada.');igua_portal_setting_write($db,$name,$json);
}
function igua_migration_execute(PDO $db,array $choices,string $hash): array {
    $before=igua_migration_snapshot($db);igua_migration_validate($before,$choices);
    if(!hash_equals($before['hash'],$hash))throw new RuntimeException('O acervo mudou desde a revisão. Recarregue a página.');
    $backup=make_backup($db,'manual');igua_backup_pin($backup,true);
    $db->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');$db->beginTransaction();
    try{
        $s=igua_migration_snapshot($db,true);if(!hash_equals($hash,$s['hash']))throw new RuntimeException('O acervo mudou durante o backup. Recarregue e tente novamente.');
        igua_migration_validate($s,$choices);
        $ids=[];$slugs=[];$defs=igua_migration_definitions();
        foreach($defs as $key=>$name){
            $candidate=null;foreach($s['cats'] as $c)if($c['slug']===$key){$candidate=$c;break;}
            if(!$candidate)foreach($s['cats'] as $c)if(($s['map'][(int)$c['id']]??null)===$key){$candidate=$c;break;}
            if($candidate){$id=(int)$candidate['id'];$slug=$candidate['slug'];$db->prepare('UPDATE categories SET name=?,sort_order=? WHERE id=?')->execute([$name,count($ids),$id]);}
            else{$slug=$key;$db->prepare('INSERT INTO categories(name,slug,sort_order) VALUES(?,?,?)')->execute([$name,$slug,count($ids)]);$id=(int)$db->lastInsertId();}
            $ids[$key]=$id;$slugs[$key]=$slug;
        }
        $byArticle=[];$destinations=[];$changed=0;
        $upd=$db->prepare('UPDATE articles SET category_id=?,updated_at=updated_at WHERE id=?');
        foreach($s['articles'] as $a){$id=(int)$a['id'];$key=$choices['a'.$id];$byArticle[$id]=$ids[$key];$destinations[(int)$a['category_id']][$key]=true;if((int)$a['category_id']!==$ids[$key]){$upd->execute([$ids[$key],$id]);$changed++;}}
        // Preserve secondary associations only when they correspond to a retained editorial category.
        $db->exec('DELETE FROM article_categories');$insert=$db->prepare('INSERT IGNORE INTO article_categories(article_id,category_id) VALUES(?,?)');
        foreach($s['extras'] as $e){$id=(int)$e['article_id'];$old=(int)$e['category_id'];$key=$s['map'][$old]??null;$destinations[$old][$choices['a'.$id]]=true;if($key!==null&&$ids[$key]!==$byArticle[$id])$insert->execute([$id,$ids[$key]]);}
        $updateRevision=$db->prepare('UPDATE article_revisions SET snapshot_json=? WHERE id=?');
        foreach($s['revisions'] as $r){$p=json_decode($r['snapshot_json'],true,64,JSON_THROW_ON_ERROR);if(!is_array($p)||!isset($byArticle[(int)$r['article_id']]))throw new RuntimeException('Revisão inválida. Migração cancelada.');$key=$s['map'][(int)($p['category_id']??0)]??null;$p['category_id']=$key!==null?$ids[$key]:$byArticle[(int)$r['article_id']];$p['categories']=igua_migration_remap_extras((array)($p['categories']??[]),$s['map'],$ids,$p['category_id']);$updateRevision->execute([igua_migration_json($p),$r['id']]);}
        $updateDraft=$db->prepare('UPDATE article_drafts SET payload=?,updated_at=updated_at WHERE user_id=? AND article_id=?');
        foreach($s['drafts'] as $d){$p=json_decode($d['payload'],true,64,JSON_THROW_ON_ERROR);$key=$choices['d'.$d['user_id'].'_'.$d['article_id']];$p['fields']['category_id']=(string)$ids[$key];$p['fields']['extra_categories[]']=array_map('strval',igua_migration_remap_extras((array)($p['fields']['extra_categories[]']??[]),$s['map'],$ids,$ids[$key]));$updateDraft->execute([igua_migration_json($p),$d['user_id'],$d['article_id']]);}
        $aliases=json_decode(igua_migration_setting($db,'portal_category_aliases'),true)?:[];$removed=0;
        foreach($s['cats'] as $c){$id=(int)$c['id'];if(in_array($id,$ids,true))continue;$key=$s['map'][$id]??null;$targets=array_keys($destinations[$id]??[]);$aliases[$c['slug']]=$key!==null?$slugs[$key]:(count($targets)===1?$slugs[$targets[0]]:'');$db->prepare('DELETE FROM categories WHERE id=?')->execute([$id]);$removed++;}
        // Resolve older alias chains and never shadow a live slug.
        foreach($aliases as $old=>$target){$seen=[$old=>true];while($target!==''&&!in_array($target,$slugs,true)&&isset($aliases[$target])&&!isset($seen[$target])){$seen[$target]=true;$target=$aliases[$target];}$aliases[$old]=in_array($target,$slugs,true)?$target:'';if(in_array($old,$slugs,true))unset($aliases[$old]);}
        igua_migration_write_setting($db,'portal_category_aliases',$aliases);
        igua_migration_write_setting($db,'portal_active_categories',array_values($ids));
        igua_migration_write_setting($db,'home_category_ids',[$ids['cidade'],$ids['minas-gerais'],$ids['brasil'],$ids['mundo'],$ids['esportes']]);
        igua_portal_setting_write($db,'home_region_category',(string)$ids['regional']);
        $opts=igua_portal_options(igua_migration_setting($db,'portal_options'));$opts['nav_local']=(string)$ids['cidade'];$opts['nav_events']=(string)$ids['regional'];igua_migration_write_setting($db,'portal_options',$opts);
        if((int)$db->query('SELECT COUNT(*) FROM categories')->fetchColumn()!==6||(int)$db->query('SELECT COUNT(*) FROM articles WHERE category_id IS NULL')->fetchColumn()!==0)throw new RuntimeException('Falha na integridade das categorias.');
        $after=$db->query('SELECT id,slug FROM articles ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);$expected=array_map(static fn($a)=>['id'=>$a['id'],'slug'=>$a['slug']],$s['articles']);if($after!==$expected)throw new RuntimeException('Falha na preservação das matérias.');
        foreach(['article_drafts'=>'drafts','article_revisions'=>'revisions'] as $table=>$field)if((int)$db->query('SELECT COUNT(*) FROM '.$table)->fetchColumn()!==count($s[$field]))throw new RuntimeException('Falha na preservação do histórico editorial.');
        $report=['date'=>date(DATE_ATOM),'articles'=>count($after),'changed'=>$changed,'drafts'=>count($s['drafts']),'revisions'=>count($s['revisions']),'removed'=>$removed,'backup'=>$backup];
        $history=json_decode(igua_migration_setting($db,'portal_category_migrations'),true)?:[];array_unshift($history,$report);igua_migration_write_setting($db,'portal_category_migrations',array_slice($history,0,20));
        $db->commit();return $report;
    }catch(Throwable $e){if($db->inTransaction())$db->rollBack();throw $e;}
}
