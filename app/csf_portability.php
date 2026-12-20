<?php
declare(strict_types=1);
require_once __DIR__.'/csf_gallery.php';
const IGUA_CSF_REVIEW_LIMIT=2097152;
const IGUA_CSF_REVIEW_FORMAT='igua-csf-reviews-v1';

/** Apenas revisões editoriais; nunca exportar configurações, usuários ou credenciais. */
function igua_csf_export_reviews(array $reviews): string {
    $validated=[];
    foreach($reviews as $id=>$review){
        if(!is_string($id)||!preg_match('/^CSF-[0-9]{4}$/D',$id)||!igua_csf_entry('fotos/'.$id.'.png')||!is_array($review))
            throw new InvalidArgumentException('Revisão não pertence ao catálogo.');
        $validated[$id]=igua_csf_review_input($review);
    }
    $json=json_encode(['format'=>IGUA_CSF_REVIEW_FORMAT,'archive_sha256'=>igua_csf_manifest()['sha256'],
        'reviews'=>(object)$validated],JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR);
    if(strlen($json)>IGUA_CSF_REVIEW_LIMIT)throw new RuntimeException('Revisões excedem o limite de exportação.');
    return $json;
}

function igua_csf_import_reviews(string $json): array {
    if(strlen($json)>IGUA_CSF_REVIEW_LIMIT)throw new InvalidArgumentException('Arquivo de revisões maior que 2 MiB.');
    try{$data=json_decode($json,false,16,JSON_THROW_ON_ERROR);}catch(JsonException $e){throw new InvalidArgumentException('Arquivo JSON inválido.');}
    if(!($data instanceof stdClass)||($data->format??null)!==IGUA_CSF_REVIEW_FORMAT
        ||!is_string($data->archive_sha256??null)||!hash_equals(igua_csf_manifest()['sha256'],$data->archive_sha256)
        ||!(($data->reviews??null) instanceof stdClass))throw new InvalidArgumentException('Backup incompatível com esta edição do acervo.');
    $rows=(array)$data->reviews;
    if(count($rows)>116)throw new InvalidArgumentException('Quantidade de revisões inválida.');
    $out=[];
    foreach($rows as $id=>$review){
        if(!is_string($id)||!preg_match('/^CSF-[0-9]{4}$/D',$id)||!igua_csf_entry('fotos/'.$id.'.png')||!($review instanceof stdClass))
            throw new InvalidArgumentException('Fotografia desconhecida no backup.');
        $values=(array)$review;
        $keys=['caption','credit','notes','rights'];
        if(count($values)!==count($keys)||array_diff($keys,array_keys($values)))throw new InvalidArgumentException('Campos de revisão inválidos.');
        $out[$id]=igua_csf_review_input($values);
    }
    return $out;
}

/** Atomicidade no banco; revisões existentes nunca são substituídas pelo importador. */
function igua_csf_restore_reviews(PDO $db,array $reviews): array {
    $db->beginTransaction();
    try{
        $check=$db->prepare('SELECT name FROM settings WHERE name=? FOR UPDATE');
        $insert=$db->prepare('INSERT INTO settings (name,value) VALUES (?,?)');
        $added=0;$preserved=0;
        foreach($reviews as $id=>$review){
            $key='csf_review_'.$id;
            $check->execute([$key]);$exists=$check->fetchColumn();$check->closeCursor();
            if($exists!==false){$preserved++;continue;}
            $insert->execute([$key,json_encode($review,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);
            $added++;
        }
        $db->commit();
        return ['added'=>$added,'preserved'=>$preserved];
    }catch(Throwable $e){if($db->inTransaction())$db->rollBack();throw $e;}
}
