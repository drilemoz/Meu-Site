<?php
require_once __DIR__.'/../../csf_gallery.php';
?>
<div class="csf-admin">
  <p><a href="<?=h(admin_link('legal_apps'))?>">← Páginas</a></p>
<?php
if(!igua_csf_present()||igua_csf_state($db)!=='private'||!class_exists('ZipArchive')||!igua_webroot_diagnosis()['ok']){
    echo '<section class="panel"><h2>Galeria indisponível</h2><p>Instale ou reative o acervo em Páginas. Nenhuma fotografia ficará acessível enquanto estiver desativado.</p></section></div>';return;
}
try{$records=igua_csf_gallery();$reviews=igua_csf_reviews($db);}
catch(Throwable $e){echo '<section class="panel" role="alert">Não foi possível carregar o catálogo histórico. Confira o pacote original.</section></div>';return;}
$labels=igua_csf_rights_labels();
$photo=is_string($_GET['photo']??null)?$_GET['photo']:'';
if($photo!==''):
    $r=$records[$photo]??null;
    if(!$r){echo '<section class="panel">Fotografia não encontrada.</section></div>';return;}
    $review=$reviews[$photo]??[];
?>
  <section class="panel">
    <div class="csf-head"><div><p class="muted"><?=h($r['id'])?> · <?=h($r['theme_label'])?></p><h2><?=h($r['title'])?></h2></div><a class="btn outline" href="<?=h(igua_csf_gallery_url())?>">Todas as fotos</a></div>
    <div class="csf-detail">
      <figure class="csf-figure"><a href="<?=h(igua_csf_url($r['file']))?>"><img src="<?=h(igua_csf_url($r['file']))?>" alt="<?=h($r['title'])?>" decoding="async"></a><figcaption><?=h($r['credit'])?><br><small>Fotografia tratada · clique para abrir em resolução integral.</small></figcaption></figure>
      <div class="csf-edit">
        <h3>Ficha editorial</h3><p class="muted">Complementos privados, separados da legenda, do crédito e das evidências históricas originais.</p>
        <a class="btn outline" href="<?=h(igua_csf_url('ficha-'.$photo.'.html'))?>">Consultar ficha original e fontes</a>
        <form method="post" action="<?=h(admin_link('csf_review'))?>" class="legal-form">
          <?=csrf_field()?><input type="hidden" name="photo" value="<?=h($photo)?>">
          <label>Complemento ou revisão da legenda<textarea name="caption" rows="3" maxlength="1000"><?=h($review['caption']??'')?></textarea></label>
          <label>Complemento ou revisão de crédito<input name="credit" maxlength="300" value="<?=h($review['credit']??'')?>"></label>
          <label>Situação da autorização<select name="rights"><?php foreach($labels as $key=>$label):?><option value="<?=h($key)?>" <?=($review['rights']??'pending')===$key?'selected':''?>><?=h($label)?></option><?php endforeach;?></select></label>
          <label>Observações e referência documental<textarea name="notes" rows="4" maxlength="2000"><?=h($review['notes']??'')?></textarea></label>
          <p class="muted">Registrar um documento não publica a imagem. O acesso continua restrito a administradores.</p><button type="submit" class="btn primary">Salvar revisão</button>
        </form>
      </div>
    </div>
  </section>
<?php else:
    $themes=[];foreach($records as $r)$themes[$r['theme']]=$r['theme_label'];asort($themes);
    $q=is_string($_GET['q']??null)?trim(substr($_GET['q'],0,300)):'';
    $theme=is_string($_GET['tema']??null)&&isset($themes[$_GET['tema']])?$_GET['tema']:'';
    $rights=is_string($_GET['rights']??null)&&isset($labels[$_GET['rights']])?$_GET['rights']:'';
    $filtered=igua_csf_filter($records,$reviews,$q,$theme,$rights);
    $size=12;$pages=max(1,(int)ceil(count($filtered)/$size));$page=min($pages,max(1,(int)(is_scalar($_GET['page']??null)?$_GET['page']:1)));
    $query=['q'=>$q,'tema'=>$theme,'rights'=>$rights];
?>
  <section class="panel">
    <div class="csf-head"><div><h2>Caminho do São Francisco</h2><p class="muted"><?=count($records)?> fotografias · Acervo histórico privado</p></div><a class="btn outline" href="<?=h(igua_csf_url('index.html'))?>">Abrir portal histórico</a></div>
    <form method="get" action="/admin.php" class="csf-filters">
      <input type="hidden" name="action" value="csf_gallery">
      <label>Pesquisar<input type="search" name="q" maxlength="150" value="<?=h($q)?>" placeholder="Legenda, crédito, local ou ID"></label>
      <label>Tema<select name="tema"><option value="">Todos os temas</option><?php foreach($themes as $key=>$label):?><option value="<?=h($key)?>" <?=$theme===$key?'selected':''?>><?=h($label)?></option><?php endforeach;?></select></label>
      <label>Autorização<select name="rights"><option value="">Todas</option><?php foreach($labels as $key=>$label):?><option value="<?=h($key)?>" <?=$rights===$key?'selected':''?>><?=h($label)?></option><?php endforeach;?></select></label>
      <button class="btn primary">Filtrar</button><a class="btn outline" href="<?=h(igua_csf_gallery_url())?>">Limpar</a>
    </form>
    <p class="csf-results" role="status"><?=count($filtered)?> de <?=count($records)?> fotografias</p>
    <?php if(!$filtered):?><p>Nenhuma fotografia encontrada.</p><?php endif;?>
    <div class="csf-grid">
    <?php foreach(array_slice($filtered,($page-1)*$size,$size,true) as $r): $rev=$reviews[$r['id']]??[];?>
      <article class="csf-tile">
        <a class="csf-thumb" href="<?=h(igua_csf_gallery_url(['photo'=>$r['id']]))?>"><img src="<?=h(igua_csf_url($r['file']))?>" alt="<?=h($r['title'])?>" loading="lazy" decoding="async"></a>
        <div class="csf-tile-info">
          <small class="muted"><?=h($r['id'])?> · <?=h($r['theme_label'])?></small>
          <h3><a href="<?=h(igua_csf_gallery_url(['photo'=>$r['id']]))?>"><?=h($r['title'])?></a></h3><p><?=h($r['credit'])?></p>
          <span class="legal-badge is-draft"><?=h($labels[$rev['rights']??'pending']??$labels['pending'])?></span>
          <a class="btn outline" href="<?=h(igua_csf_gallery_url(['photo'=>$r['id']]))?>">Ver e revisar</a>
        </div>
      </article>
    <?php endforeach;?>
    </div>
    <?php if($pages>1):?><nav class="csf-paging" aria-label="Páginas da galeria">
      <?php if($page>1):?><a class="btn outline" href="<?=h(igua_csf_gallery_url($query+['page'=>$page-1]))?>">Anterior</a><?php endif;?>
      <span>Página <?=$page?> de <?=$pages?></span>
      <?php if($page<$pages):?><a class="btn outline" href="<?=h(igua_csf_gallery_url($query+['page'=>$page+1]))?>">Próxima</a><?php endif;?>
    </nav><?php endif;?>
  </section>
<?php endif;?>
</div>
