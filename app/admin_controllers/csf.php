<?php
declare(strict_types=1);
require_once __DIR__.'/../csf.php';
require_ability('manage_settings',$me);
if(($me['role']??'')!=='admin')throw new RuntimeException('Somente administradores podem gerenciar o acervo.');
if(!igua_webroot_diagnosis()['ok'])throw new RuntimeException('Verifique a raiz pública antes de gerenciar o acervo.');
if($action==='csf_restore'){
    require_once __DIR__.'/../csf_portability.php';
    if(!igua_csf_verify(igua_csf_archive()))throw new RuntimeException('Instale primeiro o ZIP original íntegro.');
    $upload=$_FILES['review_backup']??[];
    if(!isset($upload['error'],$upload['tmp_name'])||$upload['error']!==UPLOAD_ERR_OK||!is_uploaded_file($upload['tmp_name'])
        ||filesize($upload['tmp_name'])>IGUA_CSF_REVIEW_LIMIT)throw new InvalidArgumentException('Selecione o JSON de revisões, de até 2 MiB.');
    $json=file_get_contents($upload['tmp_name'],false,null,0,IGUA_CSF_REVIEW_LIMIT+1);
    if($json===false)throw new RuntimeException('Não foi possível ler o backup.');
    $result=igua_csf_restore_reviews($db,igua_csf_import_reviews($json));
    flash('Revisões restauradas: '.$result['added'].' novas; '.$result['preserved'].' existentes preservadas. Nenhum conteúdo foi publicado.');
}elseif($action==='csf_review'){
    require_once __DIR__.'/../csf_gallery.php';
    if(igua_csf_state($db)!=='private'||!igua_csf_present())throw new RuntimeException('Acervo indisponível.');
    $id=$_POST['photo']??null;
    if(!is_string($id)||!preg_match('/^CSF-[0-9]{4}$/D',$id)||!isset(igua_csf_gallery()[$id]))throw new InvalidArgumentException('Fotografia inválida.');
    $review=igua_csf_review_input($_POST);
    $db->prepare('INSERT INTO settings (name,value) VALUES (?,?) ON DUPLICATE KEY UPDATE value=VALUES(value)')->execute(['csf_review_'.$id,json_encode($review,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);
    igua_security_event('admin_action',$action);
    flash('Revisão editorial salva. O registro original permanece intacto e privado.');
    redirect(igua_csf_gallery_url(['photo'=>$id]));
}elseif($action==='csf_toggle'){
    $state=(string)($_POST['state']??'');
    if($state==='private'&&(!class_exists('ZipArchive')||!igua_csf_verify(igua_csf_archive())))throw new RuntimeException('O pacote original está ausente ou inválido. Instale o ZIP verificado.');
    igua_csf_set_state($db,$state);
    flash($state==='private'?'Visualização privada ativada. Nada foi publicado.':'Acervo desativado; o ZIP foi preservado.');
}elseif($action==='csf_delete'){
    if(($_POST['confirmation']??'')!=='EXCLUIR')throw new InvalidArgumentException('Digite EXCLUIR para confirmar.');
    igua_csf_set_state($db,'disabled');
    igua_csf_delete_archive();
    $db->exec("DELETE FROM settings WHERE name LIKE 'csf!_review!_%' ESCAPE '!'");
    flash('Acervo e revisões editoriais excluídos deste servidor. Notícias, páginas legais e biblioteca de mídias foram preservadas.');
}elseif($action==='csf_install'){
    if(!class_exists('ZipArchive'))throw new RuntimeException('A extensão PHP ZipArchive é necessária.');
    $upload=$_FILES['archive']??[];
    if(!isset($upload['error'],$upload['tmp_name'])||$upload['error']!==UPLOAD_ERR_OK||!is_uploaded_file($upload['tmp_name'])||!igua_csf_verify($upload['tmp_name']))
        throw new InvalidArgumentException('Selecione o ZIP original Caminho do São Francisco v1.0.0 (arquivo íntegro).');
    $target=igua_csf_archive();
    if(is_link($target)||file_exists($target))throw new RuntimeException('Já existe um pacote. Exclua-o explicitamente antes de reinstalar.');
    $temp=IGUA_STORAGE.'/.csf-'.bin2hex(random_bytes(12)).'.tmp';
    try{
        if(!move_uploaded_file($upload['tmp_name'],$temp)||!@chmod($temp,0600)||!igua_csf_verify($temp)||!@link($temp,$target))throw new RuntimeException('Não foi possível instalar o pacote com segurança em storage.');
        igua_csf_set_state($db,'private');
    }finally{if(is_file($temp)&&!is_link($temp))@unlink($temp);}
    flash('Acervo instalado em área privada. Nenhuma publicação foi realizada.');
}
igua_security_event('admin_action',$action);
redirect('/admin.php?action=legal_apps');
