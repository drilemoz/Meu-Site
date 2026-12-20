<?php
declare(strict_types=1);
/** Módulo opcional: a edição histórica continua privada, fora da raiz pública. */
function igua_csf_manifest(): array {
    static $manifest=null;
    return $manifest??=json_decode((string)file_get_contents(__DIR__.'/csf_manifest.json'),true,512,JSON_THROW_ON_ERROR);
}
function igua_csf_archive(): string {return IGUA_STORAGE.'/caminho-do-sao-francisco.zip';}
function igua_csf_state(PDO $db): string {
    $stmt=$db->prepare('SELECT value FROM settings WHERE name=?');$stmt->execute(['csf_visibility']);
    $state=$stmt->fetchColumn();
    return $state===false?'private':($state==='private'?'private':'disabled');
}
function igua_csf_set_state(PDO $db,string $state): void {
    if(!in_array($state,['private','disabled'],true))throw new InvalidArgumentException('Estado inválido.');
    $db->prepare('INSERT INTO settings (name,value) VALUES (?,?) ON DUPLICATE KEY UPDATE value=VALUES(value)')->execute(['csf_visibility',$state]);
}
function igua_csf_present(): bool {
    $file=igua_csf_archive();
    return !is_link($file)&&is_file($file)&&is_readable($file)&&filesize($file)===(int)igua_csf_manifest()['size'];
}
function igua_csf_verify(string $file): bool {
    $m=igua_csf_manifest();
    return !is_link($file)&&is_file($file)&&filesize($file)===(int)$m['size']&&hash_equals($m['sha256'],(string)hash_file('sha256',$file));
}
function igua_csf_entry(mixed $name): ?array {
    if(!is_string($name)||!preg_match('~\A(?:(?:index|acervo|cronologia|fontes|galeria|iguatama|mapas|restauracao|temas|ficha-CSF-[0-9]{4})\.html|estilo\.css|site\.js|fotos/CSF-[0-9]{4}\.png)\z~D',$name))return null;
    return igua_csf_manifest()['entries'][$name]??null;
}
function igua_csf_url(string $file): string {return '/csf.php?file='.rawurlencode($file);}
function igua_csf_rewrite_html(string $html): string {
    // Apenas HTML autenticado pelo manifesto entra aqui. Mantém links externos e âncoras.
    $html=preg_replace_callback('~\b(href|src)="([^"]*)"~i',static function(array $match):string {
        $value=html_entity_decode($match[2],ENT_QUOTES|ENT_HTML5,'UTF-8');
        $parts=parse_url($value);
        if($parts===false||isset($parts['scheme'],$parts['host'])||isset($parts['scheme'])||isset($parts['host'])||empty($parts['path'])||!igua_csf_entry($parts['path']))return $match[0];
        $url=igua_csf_url($parts['path']);
        if(isset($parts['query']))$url.='&'.$parts['query'];
        if(isset($parts['fragment']))$url.='#'.$parts['fragment'];
        return $match[1].'="'.htmlspecialchars($url,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8').'"';
    },$html)??$html;
    return str_replace('EDIÇÃO PRIVADA DE PESQUISA · PUBLICAÇÃO NÃO AUTORIZADA</div>',
        'EDIÇÃO PRIVADA DE PESQUISA · PUBLICAÇÃO NÃO AUTORIZADA · <a href="/admin.php?action=legal_apps">Voltar ao painel de Páginas</a> · <a href="/admin.php?action=csf_gallery">Galeria integrada</a></div>',$html);
}
function igua_csf_read(string $file): ?string {
    $meta=igua_csf_entry($file);
    if(!$meta||!igua_csf_present()||!class_exists('ZipArchive'))return null;
    $zip=new ZipArchive();
    if($zip->open(igua_csf_archive(),ZipArchive::RDONLY)!==true)return null;
    try {
        $info=$zip->statName($file);
        if(!$info||(int)$info['size']!==(int)$meta['size'])return null;
        $bytes=$zip->getFromName($file,(int)$meta['size']);
        if(!is_string($bytes)||strlen($bytes)!==(int)$meta['size']||!hash_equals($meta['sha256'],hash('sha256',$bytes)))return null;
        return $bytes;
    }finally{$zip->close();}
}
function igua_csf_delete_archive(): void {
    $file=igua_csf_archive();
    if(is_link($file)|| (file_exists($file)&&!is_file($file)))throw new RuntimeException('O caminho do acervo não é um arquivo regular. Remova-o pelo administrador do servidor.');
    if(is_file($file)&&!@unlink($file))throw new RuntimeException('Acervo desativado, mas o servidor não permitiu excluir o ZIP privado. Verifique as permissões de storage.');
}
