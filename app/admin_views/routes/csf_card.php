<?php
require_once __DIR__.'/../../csf.php';
$csfPath=igua_csf_archive();$csfPresent=igua_csf_present();
$csfExists=is_file($csfPath)||is_link($csfPath);
$csfEnabled=igua_csf_state($db)==='private';
$csfWebroot=igua_webroot_diagnosis()['ok'];
$csfZip=class_exists('ZipArchive');
$csfUpload=igua_ini_bytes((string)ini_get('upload_max_filesize'));
$csfPost=igua_ini_bytes((string)ini_get('post_max_size'));
$csfSize=igua_csf_manifest()['size'];
?>
<section class="panel legal-admin">
  <div class="legal-admin-head"><div><h2>Projetos e páginas especiais</h2><p class="muted">Módulos independentes das notícias e aplicativos.</p></div></div>
  <article class="legal-app-card">
    <div class="legal-app-card-top"><div class="legal-app-card-title"><strong>Caminho do São Francisco</strong><small>Memória, nascentes e preservação · v1.0.0</small></div><span class="legal-badge is-draft"><?=!$csfPresent?'Não instalado':($csfEnabled?'Privado':'Desativado')?></span></div>
    <p>116 fotografias tratadas, 125 páginas HTML, galerias, fichas, percurso, cronologia, Iguatama e fontes do acervo histórico de Geraldo Gentil Vieira e colaboradores.</p>
    <p class="muted">A autorização de publicação permanece pendente. O acervo e as imagens somente podem ser acessados por administradores autenticados.</p>
    <?php if(!$csfWebroot||!$csfZip):?><p class="alert warning">Verifique a raiz pública e a extensão ZipArchive antes de usar o acervo.</p><?php endif;?>
    <?php if($csfPresent&&$csfWebroot&&$csfZip):?>
      <div class="legal-card-actions legal-compact-actions">
        <?php if($csfEnabled):?><a class="btn primary" href="<?=h(admin_link('csf_gallery'))?>">Gerenciar galeria (116 fotos)</a>
        <a class="btn outline" href="<?=h(igua_csf_url('index.html'))?>">Abrir acervo privado</a>
        <a class="btn outline" href="<?=h(admin_link('csf_gallery'))?>&amp;tema=paisagens_e_hidrografia">Nascentes e hidrografia</a><?php endif;?>
        <form method="post" action="<?=h(admin_link('csf_toggle'))?>"><?=csrf_field()?><input type="hidden" name="state" value="<?=$csfEnabled?'disabled':'private'?>"><button class="btn outline" type="submit"><?=$csfEnabled?'Desativar':'Reativar acervo privado'?></button></form>
      </div>
    <?php endif;?>
    <?php if($csfWebroot):?>
      <details class="news-optional" <?= $csfPresent?'':'open' ?>>
        <summary>Backup e recuperação do projeto</summary>
        <p class="muted">Guarde os dois arquivos separadamente. O ZIP conserva as 116 fotos e páginas originais; o JSON guarda suas revisões e observações privadas.</p>
        <div class="legal-card-actions legal-compact-actions">
          <?php if($csfPresent):?><a class="btn outline" href="/csf.php?export=archive">Baixar ZIP do acervo</a><?php endif;?>
          <a class="btn outline" href="/csf.php?export=reviews">Baixar revisões (JSON)</a>
        </div>
        <?php if($csfPresent):?>
          <form method="post" enctype="multipart/form-data" action="<?=h(admin_link('csf_restore'))?>" class="legal-form">
            <?=csrf_field()?><label>Restaurar revisões<input type="file" name="review_backup" accept=".json,application/json" required></label>
            <p class="muted">Até 2 MiB. A importação adiciona apenas registros ausentes; nenhuma revisão existente é substituída. O estado de privacidade não muda.</p>
            <button class="btn outline" type="submit">Recuperar revisões</button>
          </form>
        <?php else:?><p class="muted">Reinstale primeiro o ZIP original para restaurar o JSON de revisões.</p><?php endif;?>
      </details>
    <?php endif;?>
    <?php if($csfExists):?>
      <details class="news-optional"><summary>Excluir projeto deste servidor</summary><p class="muted">Remove o ZIP privado do acervo (aprox. 60 MB) e suas revisões editoriais. Antes de excluir, baixe o ZIP e o JSON em Backup e recuperação. O backup normal do portal não contém o ZIP histórico.</p>
      <form method="post" action="<?=h(admin_link('csf_delete'))?>"><?=csrf_field()?><label>Digite EXCLUIR<input name="confirmation" required autocomplete="off" placeholder="EXCLUIR"></label><button class="btn danger" type="submit" data-confirm="Excluir somente o acervo histórico deste servidor?">Excluir acervo</button></form></details>
    <?php elseif($csfWebroot&&$csfZip):?>
      <?php if(($csfUpload<=0||$csfUpload>=$csfSize)&&($csfPost<=0||$csfPost>$csfSize+1048576)):?>
        <form method="post" enctype="multipart/form-data" action="<?=h(admin_link('csf_install'))?>"><?=csrf_field()?><label>Instalar ZIP original (separado do código)<input type="file" name="archive" accept=".zip,application/zip" required></label><button class="btn primary" type="submit">Instalar acervo privado</button></form>
      <?php else:?><p class="muted">O acervo é instalado separadamente do código enviado ao GitHub. O limite de upload do PHP é menor que este acervo. Copie o ZIP original para <code>storage/caminho-do-sao-francisco.zip</code> via acesso privado ao servidor. Depois recarregue esta seção e reative o acervo, se necessário.</p><?php endif;?>
    <?php endif;?>
  </article>
</section>
