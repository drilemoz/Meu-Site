<?php
declare(strict_types=1);
require __DIR__.'/../app/bootstrap.php';
require_once __DIR__.'/../app/csf.php';
header('Cache-Control: private, no-store, max-age=0');
header('Pragma: no-cache');
header('X-Robots-Tag: noindex, nofollow, noarchive');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'none'; img-src 'self'; style-src 'self'; script-src 'self'; base-uri 'none'; form-action 'none'; frame-ancestors 'none'");
if(!in_array($_SERVER['REQUEST_METHOD']??'GET',['GET','HEAD'],true)){http_response_code(405);exit;}
if(!installed()||!igua_webroot_diagnosis()['ok']||igua_security_blocked()){http_response_code(404);exit;}
$me=admin_user();
if(!$me||($me['role']??'')!=='admin'){http_response_code(403);exit('Acesso exclusivo à administração.');}
try{
    // Revalidar a conta a cada requisição, inclusive fotografias e folhas de estilo.
    $db=db();$stmt=$db->prepare('SELECT role,active FROM users WHERE id=? LIMIT 1');$stmt->execute([(int)$me['id']]);$fresh=$stmt->fetch();
    if(!$fresh||!$fresh['active']||$fresh['role']!=='admin'){http_response_code(403);exit;}
    // Exportações exclusivamente administrativas, disponíveis também com acervo desativado.
    $export=$_GET['export']??null;
    if($export!==null){
        require_once __DIR__.'/../app/csf_portability.php';
        if(!in_array($export,['archive','reviews'],true)){http_response_code(404);exit;}
        if($export==='reviews'){
            $bytes=igua_csf_export_reviews(igua_csf_reviews($db));
            if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
            header('Content-Type: application/json; charset=UTF-8');
            header('Content-Disposition: attachment; filename="caminho-do-sao-francisco-revisoes.json"');
            header('Content-Length: '.strlen($bytes));
            if(($_SERVER['REQUEST_METHOD']??'GET')!=='HEAD')echo $bytes;
            exit;
        }
        if(!igua_csf_present()){http_response_code(404);exit('ZIP original indisponível.');}
        $stream=@fopen(igua_csf_archive(),'rb');
        if($stream===false){http_response_code(404);exit;}
        try{
            $manifest=igua_csf_manifest();$ctx=hash_init('sha256');
            if(hash_update_stream($ctx,$stream)!==(int)$manifest['size']||!hash_equals($manifest['sha256'],hash_final($ctx))||!rewind($stream)){
                http_response_code(409);exit('O ZIP não corresponde à edição histórica original.');
            }
            if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="Caminho-do-Sao-Francisco-v1.0.0-portal-limpo.zip"');
            header('Content-Length: '.$manifest['size']);
            if(($_SERVER['REQUEST_METHOD']??'GET')!=='HEAD')fpassthru($stream);
        }finally{fclose($stream);}
        exit;
    }
    if(igua_csf_state($db)!=='private'){http_response_code(404);exit('Acervo desativado.');}
    if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
    $name=$_GET['file']??'index.html';
    if(!igua_csf_entry($name)){http_response_code(404);exit;}
    $content=igua_csf_read($name);
    if($content===null){http_response_code(404);exit('Arquivo do acervo indisponível.');}
    $type=match(pathinfo($name,PATHINFO_EXTENSION)){
        'html'=>'text/html; charset=UTF-8','css'=>'text/css; charset=UTF-8','js'=>'application/javascript; charset=UTF-8','png'=>'image/png',
    };
    if(str_ends_with($name,'.html'))$content=igua_csf_rewrite_html($content);
    header('Content-Type: '.$type);header('Content-Length: '.strlen($content));
    if(($_SERVER['REQUEST_METHOD']??'GET')!=='HEAD')echo $content;
}catch(Throwable $e){http_response_code(503);exit('Acervo temporariamente indisponível.');}
