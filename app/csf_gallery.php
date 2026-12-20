<?php
declare(strict_types=1);
require_once __DIR__.'/csf.php';
/** Leitura do HTML original autenticado. Não extrai arquivos nem duplica imagens. */
function igua_csf_parse_gallery(string $html): array {
    $decode=static fn(string $s): string=>trim(html_entity_decode(strip_tags($s),ENT_QUOTES|ENT_HTML5,'UTF-8'));
    preg_match_all('~<article class="gallery-card"([^>]*)>(.*?)</article>~s',$html,$cards,PREG_SET_ORDER);
    $rows=[];
    foreach($cards as $card){
        $a=[];preg_match_all('~data-([a-z]+)="([^"]*)"~',$card[1],$attrs,PREG_SET_ORDER);
        foreach($attrs as $attr)$a[$attr[1]]=$decode($attr[2]);
        if(!preg_match('~<img\b[^>]*src="fotos/(CSF-[0-9]{4})\.png"~',$card[2],$id)
        ||!preg_match('~<h2><a[^>]*>(.*?)</a></h2>~s',$card[2],$title)
        ||!preg_match('~<p class="note">([^<]*)<br\s*/>([^<]*)</p>~',$card[2],$meta))throw new RuntimeException('Registro histórico inválido.');
        $key=$id[1];$file='fotos/'.$key.'.png';
        if(isset($rows[$key])||!igua_csf_entry($file)||!igua_csf_entry('ficha-'.$key.'.html'))throw new RuntimeException('Registro histórico não catalogado.');
        $rows[$key]=['id'=>$key,'file'=>$file,'title'=>$decode($title[1]),'credit'=>$decode($meta[1]),'theme'=>$a['tema']??'','theme_label'=>$decode($meta[2]),'search'=>$a['search']??'','caption_confirmed'=>($a['caption']??'')==='sim','credit_confirmed'=>($a['credit']??'')==='sim'];
    }
    $expected=count(array_filter(array_keys(igua_csf_manifest()['entries']),static fn($n)=>str_starts_with($n,'fotos/')));
    if(count($rows)!==$expected)throw new RuntimeException('Catálogo histórico incompleto.');
    return $rows;
}
function igua_csf_gallery(): array {
    $html=igua_csf_read('galeria.html');
    if($html===null)throw new RuntimeException('Galeria histórica indisponível.');
    return igua_csf_parse_gallery($html);
}
function igua_csf_reviews(PDO $db): array {
    $stmt=$db->query("SELECT name,value FROM settings WHERE name LIKE 'csf!_review!_%' ESCAPE '!'");
    $rows=[];
    foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $row){
        $id=substr($row['name'],11);
        if(!preg_match('/^CSF-[0-9]{4}$/D',$id)||!igua_csf_entry('fotos/'.$id.'.png'))continue;
        $review=json_decode($row['value'],true);
        if(is_array($review)){
            $clean=[];foreach(['caption','credit','notes','rights'] as $key)if(isset($review[$key])&&is_string($review[$key]))$clean[$key]=$review[$key];
            $rows[$id]=$clean;
        }
    }
    return $rows;
}
function igua_csf_review_input(array $input): array {
    $out=[];
    foreach(['caption'=>1000,'credit'=>300,'notes'=>2000] as $key=>$limit){
        $v=$input[$key]??'';
        if(!is_string($v)||strlen($v)>$limit*4||!preg_match('//u',$v)||ulen($v)>$limit)throw new InvalidArgumentException('Texto editorial inválido ou muito longo.');
        $out[$key]=trim($v);
    }
    $rights=$input['rights']??'pending';
    if(!in_array($rights,['pending','requested','documented','denied'],true))throw new InvalidArgumentException('Situação de direitos inválida.');
    $out['rights']=$rights;
    if($rights==='documented'&&$out['notes']==='')throw new InvalidArgumentException('Registre a referência da autorização nas observações.');
    return $out;
}
function igua_csf_rights_labels(): array {
    return ['pending'=>'Pendente','requested'=>'Solicitada','documented'=>'Documento registrado','denied'=>'Negada'];
}
function igua_csf_fold(string $s): string {
    if(function_exists('iconv')){$ascii=@iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$s);if(is_string($ascii)&&$ascii!=='')$s=$ascii;}
    return strtolower($s);
}
function igua_csf_filter(array $records,array $reviews,string $query,string $theme,string $rights): array {
    $words=preg_split('/\s+/',trim(igua_csf_fold($query)),-1,PREG_SPLIT_NO_EMPTY);
    return array_filter($records,static function(array $r)use($reviews,$words,$theme,$rights): bool {
        $review=$reviews[$r['id']]??[];
        if($theme!==''&&$r['theme']!==$theme)return false;
        if($rights!==''&&($review['rights']??'pending')!==$rights)return false;
        $hay=igua_csf_fold(implode(' ',[$r['id'],$r['title'],$r['credit'],$r['theme_label'],$r['search'],$review['caption']??'',$review['credit']??'']));
        foreach($words as $word)if(!str_contains($hay,$word))return false;
        return true;
    });
}
function igua_csf_gallery_url(array $params=[]): string {
    return '/admin.php?'.http_build_query(['action'=>'csf_gallery']+$params,'','&',PHP_QUERY_RFC3986);
}
