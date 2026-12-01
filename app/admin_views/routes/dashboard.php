<?php require_once __DIR__.'/../partials/news_cards.php'; ?>
<?php 
    if($me['role']==='author'){
        $tot=$db->prepare("SELECT COUNT(*) AS n,COALESCE(SUM(status='published'),0) AS published,COALESCE(SUM(status='draft'),0) AS drafts,COALESCE(SUM(status='scheduled'),0) AS scheduled,COALESCE(SUM(views),0) AS views FROM articles WHERE author_id=?");$tot->execute([(int)$me['id']]);$stats=$tot->fetch();
        $count=(int)$stats['n'];$published=(int)$stats['published'];$views=(int)$stats['views'];$drafts=(int)$stats['drafts'];$scheduled=(int)$stats['scheduled'];
    }else{
        $stats=$db->query("SELECT COUNT(*) AS n,COALESCE(SUM(status='published'),0) AS published,COALESCE(SUM(status='draft'),0) AS drafts,COALESCE(SUM(status='scheduled'),0) AS scheduled,COALESCE(SUM(views),0) AS views FROM articles")->fetch();
        $count=(int)$stats['n'];$published=(int)$stats['published'];$views=(int)$stats['views'];$drafts=(int)$stats['drafts'];$scheduled=(int)$stats['scheduled'];
    }
    $catCount=(int)$db->query('SELECT COUNT(*) FROM categories')->fetchColumn(); ?>
  <div class="admin-dashboard-v178">
  <section class="panel dashboard-quick"><h2>Ações rápidas</h2><div class="dashboard-quick-grid">
    <a href="<?=h(admin_link('new'))?>">＋ Nova notícia</a><a href="<?=h(admin_link('media'))?>">Biblioteca de mídias</a>
    <?php if(role_allowed($me['role'],'manage_bus')): ?><a href="<?=h(admin_link('bus'))?>">Horários de ônibus</a><?php endif; ?>
    <?php if(role_allowed($me['role'],'manage_settings')): ?><a href="<?=h(admin_link('integrations'))?>">Integrações e APIs</a><?php endif; ?>
  </div></section>
  <section class="panel dashboard-pending"><h2>Pendências editoriais</h2><div class="dashboard-quick-grid">
    <a href="/admin.php?action=articles&amp;status=draft"><strong><?=$drafts?></strong><span>Rascunhos</span></a>
    <a href="/admin.php?action=articles&amp;status=scheduled"><strong><?=$scheduled?></strong><span>Agendadas</span></a>
  </div></section>
  <?php if(role_allowed($me['role'],'manage_bus')):
    require_once __DIR__.'/../../bus_home.php';
    $dashboardBus=bus_home_summary($db,setting('city','Iguatama - MG'),1);
    $dashboardTrip=$dashboardBus['trips'][0]??null;
    $dashboardNow=new DateTimeImmutable('now',new DateTimeZone('America/Sao_Paulo'));
  ?>
  <section class="panel dashboard-next-bus"><h2>Próximo ônibus</h2>
    <a class="dashboard-bus-link" href="<?=h(admin_link('bus'))?>">
    <?php if($dashboardTrip): ?>
      <span><strong><?=h($dashboardTrip['departs_at']->format('H:i'))?> → <?=h($dashboardTrip['destination_city'])?></strong><small><?=h(bus_calendar_label($dashboardTrip['departs_at'],$dashboardNow))?> · <?=h($dashboardBus['origin'])?></small></span>
      <span class="dashboard-bus-countdown" data-bus-time="<?=h($dashboardTrip['departs_at']->format('c'))?>"><?=h(bus_relative_departure($dashboardTrip['departs_at'],$dashboardNow))?></span>
    <?php else: ?><span><?= $dashboardBus['status']==='unavailable'?'Horários indisponíveis no momento.':'Sem próximas partidas programadas.' ?></span><?php endif; ?>
    </a>
  </section><?php endif; ?>
  <div class="stats-grid"><div class="stat"><small>Total de notícias</small><strong><?= $count ?></strong><span>Publicadas e rascunhos</span></div><div class="stat"><small>Publicadas</small><strong><?= $published ?></strong><span>Disponíveis no portal</span></div><div class="stat"><small>Visualizações</small><strong><?= $views ?></strong><span>Contador interno</span></div><div class="stat"><small>Editorias</small><strong><?= $catCount ?></strong><span>Categorias cadastradas</span></div></div>
  <?php if(role_allowed($me['role'],'manage_settings')): ?><div class="panel admin-dashboard-health"><div class="compact-heading"><strong>Saúde do sistema</strong><details class="compact-help"><summary aria-label="Ajuda sobre o diagnóstico de saúde">?</summary><div class="compact-help-content">Confira banco, espaço, backups, SMTP e erros. A verificação é feita sob demanda.</div></details></div><a class="btn outline small" href="/admin.php?action=health">Verificar →</a></div><?php endif; ?>
  <?php if(role_allowed($me['role'],'edit_all')): $newStories=(int)$db->query("SELECT COUNT(*) FROM story_submissions WHERE status='new'")->fetchColumn();?><section class="panel admin-dashboard-health"><strong>Notícias recebidas: <?=$newStories?> novas</strong><a class="btn outline small" href="/admin.php?action=story_submissions">Abrir caixa de entrada →</a></section><?php endif;?>
  <div class="panel dashboard-news-panel">
    <div class="panel-heading"><h2>Publicações recentes</h2><a class="btn primary small" href="<?= h(admin_link('new')) ?>">+ Criar notícia</a></div>
    <?php
    $sql='SELECT a.id,a.author_id,a.title,a.status,a.is_demo,a.views,a.published_at,a.created_at,c.name AS category FROM articles a LEFT JOIN categories c ON c.id=a.category_id';
    if($me['role']==='author'){$stmt=$db->prepare($sql.' WHERE a.author_id=? ORDER BY a.created_at DESC,a.id DESC LIMIT 7');$stmt->execute([(int)$me['id']]);}
    else{$stmt=$db->query($sql.' ORDER BY a.created_at DESC,a.id DESC LIMIT 7');}
    $recent=$stmt->fetchAll(); ?>
    <div class="news-card-list dashboard-news-list" aria-label="Últimas notícias cadastradas">
      <?php foreach($recent as $a): igua_news_admin_card($a,$me); endforeach; ?>
    </div>
    <?php if(!$recent): ?><p class="empty-text">Nenhuma notícia cadastrada.</p><?php endif; ?>
    <a class="dashboard-news-more" href="<?= h(admin_link('articles')) ?>">Ver todas as notícias →</a>
  </div>

</div>
