## 1.0.195 — Correção do teste de composição das rotas

- Corrige a falha do CI em tests/refactor_144.php (contagem rígida de 21 componentes administrativos versus 23 após integração do acervo). Valida nominalmente cada componente privado obrigatório e as entradas da galeria. A expansão futura não falhará apenas por adicionar rotas. O pipeline identifica cada teste PHP no log e passa a executar as verificações Python da integração e do pacote fonte sem acervo. Sem mudança do schema ou do conteúdo histórico.

## 1.0.194 — Pacote de código compatível com GitHub Manager

- Corrige a rejeição HTTP 422 no envio de blob do ZIP histórico de 60 MB. O gerador de fonte exclui obrigatoriamente o acervo privado e todos os dados de runtime de storage, exceto marcadores .gitkeep. Impõe limite conservador de 10 MiB por entrada de código para evitar novos pacotes enormes. O acervo original continua instalável em Páginas, separado do fonte, com verificação SHA-256. Nenhuma alteração de schema.

## 1.0.193 — Backup independente do acervo histórico

- Em Páginas, exportação privada do ZIP original verificado e do JSON de revisões (até 2 MiB), inclusive com acervo desativado. Reinstalação do ZIP pelo mecanismo existente e recuperação transacional das revisões ausentes, sem substituir registros existentes nem publicar conteúdo. Vinculação à edição exata por SHA-256; nenhum dado de notícias, usuários ou configurações gerais incluído. Schema 39 preservado.

## 1.0.192 — Galeria histórica integrada

- Galeria privada no painel Páginas: 116 fotografias, pesquisa, filtro por tema e autorização, paginação de 12 registros e layout responsivo com identidade administrativa do portal. Ficha de cada fotografia com consulta ao original, complementos editoriais e registro documental de direitos; os dados originais permanecem imutáveis. Desativar preserva as revisões; excluir remove o ZIP local e suas revisões. Não publica conteúdo. Schema 39 preservado.

## 1.0.191 — Caminho do São Francisco em Páginas

- Acervo opcional, privado e independente: 125 páginas HTML e 116 fotos tratadas. Visualização autenticada por arquivo, desativação, exclusão e reinstalação do ZIP original verificado. Sem publicação automática, sem alteração de schema. Consulte docs/CAMINHO_SAO_FRANCISCO.md.

## 1.0.190 — Editor de notícias compacto

- Navegação superior fixa com progresso e autosave, checklist de revisão compacto, fonte livre por nome ou URL HTTPS com padrão editorial automático, preservação de fontes antigas e rascunhos, prévia SEO automática e remoção da capa somente quando selecionada. Schema 39 preservado.

## 1.0.189 — Seletor público de cidades

- Lista própria de origem e destino, rolável e acessível por teclado, com cidades cadastradas preservadas durante consultas ao catálogo IBGE. Destino opcional, proteção contra respostas atrasadas, funcionamento local se a API falhar e datalist de contingência sem JavaScript. Ajustes de foco e temas. Schema 39 preservado.

## 1.0.188 — Migração definitiva do acervo

- Consolida as etapas 1.0.186–1.0.188: diagnóstico, revisão por matéria, sugestões locais e Gemini opcional, backup protegido, transação, correção de rascunhos e revisões, seis categorias fixas e histórico. URLs individuais preservadas; aliases antigos homogêneos redirecionam para a nova categoria e mistos para a busca geral. Schema 39 e backup v13 preservados. Consulte docs/MIGRACAO_CATEGORIAS_188.md.

## 1.0.185 — Correção da regressão de identidade

- Atualiza o teste Sitemap 208 para o endereço institucional da AL Sistemas e reforça a regressão do rodapé sem contatos pessoais. Schema preservado.

## 1.0.184 — Identidade institucional

- Rodapé, login e instalador passam a exibir AL Sistemas e o site institucional, sem assinatura ou contatos pessoais. Schema preservado.

## 1.0.183 — Audiência e correção do workflow

- Total de visualizações, participação das páginas mais acessadas no grupo selecionado e estado da configuração GA4. Documentação sincronizada; schema 39 preservado.

## 1.0.182 — Dashboard e integrações

- Pendências separadas, próximo ônibus e resumo das integrações.

## 1.0.181 — Assistente administrativo Gemini

- Consultas manuais de pautas, diagnóstico e planejamento; limite por sessão e contador de sucessos. Sem alteração de schema.

## 1.0.180 — Biblioteca de mídia

- Filtros de duplicatas exatas por hash armazenado e metadados pendentes, total de bytes catalogados e paginação ajustada. Sem exclusão automática ou alteração de schema.

## 1.0.179 — Central editorial

- Checklist consultivo com atalhos para etapas e horário do último autosave. Schema 39 preservado.

## 1.0.178 — Dashboard administrativo

- Atalhos por permissão, pendências de rascunhos e agendamentos com filtros, indicadores consolidados e layout responsivo. Schema 39 preservado.

## 1.0.176 — Segurança administrativa (primeira etapa)

- Sessões em modo estrito, somente cookies; renovação obrigatória e rotação CSRF no login normal e persistente. Validação CSRF rejeita entradas não textuais. Cabeçalhos administrativos de privacidade, anti-cache e proteção contra enquadramento externo. Schema 39 preservado.
- Auditoria parcial: testes reais de sessão HTTP, MariaDB e revisão integral de permissões ainda pendentes.

## 1.0.175 — Auditoria e acabamento

- Contratos de regressão editorial alinhados à assistência Gemini e à ordem de leitura solicitada; contraste do transporte e ações da reportagem no tema escuro, foco visível e preferência de movimento reduzido. Schema 39 preservado.

## 1.0.174 — Estimativas de viagens

Estimativas públicas baseadas em horários cadastrados de trajetos equivalentes da mesma empresa. Sem dados comparáveis, mantém a chegada a confirmar. Sem alteração de schema.

## 1.0.173 — Assistência editorial Gemini

- Análise consultiva de consistência, fontes, categoria e SEO; sugestões de descrição limitadas a 150 caracteres. Sem publicação automática ou migração.

## 1.0.172 — Correções de regressão CI

- Contrato CSS de 21 módulos, inicialização defensiva da view Gemini, testes de diagnóstico e integrações atualizados e metadados sincronizados. Schema 39 preservado.
- Integração MariaDB real pendente.

## 1.0.169 — Transporte compacto

- Partidas clicáveis com detalhes, contagem alinhada, destaque sem link redundante. Schema inalterado.

## 1.0.168 — Aparência pública (2026-11-30)

- Temas claro, escuro e automático, preferência local do visitante e rodapé compacto. Administração e schema 39 preservados.
- Homologação visual e MariaDB pendentes.

## 1.0.167 — Páginas internas (2026-11-30)

- Editorias e pesquisa com filtros responsivos, cartões compactos, paginação acessível e estados vazios; transporte com horários legíveis e cartões compactos. Schema 39 preservado.
- Validação visual no navegador e em produção pendente.

## 1.0.165 — Redesign da página inicial (2026-11-30)

- Destaque com imagem e texto separados, data e link editorial; cartões recentes e seções com proporções consistentes; ônibus com SVG e contagem preservada. Estilos restritos à home. Configurações, schema 39 e backup v13 mantidos.
- Validação visual em produção pendente.

## 1.0.164 — Navegação pública compacta (2026-11-30)

- Cabeçalho móvel compacto, busca expansível com sugestões existentes, menu lateral sobreposto e ícones SVG locais. Barra inferior com seleção destacada. Configurações editoriais, schema 39 e backup v13 preservados.
- Validação em produção pendente.

## 1.0.163 — Relatório de atualização (2026-11-26)

- Exportação TXT administrativa na tela de atualizações, vistoria, diagnóstico ZIP e resultado GitHub; reúne versão, schema real/esperado, permissões, extensões, limites PHP, saúde da fila, histórico e tentativas da sessão. O navegador acrescenta o erro visível e oferece relatório parcial se o servidor não responder.
- Corrige sobrescrita da lista de verificações pela saúde do worker VPS; falhas específicas aparecem no diagnóstico do pacote. Não exporta credenciais, tokens, dumps, respostas HTTP brutas nem journal do sistema.
- Schema 39 e permissões existentes preservados. Instalação em produção ainda precisa de validação.

## 1.0.162 — Atualização simplificada (2026-11-26)

- Instalação por sessão administrativa e confirmação explícita, sem repetir senha. Restauração mantém senha.
- Reconhecimento da estrutura VPS existente quando a variável do PHP-FPM não está disponível; uso do serviço dedicado preservado.
- Diagnósticos de upload, sessão e implantação em linguagem simples. Mudança de schema continua pelo TermuxManager 1.0.142+. Schema 39 mantido.

## 1.0.161 — Portal configurável (2026-11-26)

- Home compacta por padrão: destaque manual, ônibus, três últimas notícias, uma manchete por categoria local/regional, sem ranking ou etiquetas nos cartões. Limite de 14 dias para listas e seções; destaque manual permanece. Sem duplicatas.
- Configurações → Organização do portal: ativar, ordenar e ajustar quantidades, prazo, categorias, atalhos, cor, logotipo e texto do cabeçalho. Ônibus pode sair dos menus sem apagar seus dados.
- Categorias → Aplicar modelo Iguatama Online: Iguatama, Região, Minas Gerais, Brasil e Mundo. Preserva IDs/slugs existentes e arquiva as temáticas apenas na seleção. Reclassificação individual ou em lote explícita mantém URLs históricas; não presume abrangência de matérias antigas.
- Schema 39 e backup v13 mantidos. Não altera serviço ou permissões da VPS. Consulte docs/PORTAL_CONFIGURAVEL_161.md.

## 1.0.160 — Atualização de repositório privado (2026-11-26)

- Atualizações > GitHub > Configurar origem: administrador pode salvar/testar/remover token de leitura, sem expô-lo em HTML ou pacote. Token restrito à origem configurada, fora de public/; no modo VPS, leitura compartilhada apenas com grupo do serviço dedicado.
- API autenticada consulta releases e baixa o asset binário por ID; redirecionamento à CDN não recebe Authorization. Repositórios públicos continuam sem token. Diferencia ausência de release de repositório inacessível e token expirado.
- Cache de 60 segundos na abertura da janela; consulta manual e instalação ignoram o cache. Worker VPS não disputa o cache do PHP-FPM; origem fixa e senha de instalação preservadas. Schema 39 permanece.
- Primeira instalação em servidor com schema 38 exige migração assistida. O token não acompanha o ZIP portátil ou backup lógico; recadastre na VPS nova ou transfira o arquivo privado por SSH com permissões adequadas.

## 1.0.159 — Prioridade editorial e links por matéria (2026-11-26)

- Home: destaque marcado permanece primeiro; reserva uma manchete por editoria antes das últimas notícias. Apenas as três mais recentes de cada categoria concorrem; alternativas e complementos com mais de 30 dias não são usados para preencher espaços. Categorias secundárias consideradas, sem repetir IDs; ordem visual preservada e data da manchete exibida.
- Cadastro: links opcionais independentes da fonte, um por linha (até 10), salvos também pelo rascunho automático. Exibição ao final da matéria em nova aba, sem repetir o endereço da fonte. Revisões de texto preservam os links atuais.
- Schema 39 adiciona `articles.reference_links` (TEXT NULL), sem alterar dados anteriores. Backup lógico v13 continua compatível (colunas dinâmicas); restaurar backups antigos deixa o novo campo vazio.

## 1.0.158 — Consulta de atualizações (2026-11-25)

- Diferencia release anterior, igual e nova sem ZIP; botão de consulta explícita, data do cache e distinção entre fonte e release. Cache vinculado ao repositório. Schema 38 e backup v13 preservados.

## 1.0.157 — Classificação compacta e fonte editorial (2026-11-25)

- Fonte no cabeçalho público em vez da conta de cadastro; sem fonte, Redação. SEO separa autoria editorial de referência.
- Classificação com categoria, fonte e categorias adicionais recolhidas; cadastro por modal. Fontes manuais anteriores são preservadas.
- Intertítulos isolados reconhecidos na leitura e prévia, sem reescrever o texto salvo; Markdown explícito continua disponível. Schema 38 e backup v13 mantidos.

## 1.0.156 — Página inicial sem notícias repetidas (2026-11-25)

- Distribuição central por ID: destaque marcado mais recente, últimas (4), Cidade, região e editorias selecionadas (3 por seção), mais lidas restantes (5).
- ADM → Configurações → Seções da página inicial: seleção das categorias e escolha explícita da categoria regional; seções vazias ficam ocultas. Padrão Cidade, Política e Eventos; região somente se identificada ou configurada.
- Mais lidas passa para o final e fica visível em telas móveis. Categorias, buscas, matérias e horários continuam independentes. Sem alteração do schema 38 ou backup v13; preferências na tabela settings.
- Consulte `docs/HOME_EDITORIAL_156.md`.

## 1.0.155 — Notícias recebidas (2026-11-25)

Formulário público sem SMTP, caixa de entrada privada, fotos e moderação com criação de rascunho. Schema 38, backup lógico v13 (leitura v1–v12 preservada). Consulte `docs/NOTICIAS_RECEBIDAS_155.md`.

# Diretrizes de manutenção — Meu Site (v1.0.158)

Este repositório contém **somente o portal PHP/MySQL Meu Site**. Antes de editar código, ler `README.md`, `docs/INDICE.md`, o módulo afetado e os testes.

## Ações das matérias e navegação pública (1.0.154)

- Manter o grupo Compartilhar / Copiar / tempo de leitura, nesta ordem, com ícones acessíveis e área de toque de 44 px. Preservar a cópia manual quando a área de transferência não estiver disponível.
- O cadastro direto de autor no editor usa o catálogo existente, POST, CSRF e `manage_taxonomy`, sem criar conta ou publicar. A assinatura tem prioridade sobre a conta na página pública e nos dados estruturados.
- Economia integra as categorias iniciais sem sobrescrever as existentes. O atalho fixo para o topo usa o layout público, âncora nativa e espaço acima da barra móvel. Sem mudança no schema 37 ou no backup v12.
- Verificar `tests/public_article_ui_250.py`, `tests/public_ux_248.py`, `tests/editorial_navigation_254.php` e `tests/author_taxonomy_254.py`, rebuild de CSS, JavaScript e fingerprint do editor.

## Uploads do editor de notícias (1.0.153)

- `public/assets/js/news-upload.js` copia para a memória (`File` a partir de `arrayBuffer()`) toda foto, galeria, ZIP e anexo escolhido, até 40 MB por arquivo, logo na seleção. Evita `ERR_UPLOAD_FILE_CHANGED` quando o arquivo original muda ou some durante o preenchimento do editor. Arquivo ilegível é removido do campo com aviso, sem bloquear o restante. Não reintroduzir envio direto do arquivo do disco; manter `tests/editor_media_122.js` verde.

## Rotas amigáveis sem reescrita (1.0.152)

- `public/index.php` resolve `/noticia/slug`, `/categoria/slug` e rotas de aplicativos pelo `REQUEST_URI` quando `?p=` não existe. Isso cobre `php -S -t public` sem `router.php` (Termux) e Nginx com `try_files ... /index.php`. Não remover; manter as regras de `router.php`, `.htaccess` e `nginx-friendly-urls.conf` consistentes com ela.

## URLs amigáveis no Nginx (1.0.151)

- O `public/.htaccess` só vale para Apache. Em Nginx (EC2), `/noticia/slug`, `/categoria/slug` e rotas de aplicativos exigem as regras de `deploy/aws/nginx-friendly-urls.conf`; sem elas as notícias retornam 404 quando `seo_pretty_urls=1`. Documentado em `docs/SEO_URLS.md`.
- Não alterar schema 37, backup v12, `url()` nem o roteamento PHP. Validar com `curl -I` no domínio real após `nginx -t` e reload.

## Experiência de leitura das matérias (1.0.150)

- Somente tela pública `app/public_views/routes/article.php` e estilos do módulo `03-editorial-articles.css` foram alterados no código. Não modificar telas do ADM, dados, esquema 37, backup v12 ou EC2.
- Tempo de leitura é estimativa do texto em blocos (ou corpo legado) a 200 palavras/minuto, no mínimo 1 minuto. Não confundir com métrica real.
- Sugestões usam `fetch_news()` (filtro de publicadas e data já liberada), `category_id` e `exclude` para não repetir a matéria. Ocultar seção se vazia, não transformar falha na consulta em falha de exibição; escapar links/títulos.
- Estilos restringidos às páginas de matéria; validar `tools/build_css.py --check`, `tests/public_article_250.php` e `tests/public_article_ui_250.py`, além das regressões anteriores.
- Documentação: `docs/LEITURA_NOTICIAS_150.md`.

## Correção de URLs da busca (1.0.149)

- O endpoint `app/public_search.php` pode gerar links de artigos/editorias tanto por `/noticia/slug` e `/categoria/slug` com `seo_pretty_urls=1` quanto `/index.php?p=...` com SEO desligado; o JS deve aceitar ambos e continuar bloqueando URLs externas, `javascript:`, rotas arbitrárias e caminhos inválidos.
- Não modificar ADM, lógica SQL, ordem das sugestões, dados, esquema 37/backup v12, ônibus ou configuração de deploy. Testar `tests/search_suggestions_ui_247.py` com URLs amigáveis e legadas.
- Documentar em `docs/CORRECAO_BUSCA_149.md` e manter os arquivos de versão sincronizados.

## Experiência pública (1.0.148)

- Preservar o ADM integralmente. Compartilhamento ocorre somente após ação do visitante, com Web Share ou cópia manual no mesmo domínio; não introduzir rastreamento nem dados privados.
- Adicionar link acessível para pular ao conteúdo, foco visível e fechamento do menu móvel por Escape/toque externo. Imagens principais têm prioridade e miniaturas mantêm lazy loading.
- Testar `tests/public_ux_248.py` e manter `docs/EXPERIENCIA_PUBLICA_148.md` sincronizado. Schema 37 e backup v12 inalterados.

## Sugestões compactas de busca (1.0.147)

- Manter endpoint `api_search.php` e a busca sem JavaScript; renderizar notícias, editorias e trajetos em linhas curtas com ícone, duas linhas de título e tipo discreto.
- Não usar `innerHTML` com resultados da API: construir ícones e destaques com elementos e `textContent`; manter limites, debounce, cancelamento, teclado e escaping.
- No Android, limitar altura pelo espaço do `visualViewport`, rolagem apenas dentro da lista, e manter o link para o acervo de **notícias** (a página de busca não pesquisa ônibus).
- Não alterar schema 37, backup v12, home de ônibus, serviços EC2 ou páginas de editorias. Validar CSS compilado e `tests/search_suggestions_ui_247.py`.

## Home e busca (1.0.146)

- Na home, manter **uma única** próxima partida programada dentro de um card curto: hora, dia, destino e contagem; sem cabeçalhos auxiliares, empresa/ponto ou aviso de rodapé no resumo. Preservar link para o módulo de ônibus e estados de ausência/erro. `docs/HOME_ONIBUS_COMPACTO_146.md`.

## Home e busca (1.0.145)

- Remover somente a faixa `categories-strip` da home; categorias continuam nas demais navegações. O resumo `home-bus` deve consultar as linhas existentes com `America/Sao_Paulo` e jamais criar horários/chegadas não cadastrados.
- Sugestões do topo: somente notícias publicadas, editorias e trechos ativos, endpoint GET público com parâmetros limitados, escaping e JSON, sem duplicar a busca do acervo e com fallback sem JavaScript.
- CSS compilado via `tools/build_css.py`, scripts com versão para cache, testes de funcionalidade e schema 37 inalterado. Documentação `docs/HOME_BUSCA_ONIBUS_145.md`.

## Correção da vistoria de atualização (1.0.144)

- Para atualização direta em hospedagem compartilhada, `igua_updater_code_target_issue()` precisa verificar capacidade de renomeação no **diretório pai existente mais profundo**, não escrita no arquivo que será substituído. Arquivos somente leitura podem ser substituídos atomicamente por `rename()` quando o diretório é gravável. O arquivo antigo precisa permanecer legível para backup e links simbólicos continuam recusados.
- A vistoria é somente leitura, deve relatar razões por caminho e nunca executar `chmod`, `chown` ou ignorar falha de permissões do diretório. Em VPS manter `IGUA_DEPLOY_VPS=1`, worker dedicado e diretórios de código inacessíveis para escrita pelo PHP-FPM.
- Testar `tests/updater_code_permissions_244.php` e manter o ZIP de atualização sem `storage/`, credenciais ou arquivos privados. Nenhuma alteração de schema 37 ou backup v12.

## Editor mobile e publicação (1.0.143)

- Aplicar `igua-gemini-mark` somente ao `span` com o glifo ✦, não ao `<button>`: `-webkit-text-fill-color: transparent` oculta botões/rótulos no Chrome. Título/resumo exibem "Gemini IA" e a barra SEO não pode comprimir cinco rótulos em cinco colunas mobile.
- Manter o seletor `#news-publication-choice` com valores POST `draft`, `now`, `scheduled`, ao lado do `#news-submit`. Com permissão `publish`, novas notícias/rascunhos iniciam em `now`; agendadas existentes permanecem `scheduled`; contas sem `publish` só veem `draft`.
- Escolher a opção, mudar etapas e autosalvar jamais publicam: envio explícito do formulário continua necessário; backend preserva CSRF, ACL, data futura e validações.
- Biblioteca de mídias não pode cortar "Escolher da biblioteca" em telas estreitas. Alterações CSS devem passar por `tools/build_css.py`, JS por `tools/build_news_editor.py`, fingerprint por concatenação dos templates e testes PHP/JS `editor_ui_243` + regressão.
- Detalhes em `docs/EDITOR_UI_143.md`. Preservar schema 37, backup v12, integrações e deploy VPS.

## Preparação automática de VPS (1.0.142)

- `deploy/aws/install.sh` deve fazer preflight sem mutação (`--check`), pedir confirmação de backup e abortar se existe atualização em andamento ou configuração ambígua. Usa conta dedicada, pool exclusivo PHP-FPM 8.3, vhost próprio, `systemd` e vistoria antes do timer.
- Preserve integralmente `storage/`, `public/uploads/`, o site de teste e SQL de produção. Não usar root/www-data para atualizar código, `chmod 777`, remoção de marcadores ou migração implícita de banco.
- `deploy/aws/nginx_upstream.py` valida **todos** os roots/upstreams não comentados e só troca o único socket autorizado. Vhost compartilhado ou inclusão complexa deve falhar fechado; não configurar `IGUA_INDEXNOW_VIRTUAL=1` sem rota verificada.
- O instalador pertence exclusivamente ao ZIP de fonte completo; o ZIP de atualização continua só com app/public/VERSION/manifesto. `tests/vps_installer_242.py` cobre validação isolada do Nginx, idempotência e sintaxe Bash.
- Procedimento e limites em `docs/INSTALADOR_VPS_142.md`. Integração real em Ubuntu/Nginx/PHP-FPM/systemd permanece pendente; nunca declarar VPS configurada apenas por teste local.

## Editor, mídias e diagnóstico de erros (1.0.141)

- `Ferramentas → Diagnóstico de erros` mostra somente verificações/ocorrências privadas e sanitizadas. Falhas JS reportadas ao servidor usam códigos fixos, sem IP, URL, conteúdo de notícia, chaves, cookies ou stack; limite por sessão e CSRF são obrigatórios. Nginx/PHP-FPM/MariaDB fora do PHP permanecem sob SSH.
- A etapa de fotos tem um seletor de biblioteca, com capa e galeria no mesmo modal, preservando os campos `library_cover`, `library_gallery[]`, `image`, `gallery_files[]`, `photo_zip` e a seleção por celular.
- Listagem da biblioteca não pode carregar infinitamente: deadline, erros visíveis e botão para tentar novamente. Não reenviar uploads automaticamente após timeout, pois podem ter sido recebidos.
- SEO possui um único ID para o botão do diagnóstico. Diferenciar geração **local** de descrição de sugestão por **Gemini IA**. Gemini nunca publica nem aplica sem consentimento e deve ter deadline e cancelamento.
- A escolha de publicação fica antes da revisão e os valores `draft`, `now`, `scheduled` são preservados. JS editoriais devem usar `?v=` para invalidar cache após a atualização.
- Regressão obrigatória: `tests/editor_diagnostics_241.php` e `.js`, além das demais suítes e `docs/DIAGNOSTICO_ERROS_141.md`. Schema 37/backup v12 imutáveis.

## Métricas do portal (1.0.140)

- Sem nova tabela nem DDL no atualizador: preservar schema 37/backup v12. A segmentação é derivada de `analytics_events.is_bot` e `bot_name` histórico, não reclassifica registros permanentemente.
- Nunca chamar evento de "humano comprovado": a categoria é apenas "público provável". Bots são declarados pelo User-Agent (não validados por DNS/IP); suspeitos incluem automação genérica e rajadas; falsos positivos/negativos são possíveis.
- Manter GPC, DNT, opt-out, HMAC diário, IP bruto fora do banco, retenção de 90 dias e inclusão de métricas somente das rotas públicas existentes.
- `app/analytics_helpers.php` e `app/analytics.php` precisam classificar de forma consistente. As consultas de relatórios devem usar filtros fixos, parâmetros SQL para o período e dimensões em allowlist. A data/hora do registro e do limite por minuto dependem de PHP em America/Sao_Paulo, não de `NOW()` do banco.
- Atualizar `tests/analytics_audience_240.php` e a suíte de regressão. Não inserir eventos artificiais no banco de produção, não confundir métricas locais com GA4.

## Segurança de implantação VPS (1.0.139)

- A conta não-root `iguanews-deploy` deve ser dona do diretório raiz do projeto (0755), app e public (0755), incluindo VERSION, para permitir `rename()` atômico. `www-data` não deve escrever em código nem raiz. `storage/` continua www-data 0750, com grupo de leitura para worker.
- Controles `storage/updater/vps/private/maintenance` e `.code.lock`: owner deploy, diretório 2750, web só leitura/travessia; marcador legado `storage/.update-maintenance` ainda bloqueia novas instalações. Atualizações não devem ignorar manutenção no bootstrap.
- Fila `vps/` sticky 3770, jobs de worker 2750, backups compartilhados em 2770. Heartbeat `worker.json` só informa ready=true após testes reais de escrita/rename no contexto do worker. Não confiar apenas na existência de heartbeat.
- `bin/aws-deploy-check.php` e `docs/AWS_EC2_DEPLOY.md` são obrigatórios; revisão de permissões e rollback na EC2 antes de habilitar timer. Testes `vps_deploy_238.php`, `vps_deploy_239.php` obrigatórios. Não usar chmod 777, nem root web, nem transformar SHA-256 em prova de autoria.

## Deploy VPS EC2 (1.0.138)

- `IGUA_DEPLOY_VPS=1` no PHP-FPM e systemd ativa fila isolada. Nunca dar escrita em app/public/VERSION ao `www-data` nem executar o processo web como root.
- Worker de deploy `app/vps_deploy_worker.php` (entrypoint atualizado pelo ZIP) usa conta dedicada `iguanews-deploy`, fila setgid+sticky, origem fixa `drilemoz/Meu-Site`, backup do MySQL e do código antes da aplicação. Sem shell/URL arbitrária na fila; restauração manual apenas via CLI/SSH.
- A vistoria distingue escrita pelo serviço externo e pelo PHP-FPM. Serviço indisponível deve bloquear a solicitação; status é leitura privada por admin/token. No host compartilhado, caminho direto anterior permanece.
- `IGUA_INDEXNOW_VIRTUAL=1` atende chave pública por rota Nginx e `public/indexnow-key.php`; sem escrita em `public/`. Verificar a URL HTTPS de verdade; configuração virtual não comprova rota Nginx.
- Documentação detalhada em `docs/AWS_EC2_DEPLOY.md`. Manter testes `tests/vps_deploy_238.php`, sem schema, dados reais ou portas expostas.

## Resiliência do painel (1.0.137)

- `public/admin.php` precisa carregar `app/server_info.php` **antes** de renderizar Informações do Servidor; novos módulos de rota devem ter dependências importadas no controlador e cobertas por testes de inicialização, não apenas testes isolados de funções.
- `admin-ui.js` deve permanecer com `defer` no `<head>` do layout para o menu continuar funcionando se uma rota abortar parcialmente a resposta. Nunca incluir o script duas vezes.
- Diagnósticos opcionais (`server_info` e `dns_diagnostic`) devem falhar com mensagem genérica, status HTTP adequado e log privado, sem travar o restante do painel nem expor paths/credenciais; testar o fallback com `tests/admin_diagnostic_render_237.php`.
- Manter schema 37, backup v12, autorização, DNS read-only e funcionamento sem extensões opcionais.

## Diagnóstico DNS automático (1.0.136)

- Em `Ferramentas → Diagnóstico de DNS`, usar SOMENTE `seo_site_url` para identificar domínio público; nunca usar `$_GET` ou `Host` para consultas arbitrárias. Rejeitar URL com credenciais, portas não padrão ou caminhos e domínios privados/teste.
- `app/dns_diagnostic.php` faz leitura local de A, AAAA, CNAME e NS, com resultados externos opcionais Google/Cloudflare por DoH HTTPS fixo; verificar TLS, não seguir redirects, limitar tamanho/tempo e diferenciar erro de consulta de registro ausente. Sem chaves, shell, varredura, mudanças em DNS, cron ou dados persistentes.
- Página `manage_settings` apenas; todas as respostas devem ser escapadas. Testar com `tests/dns_diagnostic_236.php`; schema 37 e backup v12 não mudam.

## CI MariaDB local (1.0.135)

- O provisionamento dedicado permite somente `localhost`/`127.0.0.1`; **não** adicionar contas `user@%` nem acesso da bridge Docker para fazer o teste passar.
- No workflow, somente `tests/integration/installer_create_mariadb_231.php` executa com `nsenter --net` no namespace do contêiner MariaDB, usando ID do serviço obtido do contexto GitHub Actions e PID validado do Docker. O teste valida `SELECT USER()` e aborta sem origem loopback.
- Preservar a execução posterior de `tests/integration/updater_mariadb_217.php`, o isolamento de bancos efêmeros e a publicação da Release apenas quando a integração inteira passar. O ajuste do GitHub requer publicar os arquivos de fonte completos, já que a atualização do site não distribui `.github/workflows`.

## Regras de projeto e versão

1. PHP 8.1+, MySQL/MariaDB, projeto web. Nenhum Kotlin, Android, Gradle, Uai Cortes, APK, design/ de outros projetos ou arquivos privados no ZIP.
2. Cada mudança entregue incrementa `VERSION` sequencialmente e sincroniza `README.md`, `CHANGELOG.md`, `RELEASE_NOTES.md`, `github-manager.json` e `app_identity.json`.
3. Gerar os arquivos com `tools/build_source_package.py` e `tools/build_update_package.py`. O ZIP de hospedagem deve conter somente `app/`, `public/` e `VERSION`, além de `release.json`/assinatura opcional; jamais `storage/`, testes, `.git`, arquivos de configuração privados ou uploads.
4. A versão de schema atual é 37. O atualizador normal **não aceita migração de schema**: planejar uma instalação assistida antes de mudar tabelas, migrações ou formato de backup. Preservar restauração de backups antigos.
5. O pipeline de publicação da Release executa apenas após a integração MariaDB/JavaScript passar em `main`. Verificar que o tag `vX.Y.Z` ainda não existe e publicar somente o ZIP v2, nunca código-fonte ou segredos. A publicação é automática, mas a instalação requer confirmação administrativa.
6. O repositório em `app/update-origin.json` é `drilemoz/Meu-Site`, com versões e identidade correspondentes. GitHub Manager com suporte a projeto PHP depende de teste no aplicativo, não presumir compilação Android.

## Segurança e dados

- Preservar autenticação, ACL (admin/editor/redator), CSRF, senha administrativa para operações críticas, proteção contra autodesativação, SQL preparado, escaping e validação de uploads.
- `storage/` é privado e persistente na hospedagem: config, banco lógico, logs, eventos de segurança e chave de conta de serviço GA4. Não expor chaves, JWT, cookies, conteúdo de requisições, senhas ou segredos no ZIP, HTML ou logs.
- Atualizador ZIP v2 aceita ausência de assinatura, mas SHA-256 do manifesto não comprova origem. Preservar limites de arquivos, versões, journal, backups e rollback; em timeout nunca reenviar POST automaticamente.
- O backup lógico JSON/GZIP contém **somente tabelas MySQL**; o pacote completo ZIP também contém apenas mídias *referenciadas*. Não apagar uploads órfãos por acidente. Ver `docs/BACKUP.md`.
- Na restauração, verificar integridade de nomes duplicados, hashes, caminhos, limites e manter ao menos um administrador ativo. Proteger o banco e arquivos com cópias externas antes de operações críticas.
- Eventos da Central de Segurança são parciais do PHP; não apresentar como captura universal de ataques. Bloqueios de IP temporários e administrativos devem evitar o IP atual.

- O AdSense 1.0.87 exige OAuth2 do proprietário, não conta de serviço. Não misturar refresh token e chave GA4. `storage/integrations/adsense-oauth.json` permanece privado; state + PKCE e callback fixo no domínio HTTPS, tokens nunca em sessão/HTML.

- Diagnóstico 1.0.88: somente sessões de administrador, até 12 eventos genéricos, sem persistir segredos, corpo da resposta, tokens ou URL OAuth. Configuração local não implica autorização; êxito de chamada não comprova presença de eventos ou aprovação Google.

## Front-end e integrações

- Design mobile-first compacto, ícone `?` para ajuda opcional. Avisos importantes sobre perda de dados, privacidade e erros permanecem **visíveis**. Alvos de toque ~44 px e boa leitura no celular.
- O menu do painel é um drawer à direita, estreito (248 px no celular, 270 px demais telas). Biblioteca de mídia integrada ao admin sem perder cabeçalho/rodapé; seletor de fotos pode usar modal.
- CSS é fonte modular (18 módulos); alterar `public/assets/css/modules/` e executar `tools/build_css.py`. Editor JS usa 8 módulos; alterar fonte e executar `tools/build_news_editor.py`.
- AdSense e GA4 têm IDs em configuração **única** na Central de Integrações; campos antigos não podem apagar esses valores. Publicidade e analytics próprios mantêm seus switches independentes.
- GA4 só carrega no público quando configurado e após consentimento; respeitar GPC/DNT e revogação. Chaves de serviço Google ficam em `storage/integrations/` e a consulta à API é sob demanda com autorização administrativa.
- O GA4 1.0.87 consulta relatório de audiência apenas sob demanda por administradores, usando `batchRunReports` (quatro relatórios em uma chamada); OAuth somente leitura, propriedade validada, cache em sessão por até uma hora e limites entre tentativas, sem persistir tokens. Dados GA4 de propriedade não se confundem com métricas internas nem com o fluxo específico do portal.
- O PageSpeed Insights oferece consultas HTTPS externas para celular e computador, independentes e somente sob ação do administrador, apenas para o domínio público salvo em SEO, sem segredo armazenado e com cache/limites de consulta por dispositivo. As notas Lighthouse são de laboratório, não tráfego real.
- Search Console DNS TXT/metatag e inspeção de páginas são verificações **locais**. A Search Console API 1.0.84 tem consulta **real, sob demanda**, somente leitura, com OAuth da conta de serviço Google compartilhada com GA4, permissão explícita da propriedade e URL derivada de SEO. Na 1.0.85 a URL Inspection API inspeciona **somente URLs canônicas de notícias publicadas**, derivadas do banco, com autorização de leitura e cache restrito à notícia/propriedade. Não promete teste ao vivo nem solicita indexação. Não expor JWT/token/credencial; usar endpoints Google fixos e expirar cache em sessão. Não habilitar HTTP remoto arbitrário/SSRF.
- Preservar dados reais e marcar conteúdo de demonstração. Horários de ônibus não devem ser inventados; fontes e notícias exigem revisão humana. Não modificar dados reais durante inspeções de SEO.

- Na Central 1.0.89, preservar `<dialog>` e navegação acessível: abas, `?`, formulários movidos (não clonados), links profundos, botões Voltar e Fechar, proteção CSRF e scripts gerais do painel. Não voltar a abrir cartões rolando a página.

## Ajustes do wizard (1.0.91)

- A recuperação do mesmo rascunho é apresentada uma única vez por aba/sessão após clicar em Recuperar ou Ignorar; upload de mídia não entra no autosave.
- Cadastro de categoria/fonte dentro da notícia exige `manage_taxonomy` e proteção CSRF no backend. A notícia preserva somente uma fonte principal por enquanto; nenhuma migração de banco.
- Novas matérias não exibem cartões estruturados; edição de notícias que já usam blocos continua permitida. SEO detalhado abre diálogo nativo com dados locais, nunca chamado ao Gemini.
- Anexos seguros usam allowlist de extensões/MIME, ficam fora da pasta pública e são baixados com Content-Disposition: attachment. Alterar extensões exige manter `news_attachment_storage_name_valid` e backup/restauração compatíveis.
- O Google Drive deve guardar apenas os dois ZIPs da versão vigente (fonte e atualização) após conferência dos uploads.

## Atualizações pelo GitHub (1.0.92)

- O botão Visualizar abre o diálogo de consulta GitHub via GET autenticado, sem publicar o link Releases nem os cartões de origem e servidor na tela principal.
- A instalação remota permanece POST com CSRF, confirmação de origem, senha administrativa, limites e rollback. Apenas as etapas confirmadas pelo backend são apresentadas ao longo do processamento: consulta, download, validação, preflight, backup e aplicação. Sem percentuais falsos.
- Progresso é registrado no armazenamento privado, com token aleatório por operação e vínculo ao ID do administrador; GET de status exige sessão e `manage_settings`. A sessão do POST remoto é temporariamente liberada para leitura paralela e reaberta ao final para flash/erro.
- Ao confirmar sucesso no retorno PHP, o modal apresenta Atualização concluída e Atualizar página. Timeout/conexão perdida nunca gera reenvio automático. Outros diálogos de origem e vistoria continuam acessíveis apenas nas opções avançadas.
- Testes de regressão: `tests/updater_github_192.php` e `tests/updater_github_192.js` mais toda a suíte. O schema permanece 36.

## Wizard de notícias (1.0.90)

- Cadastro com 9 passos e revisão final; preservar nomes de campos, ACL, CSRF e validações no controlador.
- Arquivo ZIP de fotos só é aceito com ZipArchive, até 10 imagens e limites explícitos; nunca extrair nomes/caminhos do ZIP diretamente. A importação ocorre na mesma transação da notícia.
- Capa sugerida a partir da primeira imagem se não houver outra escolhida. Fotos e arquivos locais só são persistidos após salvar; autosave textual não guarda uploads.
- Publicação escolhida somente no último passo; validar modo e agendamento também no servidor. Schema continua 36, sem migração.

## Testes obrigatórios

Executar antes de empacotar, incluindo `tests/integrations_modal_189.php` e `tests/integrations_modal_189.js`, `tests/integration_diagnostics_188.php`, `tests/ga4_audience_186.php`, `tests/search_console_api_184.php`, `tests/search_console_api_184.js`, `tests/search_console_inspection_185.php`, `tests/search_console_inspection_185.js`, `tests/pagespeed_181.php`, `tests/pagespeed_182.php`, `tests/integrations_181.js`, `tests/integrations_182.js`, `tests/remember_cli_headers_177.php`, `tests/integration_bootstrap_178.php` e `tests/integration_bootstrap_179.php` e `tests/release_workflow_180.js` para prevenir a regressão de HTTPS/headers no CLI:

```sh
for x in tests/*.php; do php "$x" || exit 1; done
for x in tests/*.js; do node "$x" || exit 1; done
find app public tests -name '*.php' -type f -print0 | xargs -0 -n1 php -l
python3 tools/build_css.py --check
python3 tools/build_news_editor.py --check
python3 tools/audit_project.py
```

Verificar CRC, conteúdo, manifesto SHA-256, ausência de segredos e arquivos de outro projeto e compatibilidade do pacote v2. A integração real exige PHP + `pdo_mysql` + `ZipArchive` com MariaDB isolado e teste em navegador; não declarar produção validada sem evidência. Documentar limitações em `docs/AUDITORIA_176.md` e notas de release.

## Componentes de pop-up (1.0.94)

- Para novos diálogos administrativos de conteúdo, usar `<dialog class="igua-modal igua-modal--narrow|--medium|--wide">`. O CSS compartilhado está ao fim de `public/assets/css/modules/16-security.css` e o JS genérico em `public/assets/js/admin-dialogs.js`, carregado no início do painel. Menu de navegação e seletor de mídia não são janelas de conteúdo e preservam comportamento específico.
- Ao abrir/fechar, preferir `window.IguaAdminModal.open(dialog, opener)`/`.close(dialog)` com fallback nativo. Proteger fechamento durante operações marcadas como ocupadas. Jamais clonar formulários de integração ou suprimir CSRF/permissões.
- PageSpeed permite trocar apenas o painel visível com `data-int-speed-tab` e `data-int-speed-panel`; a troca não dispara requisições, portanto testes permanecem sob demanda.
- Regredir em navegador desktop e mobile: dimensões do pop-up, foco, teclado, fechamento Escape, rolagem interna, abas e formulários.

## Google Drive

Ao enviar nova versão de **Meu Site** para `Projetos/Meu Site`, confirmar os **dois** ZIPs novos antes de excluir os anteriores, e verificar que a pasta contém somente a versão atual. Nunca apagar arquivos de outros projetos.

## Correções editoriais e listas (1.0.94)

- inputs de arquivo dentro de `.news-upload-tile` são seletores acessíveis compactos; `file-inputs.js` não deve criar `.igua-file-picker` dentro deles. Os outros formulários preservam o botão global.
- `seo-audit.js` usa campos persistidos `url_slug`, `seo_title`, `seo_description` do formulário e cópias temporárias nos pop-ups; cancelar não altera dados, salvar apenas modifica o rascunho. Não misturar dados de IA ou publicar automaticamente.
- `app/admin_views/partials/news_cards.php` desenha os cartões nas telas Notícias e Visão geral; mantém CSRF, ACL de exclusão/publicação e data relativa no fuso de São Paulo.
- Na edição do painel inicial, preservar permissões e garantir leitura das datas verdadeiras do banco, nunca datas artificiais.

## Regressão de datas no GitHub Actions (1.0.95)

- `igua_news_relative_date()` não deve lançar `DateMalformedStringException` para datas inválidas. `date_create_immutable()` retorna `false` e a função mostra “Data indisponível”; avisos de data impossível também são rejeitados.
- Validar `tests/news_relative_date_195.php` **e** `tests/news_wizard_194.php` no PHP 8.3 do GitHub Actions.
- O log do workflow `integration-mariadb.yml` de 07/11/2026 falhou antes dos testes MariaDB reais; não alegar êxito desses testes antes de novo run aprovado.

## Aplicativos e Páginas Legais (v1.0.96)

- Módulo administrativo restrito a administradores em `app/admin_controllers/apps_legal.php` e `app/admin_views/routes/legal_apps.php`; mantém ACL/CSRF do painel.
- `app/apps_legal.php` detém validação de slug, Markdown escapado, seed de rascunho, tabela, revisões e consultas públicas. Não escrever declarações jurídicas estáticas nem publicar modelos `PREENCHER`.
- URLs públicas dinâmicas no roteador existente, sem login para conteúdo publicado. `legal_app_pages` mantém rascunho e referência à revisão imutável; restaurar não publica.
- Schema 37 é uma migração **aditiva e assistida**; o instalador ZIP v2 comum não atravessa schema 36→37. Backup lógico v12 precisa preservar v1–v11 e as novas FKs, com `storage`/mídias protegidos.
- Testar `tests/legal_apps_196.php` e `tests/integration/legal_apps_mariadb_196.php` (CI com banco isolado), além de toda a regressão. Documentação: `docs/APLICATIVOS_LEGAIS.md`.

## Ajustes 1.0.97

- Janelas de atualização GitHub e ZIP mantêm altura conforme o conteúdo, centralização e rolagem interna, inclusive no celular.
- Consulta GitHub devolve códigos de diagnóstico sanitizados; nunca registrar/responder URL completa de requisição, tokens ou dados privados.
- `diagnose_zip` é POST autenticado com CSRF que analisa manifestos, schema, assinatura/hash e preflight, sem instalar, sem senha e sem modificar o banco. Instalar continua exigindo senha e confirmação; schema 36→37 permanece EXCLUSIVAMENTE assistido.
- Modelos de Uai Cortes são rascunhos; campos `PREENCHER:` impedem publicação jurídica acidental. Aplicação nos rascunhos anteriores exige clique explícito, não sobrescreve conteúdo alterado ou revisões públicas.

## Central de Sitemap e Indexação (v1.0.100)

- `app/sitemap_catalog.php` é a fonte comum do XML `public/sitemap.php` e da listagem privada. Excluir rascunhos, agendamentos e conteúdo demonstrativo. Não alterar as URLs canônicas ou efetuar consultas HTTP automáticas em lote.
- `admin.php?action=sitemap` exige `manage_settings`, oferece busca/filtro/paginação, cópia, testes HTTP individuais e verificação sob demanda de sitemap, robots e ads. Os testes HTTP ocorrem no navegador na mesma origem; **não são consultas Search Console nem garantem indexação**.
- `public/robots.txt` declara `https://iguatama.online/sitemap.php` (domínio oficial deste portal). Ao alterar o domínio canônico da instalação, atualizar a diretiva de maneira explícita. `public/ads.txt` é persistente e gerado na hospedagem, não empacotado nem sobrescrito.
- XML limitado a 50.000 URLs totais. A central alerta sobre excesso; antes de ultrapassar esse limite em produção, implementar sitemap index/fragmentação, sem descartar URLs silenciosamente. Nenhuma nova tabela ou migração, schema 37/backup v12 preservados.

## Correções de taxonomia e destaque (1.0.102)

- Ao adicionar ações AJAX ao controlador, registrá-las tanto em `app/admin_controllers/post_routes.php` quanto na lista permitida em `public/admin.php`. Preservar CSRF, ACL `manage_taxonomy` e JSON seguro.
- A chamada principal da home só pode consultar notícias publicadas marcadas `featured=1`; sem marcações, usar área neutra, nunca promover a mais recente automaticamente. O EXPLAIN deve refletir esse filtro.


## Integração Gemini (1.0.103)

- Reutilizar o card Google Gemini da Central de Integrações; chave privada em `storage/integrations/gemini-api.json`, sem HTML, logs, URLs, GitHub ou backup lógico. Senha administrativa obrigatória para salvar/remover; HTTPS, CSRF e ACL mantidos.
- `integrations_gemini_test` usa chamada `generateContent` real e **manual**; modelo é escolhido pelo administrador, com nome validado e sem URL externa arbitrária. Erros HTTP devem ser tratados com orientação sanitizada e sem resposta bruta.
- Ícones ✦ no wizard não exibem rótulo visual; manter `aria-label`/`title` e área de toque ≥44px. `news_gemini_suggest` exige `write`, limites e cooldown, apenas solicita texto sob clique explícito; exibir para revisão, nunca aplicar sem aprovação e nunca publicar automaticamente.
- Sem schema novo (37/backup v12). Testes offline não comprovam conectividade da API ou conta do proprietário; executar teste em hospedagem com chave real após instalar.

## Viação Teixeira e diagnóstico Gemini (v1.0.105)

- As 10 linhas e 31 grupos de partidas fotografados em 14/09/2026 ficam disponíveis para **importação explícita** em Ônibus, após confirmação do administrador. Não inserir registros ao instalar código ou ao carregar o painel; preservar linhas existentes e evitar duplicação pelo `source_key` e identificação manual. Sem chegada/tarifa inventadas.
- A escala semanal não diferencia feriados que caiam em dias úteis: informar essa limitação sem alegar substituição automática pela escala de sábado/domingo.
- Gemini é serviço Google funcional, não serviço de Catálogo. O teste manual abre diálogo pequeno e entrega diagnóstico JSON sanitizado em POST CSRF, sem chave nem resposta bruta. 503 indica provável sobrecarga externa, sem implicar erro de credencial; respeitar cooldown e limitar tentativas.
- Schema 37/backup v12 mantidos. Reexecutar testes `tests/bus_teixeira_204.php`, `tests/gemini_204.php` e `tests/gemini_204.js` junto à regressão total.


## Integração IndexNow — v1.0.105

Na Central de Sitemap e Indexação, o administrador pode gerar uma chave de domínio com arquivo público e enviar manualmente até dez URLs de notícias ou páginas legais que já constem do sitemap. A configuração é registrada fora da pasta pública, a API é chamada apenas por clique, com CSRF, ACL e intervalo entre envios. O Google não participa do IndexNow. A chamada HTTP 200/202 indica recebimento, não indexação. A hospedagem deve permitir criar o arquivo TXT na raiz pública. Nenhuma notificação é disparada ao publicar sem ação administrativa.

## Atualização 1.0.106

- Confirmar importação de ônibus Teixeira pelo botão de submit (não no form). Qualquer `data-confirm` em form deve prosseguir via `requestSubmit`, nunca `form.click`. O CI executa teste MariaDB isolado com dados temporários, sem modificar produção.
- Bing Webmaster é consulta sob demanda de propriedade/sitemaps com chave privada em `storage/integrations/bing-webmaster.json`, senha e CSRF para configurar/remover. Não duplicar envios IndexNow nem confundir sitemap conhecido com URLs indexadas.

## Atualização 1.0.107

- O menu administrativo usa o rótulo compacto **Páginas**, sem alterar as ações, o título completo da área ou suas permissões.
- A verificação do Bing usa o XML original disponibilizado pelo proprietário em `public/BingSiteAuth.xml`, servido **estaticamente** em `/BingSiteAuth.xml` (HTTP 200 após deploy com docroot público correto). Não é um segredo, chave de API ou IndexNow. O arquivo é parte do pacote de atualização e da fonte, sem geração posterior nem escrita em `storage/`. Conferir a URL pública e tocar em Verify no Bing.
- A lista administrativa de ônibus usa cartões responsivos em vez da tabela com rolagem lateral, filtro GET por cidade de origem lida da primeira parada e botão Editar percurso que abre o wizard existente. Nenhum registro existente é alterado, e os formulários administrativos/CSRF para fixar linhas permanecem intactos.
- Schema 37, backup v12 preservados. Executar `tests/bus_bing_207.php` e a suíte completa antes de empacotar.


## Atualização 1.0.108

- Central de Sitemap tem uma única lista principal de URLs; diagnósticos locais/HTTP, IndexNow e Bing ficam nos diálogos `sitemap-check-dialog`, `sitemap-indexnow-dialog` e `sitemap-bing-dialog`, abertos por `data-sitemap-open` via `IguaAdminModal`. Preservar o acesso por hash `#indexnow`/`#bing-webmaster` e retorno de foco.
- Não remover CSRF, senha, ações POST nem sinais de erro dentro dos pop-ups. Testes de HTTP e chamadas Bing/IndexNow seguem somente sob ação do administrador.
- A listagem exibe caminho curto, mas Abrir/Copiar/Testar mantêm destino completo e checagem de mesma origem. Paginação em 12 por página.
- Contato do desenvolvedor mantém telefone/e-mail e oferece link externo HTTPS com `noopener noreferrer`.
- Executar `tests/sitemap_layout_208.php`, regressão PHP/JS completa, verificação CSS/editor, auditoria e integridade ZIP antes de distribuir. Schema 37 sem migrações.

## Atualização 1.0.110

- Imagem social/favicon são selecionados por biblioteca de mídia e campos de formulário ocultos; não remover validação de MIME/URL/registro de mídia no PHP. Após salvar, o caminho continua na configuração, não texto digitado no modal.
- SEO permite `seo_page_description_{onibus,sobre,contato,anuncie,privacidade,termos}` via settings existentes, sem schema novo. Prioridade: descrição individual preenchida, fallback anterior se vazia. Nunca sobrescrever descrições de artigos e páginas legais.
- Métricas não podem chamar `is_bot=0` de prova de pessoa humana; rotular como acesso não classificado e identificadores estimados. Detector de volume é heurístico e pode ter falsos positivos. Não reclassificar eventos antigos, não armazenar IP/UA brutos e preservar GPC/DNT.
- Rotas amigáveis registradas apenas em padrões conhecidos ou contexto validado de páginas legais, sem registrar query privada. Executar `tests/seo_analytics_210.php`/`.js` junto à suíte completa.

## Refatoração 1.0.111 — limites preservados

- `app/analytics.php` continua sendo o ponto de entrada único das métricas, carregando `app/analytics_helpers.php` com `require_once`. Não alterar os nomes das funções usadas pelos controladores, relatórios e página pública.
- `analytics_helpers.php` contém somente funções auxiliares (privacidade, classificação heurística, normalização de rotas, referenciadores e localização offline). Persistência, agregação e SQL permanecem em `analytics.php`.
- `public/assets/js/seo-settings.js` tem atualizadores separados para textos, imagem social e favicon, acionados pelo mesmo `summary()`; preservar snapshots e o cancelamento dos diálogos, validação do formulário, consentimento para desativar indexação e integração com biblioteca.
- Testes da refatoração: `php tests/refactor_211.php` e `node tests/refactor_211.js`, além de toda a regressão. Schema 37 e backup v12 inalterados.

## Refatoração 1.0.112 — Integrações

- O ponto de entrada `app/admin_views/routes/integrations.php` prepara as variáveis e inclui os blocos estáticos de `app/admin_views/routes/integrations/`. Preservar o escopo PHP dos `require` fixos, as ações POST/CSRF/senha, os IDs utilizados por `integrations-admin.js`, os diálogos e o HTML acessível.
- Os testes de contrato que leem o template como texto usam `tests/support/integrations_source.php` para recompor os fragmentos, sem executar PHP. Não restaurar dependências de um arquivo monolítico.
- O teste `tests/integrations_refactor_212.php` compara SHA-256 do template remontado com a versão 1.0.111; revisar conscientemente esse contrato antes de futuras alterações legítimas no HTML.
- Sem schema novo (37), sem backup novo (v12) e sem alterações de credenciais/API. Testar a página em sessão real no Plesk antes de considerar a implantação validada.

## Refatoração 1.0.113 — Wizard e controlador de notícias

- `app/admin_controllers/news.php` é a entrada privada única da rota POST `news`, mantida por `igua_admin_post_module()`. Ela faz cinco `require` fixos de `app/admin_controllers/news/`, na ordem `taxonomy.php`, `gemini.php`, `drafts.php`, `save.php` e `lifecycle.php`. Nunca derivar caminhos de `$_GET`, `$_POST` ou `$action`.
- Os fragmentos são executados no mesmo escopo do ponto de entrada (`$db`, `$me`, `$action`, sessão e payload), preservando `require_ability`, CSRF de `public/admin.php`, validações, respostas JSON, redirecionamentos e a semântica de `exit`.
- `save.php` mantém transação, revisões, mídias, anexos e ZIP, remoção de uploads após rollback confirmado e conservação de arquivos quando o resultado do COMMIT é incerto. Não fragmentar a transação sem testes com MariaDB e falhas injetadas.
- `tests/support/news_controller_source.php` recompõe os cinco fragmentos sem executá-los para regressões estáticas antigas; `tests/news_controller_refactor_213.php` confirma equivalência SHA-256 exata com 1.0.112 e rotas/ACL. Em futuras mudanças de negócio legítimas, atualizar conscientemente esse contrato.
- Os oito módulos JS e os oito componentes de view do editor permanecem como antes; regenerar `news-editor.js` somente se suas fontes JS forem alteradas. Schema 37 e backup v12 inalterados.

## Segurança de recuperação 1.0.114

- `backup_path` e `list_backups` devem rejeitar tanto arquivos de backup quanto a pasta de backups quando forem links simbólicos; preservar nomes válidos e downloads de arquivos regulares.
- Teste adversarial `tests/recovery_safety_214.php` é obrigatório junto à suíte existente; não conectar banco real, sobrescrever mídias nem executar atualização de código nesse teste offline.
- O formato do backup permanece v12 e o banco schema 37. A suíte em `tests/integration/restore_mariadb_134.php` requer MariaDB isolado, vazio, ext-zip real e ativação explícita; a execução da suíte PHP local não prova recuperação de produção.
- Consultar `docs/SEGURANCA_RECUPERACAO_114.md` para limites de testes e cenários ainda pendentes, em especial falha durante rollback do atualizador, falta de disco e timeout.

## Atualizador e injeção de falhas — 1.0.115

- `igua_updater_rollback_plan` precisa verificar **todos** os snapshots e o journal antes da primeira escrita no código; não remover o pré-check para acelerar rollback. Arquivos alterados depois de `complete` bloqueiam restauração automática.
- Recuperação manual deve ativar a manutenção e gravar `recovery_needed` **antes** de modificar arquivos. O estado `rolled_back` só pode ser registrado após restaurar; falha para limpar marcador não é sucesso e deve permitir tentativa posterior.
- `igua_updater_apply_code` mantém `VERSION` por último. Os callbacks opcionais de `igua_updater_apply_code` e `igua_updater_rollback` só servem à injeção de falhas em testes offline; **não os conectar à entrada HTTP, parâmetros POST ou configuração de produção**.
- Executar `tests/updater_failure_215.php` com arquivos efêmeros, além da regressão completa. Testes locais não comprovam resistência a timeout do Plesk, falta de disco real nem restauração SQL. Consulte `docs/RECUPERACAO_FALHAS_115.md`.

## Rollback e alterações externas — 1.0.116

- Para journal `prepared`, `applying` e `recovery_needed`, `igua_updater_rollback_plan` deve rejeitar arquivo de destino com hash estranho **antes** de qualquer substituição. Permitir somente hash antigo, hash novo ou ausência de arquivo originalmente inexistente.
- Preservar checagem mais estrita de estado `complete` e a capacidade de retomar rollback legitimamente parcial. Não aceitar parâmetros HTTP para contornar essa validação.
- Executar `tests/updater_foreign_changes_216.php` e `tests/updater_failure_215.php` além da regressão completa. Ver `docs/ROLLBACK_EXTERNO_116.md`.

## Teste integrado de atualização — 1.0.117

- `tests/integration/updater_mariadb_217.php` executa somente no CLI e em banco MariaDB local `igua_ci_*` com `IGUA_TEST_ALLOW_WRITE=YES_ISOLATED_DB`; define as três raízes (`IGUA_ROOT`, `IGUA_STORAGE`, `IGUA_PUBLIC`) num diretório efêmero e não usa o bootstrap público.
- Executá-lo **após** `tests/integration/restore_mariadb_134.php` no serviço MariaDB de CI, nunca em banco do portal ou em diretório de produção. Testa ZIP v2 real, backup v12, instalação, integridade, rollback e ZIP adulterado; não restaura SQL, não apaga banco.
- `tests/updater_ci_contract_217.php` valida guardas e encadeamento sem precisar de extensões MariaDB/ZIP; executar ambos os testes existentes `updater_failure_215.php` e `updater_foreign_changes_216.php`. Consultar `docs/INTEGRACAO_ATUALIZADOR_117.md`.
- Não declarar o novo ensaio integrado como executado sem resultado real do CI. O schema 37, backup v12 e motor do atualizador não mudaram nesta versão.

## Correção de integração 1.0.118 — falso negativo no CI #33

- O teste real `tests/integration/updater_mariadb_217.php` **não** deve confundir divergência de tamanho do arquivo no ZIP com divergência de SHA-256. Deve criar dois pacotes adulterados, validar cada rejeição na etapa correspondente e verificar que não há novo backup, manutenção persistente ou alterações no código do sandbox.
- O arquivo de payload do teste de SHA deve ter comprimento **idêntico** ao descrito em `release.json`, mas bytes e hash diferentes. Teste de contrato offline `tests/updater_ci_contract_217.php` protege essa condição.
- Logs do workflow #33 aprovaram MariaDB real, ZipArchive, instalação, backup e rollback; a falha final foi da asserção de SHA, não prova de aceitação de conteúdo adulterado. Novo CI ainda precisa comprovar sucesso completo.
- Preservar schema 37, backup v12 e ZIP v2; não executar ensaio em Plesk, banco real do portal ou fora das guardas `igua_ci_*` + opt-in CLI.

## GA4 — clareza de configuração (1.0.119)

- Informar claramente que tag de rastreamento após consentimento não equivale a eventos confirmados; a verificação real independente da API é realizada no relatório Tempo real do Google Analytics.
- Consultas de eventos/audiência por conta de serviço são opcionais, exigem JSON privado e permissão Leitor, não impedem a coleta pública quando ausentes.
- No celular, exibir status explícito, botões API desabilitados com aparência neutra, detalhes opcionais recolhidos e ajuda útil sem falsa confirmação de tráfego.
- Não alterar endpoints, escopo de autenticação, consentimento, schema ou persistência durante ajustes visuais.

## GA4 — aviso removido na navegação pública (1.0.120)

- A integração GA4 não apresenta aviso fixo, modal ou solicitação automática ao visitante. O controle está exclusivamente na seção `#preferencias-ga4` da Política de Privacidade, acessível pelo rodapé.
- O HTML público contém somente a configuração `ga4ConsentConfig`; sem consentimento explícito prévio o arquivo JS não carrega a tag de terceiros.
- Não remover as proteções DNT/GPC, opt-out local e revogação ao modificar métricas. O GA4 pode permanecer zerado em navegadores sem autorização; não alegar correção de coleta sem testar eventos recebidos no Google.
- Os testes `tests/ga4_consent_168.js` e `tests/ga4_no_banner_220.php` protegem a UX e a separação das métricas internas.

## Ferramentas > Gerenciador de Arquivos (1.0.121)

- Gerenciador restrito ao administrador (`manage_settings`); entrada `/admin.php?action=files`, downloads via rota autenticada e POST com CSRF. A navegação fica no submenu **Ferramentas**, não em Configurações.
- Operações de pastas/arquivos limitadas a `public/uploads/arquivos/`; arquivos especiais editáveis apenas `public/ads.txt` e `public/robots.txt`. Bloquear symlinks, traversal, extensões executáveis e edição irrestrita de PHP/credenciais.
- Upload até 8 MiB: JPG/JPEG/PNG/WebP/PDF/TXT/CSV com verificações de MIME e conteúdo. Textos editáveis no máximo 128 KiB com SHA-256 de concorrência. Nenhuma migração SQL. Pastas/arquivos do gerenciador permanecem em `public/uploads` e devem sobreviver às atualizações.
- Não afirmar equivalência a FTP/SSH nem recomendar depósito de arquivos privados: uploads gerenciados são públicos. Não carregar ou devolver segredos de `storage/`.
- Executar `php tests/file_manager_221.php` e a suíte geral antes de entregar.

## Explorador da raiz — 1.0.122

- Ferramentas → Gerenciador de Arquivos abre a árvore real `IGUA_ROOT`, sem introduções/cartões de mídias, backups ou essenciais. Pastas são navegáveis, arquivos aparecem em visualizador de leitura com download autenticado e busca na pasta/paginação.
- NUNCA permitir leitura de `storage/` (configuração/credenciais), arquivos `.env`, `config.php`, chaves e tokens, nem atravessar links simbólicos ou sair da raiz. Entrada administrativa exige `manage_settings`, com páginas e download sem cache.
- O acesso a código PHP/JS/CSS é exclusivamente **de leitura**; nenhuma API de edição, exclusão, renomeação ou upload deve atuar fora de `public/uploads/arquivos/` e da edição especial `ads.txt`/`robots.txt`. Manter CSRF nos POSTs e validação MIME no upload.
- Execução mínima de testes `php tests/file_manager_221.php`, `php tests/file_manager_222.php`, CSS build e suíte completa. Sem migração SQL ou modificação do backup.

## Refino visual do explorador — 1.0.124

- A experiência do Gerenciador de Arquivos no celular deve priorizar legibilidade, baixo ruído visual e alvos de toque claros. Na raiz, apresentar um cartão de contexto para explicar rapidamente o modo atual (somente leitura x edição permitida).
- O atalho para a pasta de uploads não deve competir visualmente com o comando principal da raiz. Preferir hierarquia clara: ação principal (baixar ZIP) separada das ações auxiliares.
- Na área gerenciada `public/uploads/arquivos`, organizar os comandos em lote em grade compacta, com contador de seleção em selo visual. O menu recolhido de criação continua presente, mas com rótulo claro (`Novo arquivo ou pasta`).
- Não alterar a política de segurança: escrita continua restrita à área gerenciada e aos arquivos especiais anteriores, sem liberar edição irrestrita de PHP, `storage`, segredos ou links simbólicos.
- Executar `php tests/file_manager_223.php`, `php tests/file_manager_224.php`, rebuild do CSS e a regressão geral antes de empacotar.

## Comandos do explorador — 1.0.123

- Ferramentas > Gerenciador de Arquivos mantém o acesso à raiz do projeto. Seleção múltipla permite baixar um ZIP autenticado da árvore **visível** (até 20 seleções, 1.000 itens e 64 MiB descompactados); subárvores privadas, links simbólicos e nomes ocultos são omitidos.
- Somente `public/uploads/arquivos` e suas subpastas permitem copiar, recortar, colar, enviar ZIP/JPG/PNG/WebP/PDF/TXT/CSV, criar pasta, compactar, extrair, renomear, excluir recursivamente com confirmação e alterar permissões (`0644`/`0600` arquivo, `0755`/`0700` pasta). `ads.txt` e `robots.txt` mantêm a edição específica anterior.
- A área de transferência é limitada a 20 entradas e 15 minutos por sessão; nomes duplicados nunca são sobrescritos. Pré-validar operações em lote e recusar symlinks e arquivos inesperados. Limite geral: 300 entradas / 32 MiB por operação, 8 MiB por arquivo e ZIP final. Upload ZIP exige `ZipArchive`; validar nomes, tamanho descompactado, extensão permitida e links antes de gravar. Extrair sempre em pasta nova, nunca na raiz do código.
- Não incluir editor/alteração irrestrita de arquivos PHP do projeto, `storage`, credenciais, `vendor`, arquivos ocultos ou acesso fora da raiz. O gerenciador **não é** substituto pleno de FTP/SSH. Operações administrativas exigem sessão, `manage_settings`, CSRF e eventos sem conteúdo confidencial.
- Testes adicionais: `tests/file_manager_223.php`; teste ZIP real somente em ambiente com a extensão PHP `ZipArchive` habilitada.

## Exploração compacta por modo de seleção — 1.0.125

- O Gerenciador de Arquivos segue no submenu **Ferramentas**. Se houver JavaScript, a lista inicia sem checkboxes de seleção; o botão Selecionar ativa/desativa o modo. Sem JS, os controles originais continuam visíveis, sem bloquear ações essenciais.
- Ao cancelar a seleção, desmarcar os itens; ao filtrar, desmarcar itens ocultos e atualizar a contagem. Preservar limite de 20 itens por operação e operações POST autenticadas com CSRF.
- Comandos ZIP marcados indisponíveis pelo PHP **não podem ser reativados pelo JavaScript** mesmo quando há seleção. Executar `tests/file_manager_225.php` e `.js` além das regressões anteriores, build CSS e auditoria.
- Manter as restrições de escrita em `public/uploads/arquivos`, com navegação da raiz somente leitura, proibições de symlink, segredos e `storage/`.

## Informações do servidor — 1.0.126

- O submenu **Ferramentas → Informações do Servidor** é `server_info` e exige `manage_settings` no backend. A rota é somente GET autenticado com `no-store`; não criar endpoints públicos.
- Coletar apenas informações acessíveis via funções PHP de baixo custo: PHP/SAPI, família de servidor sem versão bruta, conexão do banco com `SELECT VERSION()`, `ini_get` de limites operacionais, extensão carregada, espaço da partição (não franquia), permissões de pastas e pico de memória da **requisição atual**.
- Nunca incluir `phpinfo()`, shell, varredura de rede, IPs, nomes de host, variáveis de ambiente, credenciais, paths completos, tokens ou logs neste painel. Não inventar CPU/RAM física ou uptime.
- Preservar separação com a Central de Saúde (diagnósticos) e controle de acesso. Executar `tests/server_info_226.php`, CSS com 19 módulos e regressão geral. Sem migração SQL.

## Ampliação de Informações do Servidor — 1.0.127

- A tela somente leitura exibe capacidades locais derivadas de versão PHP, extensões e `file_uploads`, sem executar operações externas. Não chamar capacidade disponível de funcionalidade testada.
- Para opções do PHP (`display_errors`, `log_errors`, `expose_php` e atributos de sessão), mostrar apenas estados categorizados. Qualquer string desconhecida deve permanecer como valor não identificado e não ser impressa diretamente.
- Sem revelar caminhos, variáveis ambientais, nomes de host, credenciais ou dados de cookies. A aplicação pode definir cookies por conta própria e alterar os comportamentos da sessão independentemente de `ini_get`.
- Executar `tests/server_info_226.php`, `tests/server_info_227.php` e a regressão geral com o CSS de 19 módulos. Schema 37 sem migrações.

## Migração portátil — 1.0.128

- O ZIP de migração de hospedagem reúne código instalável, dados e mídias em `storage/migration/` e não pode incluir credenciais privadas nem symlinks. Preservar a instalação limpa e o formato de backup v12.
- Só restaurar com banco novo vazio e autenticação por senha do administrador existente no backup; não sobrescrever instalação existente. Validar SHA-256, caminhos e limites do pacote antes de criar tabelas no novo servidor. Credenciais MySQL novas nunca entram no ZIP.
- Restaurar mídias e banco com as rotinas existentes; remover arquivos temporários de migração após sucesso, mas sem comprometer recuperação em falha. Document root deve apontar para `public/`.
- A garantia só é válida após teste integrado real com MariaDB e ZipArchive. Executar `tests/migration_portable_228.php`, `tests/migration_auth_228.php`, `tests/migration_archive_228.php`, suite PHP/JS completa, audit, CSS/editor checks e lint antes de distribuir.

## Endurecimento da migração portátil — 1.0.129

- O gerador deve incluir `public/.htaccess`, `public/.user.ini` e `public/uploads/.htaccess`; não incluir configs privadas. O manifesto `IGUA_MIGRATION_SCHEMA=2` lista SHA-256 e tamanho de cada arquivo do código, validado ANTES de criar tabelas. Pacotes anteriores precisam ser regenerados.
- Com payload presente, nunca permitir atalhos de instalação limpa ou JSON/GZIP legado sem autorização do administrador antigo. Exigir banco novo completamente vazio. A pré-verificação deve ler e validar todas as mídias do ZIP interno antes de `install_schema` e checar condições básicas de espaço disponível.
- Evitar mídias duplicadas já cobertas no ZIP interno. Não prometer rollback completo de MySQL DDL: apenas estrutura conhecida que permaneceu vazia pode ser revertida. Nunca apagar tabelas populadas, estrangeiras ou código/arquivos existentes.
- Permitir domínio HTTPS opcional para `seo_site_url`, validado sem credenciais/fragmentos. Confirmar limpeza dos dados portáteis temporários e avisar explicitamente quando parcial, mesmo depois de ativar a configuração do banco.
- Executar `tests/migration_hardening_229.php`, testes 228, suíte PHP/JS inteira, lint, auditoria, validação de ZIP. Homologação em MariaDB e ZipArchive reais continua necessária; não afirmar que foi executada sem evidência.

## Central compacta de backups — 1.0.130

- Manter as duas rotas GET sob permissão `backup`: `backups` para criar, baixar, configurar retenção e listar arquivos; `backup_restore` para recuperar JSON/GZIP e ZIP. Os controladores POST originais `restore_backup` e `restore_bundle` não mudam de ação nem formato.
- Os avisos irreversíveis devem permanecer visíveis antes da restauração; textos explicativos gerais sob botão `?`. Rótulos, IDs e formulários continuam acessíveis no celular. Nenhum `?>` solto após as tags HTML.
- `igua_backup_policy()` usa valores padrão de 3 diários/2 semanais; arquivos de política e proteção privados em `storage/backups/.policy.json` e `.protected.json`, com escrita atômica. Metadados malformados, links simbólicos ou erro de leitura não podem transformar backups protegidos em alvos de limpeza: interrompa a operação.
- Rotação automática nunca remove manual (`manual-`) ou preventivo (`safety-`), nem arquivos protegidos. Exclusão ou limpeza explícita exigem `backup`, POST/CSRF, senha administrativa e `EXCLUIR`; não criar endpoints GET destrutivos. Limpeza só considera backups automáticos elegíveis.
- `make_media_bundle` apaga o JSON temporário criado apenas para compor o pacote ZIP após terminar, sem mexer nos backups criados por outros fluxos. Não apagar arquivos existentes do usuário em atualização.
- Testes `tests/backups_center_230.php`, rotas legadas, PHP/JS completos, lint, CSS/editor, auditoria e ZIPs. Sem schema novo e sem alterar a migração portátil da 1.0.129.

## Criação de banco na instalação — 1.0.131

- Na etapa Banco, preservar Termux exclusivo de loopback e o formulário de banco existente. Hospedagem pode tentar `create_db` usando credenciais MySQL fornecidas, mas o código só executa `CREATE DATABASE` novo e nunca `IF NOT EXISTS`, `DROP DATABASE` ou manipulação de base já existente. A conta deve possuir `CREATE DATABASE` e privilégios para as tabelas da aplicação; falhas por concessões do provedor são esperadas.
- O modo `provision_db` só é permitido para MySQL local (`localhost` ou `127.0.0.1`) de VPS com administrador autorizado, sem contas SQL curinga. A senha administrativa nunca é guardada em sessão/config, cookies, logs ou ZIP. Public hosting exige HTTPS e todo POST exige CSRF. Validar nomes/hosts/portas antes de conectar.
- DDL não é transacional. Não prometer rollback automático; se o banco foi criado, mas a etapa seguinte falhou, manter o banco e orientar conexão existente depois de corrigir permissões. Banco existente nunca pode ser substituído.
- Migração portátil exige banco completamente vazio e autenticação do administrador antigo. Nunca contornar essas validações ao criar banco no passo 2. Não alterar formatos de backup/schema nem o procedimento de restauração.
- Testes: `tests/installer_create_231.php`, `tests/installer.php`, `tests/runtime_147.php`, CI isolado MariaDB (`tests/integration/installer_create_mariadb_231.php`) e regressão completa. O teste real só vale quando executado e aprovado no CI.

## Segurança do instalador e provisionamento — 1.0.132

- Toda operação POST do `/setup.php`, inclusive teste MySQL, upload segmentado e instalação, depende da chave privada `storage/.setup-access.key`, criada somente por acesso ao servidor (CLI/painel); nunca gerar/revelar chave via GET público. Expirar autorização em 30 minutos e não aceitar chave por HTTP em hospedagem pública.
- O ZIP portátil cria uma chave NOVA fora da raiz pública. O código-fonte normal não deve levar uma chave fixa. Não registrar credenciais, chaves de instalação ou o conteúdo privado da CA em logs ou ZIP de atualização.
- Provisionamento dedicado registra imediatamente criação de banco, conta e GRANT por callback; não apagar automaticamente objetos parciais. Modo simples permite usuário app diferente ou exige confirmação explícita de reutilização privilegiada.
- Teste de permissões do schema só em banco completamente vazio; nunca modificar banco com dados, recuperar ou reusar tabela do portal. O probe deve excluir a própria tabela e parar em caso de falha de DROP.
- TLS MySQL remoto é ativado somente mediante certificado CA confiável em `storage/mysql-ca.pem`, com verificação de certificado de servidor, e deve persistir nas conexões do portal. Host remoto sem TLS exige confirmação de rede privada confiável.
- Executar `tests/installer_hardening_232.php`, `tests/installer_create_231.php`, suíte geral PHP/JS, lint, auditoria e os testes MariaDB no CI isolado. A execução local sem PDO MySQL não prova provisionamento real.

## Instalador progressivo — 1.0.133

- O instalador usa quatro etapas PHP: 1 requisitos, 2 escolha de modo, 3 banco, 4 conteúdo/recuperação; atualizar URLs de upload em partes caso a rota final mude novamente.
- A escolha do modo requer ação explícita, mantendo proteção de backup portátil embutido. Avançar só fica disponível depois dos requisitos obrigatórios; o PHP também bloqueia requisições sem os requisitos.
- `public/assets/js/setup-wizard.js` transforma os formulários em perguntas progressivas com Voltar/Avançar, revisão final que NUNCA mostra credenciais (incluindo campos cujo tipo passou de password para text), validação de cada campo e fallback sem JavaScript. Segredos não entram em histórico nem URLs.
- Campos de senha do portal têm confirmação obrigatória no PHP (hash_equals), mínimo de 10 caracteres, contador e força informativa. Credenciais MySQL existentes e senha do administrador antigo não exigem confirmação artificial.
- Preservar chave de bootstrap, CSRF, HTTPS, conexão TLS MySQL, banco vazio, autenticação da migração, importação segmentada e limitações de rollback. `setup-backup-upload.js` usa step=4.
- Testar `tests/setup_wizard_233.php` e `.js`, upload 150, regressão PHP/JS, auditoria, lint, CSS 19 módulos, ZIPs. Não afirmar teste visual Chrome Android/MariaDB sem execução comprovada.

## Galeria pública das matérias — 1.0.134

- `app/public_views/routes/article.php` preserva o vínculo existente `article_media` (sem novo schema) e entrega âncoras reais para a imagem original, mesmo com JavaScript indisponível. Legendas e créditos fornecidos pelo banco devem sempre passar por `h()` antes de entrar em atributos/HTML.
- `public/assets/js/article-gallery.js` é carregado exclusivamente em matéria publicada pelo layout e controla um `<dialog>` nativo: anterior/próxima, contagem, swipe horizontal, tecla Escape nativa, setas do teclado e retorno do foco ao link que abriu. Não usar `innerHTML` com dados de notícias.
- Miniaturas permanecem `news_media_thumbnail()` com loading lazy; somente após abrir o modal carregar a imagem original via `media_url()`. Em erro de imagem, informar indisponibilidade, sem usar a miniatura como evidência da original.
- CSS fonte em `07-editor-structured.css`; executar `tools/build_css.py` para sincronizar `style.css`. Sem bibliotecas externas, novos endpoints, modificações SQL, uploads ou alterações no formato de backup.
- Executar `tests/gallery_public_234.php`, `tests/gallery_public_234.js`, a regressão completa, lint, audit e verificação dos ZIPs. O teste real no Chrome Android continua necessário após instalar.
