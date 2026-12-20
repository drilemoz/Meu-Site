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

- Pendências fora da grade de atalhos, próximo ônibus no painel e resumo de consultas das integrações por sessão. Schema preservado.

## 1.0.181 — Assistente administrativo Gemini

- Consultas manuais de pautas, diagnóstico e planejamento; limite por sessão e contador de sucessos. Sem alteração de schema.

## 1.0.180 — Biblioteca de mídia

- Filtros de duplicatas exatas por hash armazenado e metadados pendentes, total de bytes catalogados e paginação ajustada. Sem exclusão automática ou alteração de schema.

## 1.0.179 — Central editorial

- Checklist consultivo com atalhos para etapas e horário do último autosave. Schema 39 preservado.

## 1.0.178 — Dashboard administrativo

- Atalhos por permissão, pendências de rascunhos e agendamentos com filtros, indicadores consolidados e layout responsivo. Schema 39 preservado.

## 1.0.177 — Identidade visual administrativa

- Refinamento do cabeçalho, painéis, títulos, tabelas e formulários; foco visível e ícones SVG nos controles principais. Estilos restritos à administração. Schema 39 preservado. Homologação visual pendente.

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

## 1.0.171 — Configuração Gemini

- Teste de credenciais não salvas, consulta de modelos e alternativa para falhas temporárias.

## 1.0.170 — Diagnósticos administrativos

- Ajuda textual responsiva, ações sem sobreposição, correção da coluna de título do sitemap legal e categoria sanitizada de erros JavaScript. Schema inalterado.

## 1.0.169 — Transporte compacto

- Partidas clicáveis com detalhes, contagem alinhada, destaque sem link redundante. Schema inalterado.

## 1.0.168 — Aparência pública (2026-11-30)

- Temas claro, escuro e automático, preferência local do visitante e rodapé compacto. Administração e schema 39 preservados.
- Homologação visual e MariaDB pendentes.

## 1.0.167 — Páginas internas (2026-11-30)

- Editorias e pesquisa com filtros responsivos, cartões compactos, paginação acessível e estados vazios; transporte com horários legíveis e cartões compactos. Schema 39 preservado.
- Validação visual no navegador e em produção pendente.

## 1.0.166 — Experiência de leitura (2026-11-30)

- Tipografia editorial, tempo de leitura antes das ações, legenda e crédito separados, fontes e notícias relacionadas refinadas. Schema 39 preservado.
- Validação visual em produção pendente.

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

## 1.0.154 — Ações compactas, autores e navegação (2026-11-17)

- Compartilhar e copiar agora são ícones do mesmo tamanho, na mesma linha e antes do tempo estimado de leitura. A autoria, data e visualizações continuam acima.
- O editor exibe a assinatura e permite cadastrar um autor sem fechar a notícia. O nome selecionado tem prioridade na assinatura pública e nos metadados.
- A categoria Economia integra a instalação limpa, sem duplicar categorias já cadastradas. As páginas públicas ganharam atalho fixo para o topo sem sobrepor a navegação móvel.
- Sem alterações de schema 37 ou backup v12. O empacotamento do fonte preserva a configuração de URLs amigáveis do Nginx.

## 1.0.153 — ERR_UPLOAD_FILE_CHANGED ao publicar notícia (2026-11-14)

- Causa: o formulário de notícia é enviado como POST nativo com os arquivos escolhidos nos campos de foto, galeria, ZIP e anexos. Fotos pequenas (até 1,45 MB) e arquivos que não são imagem permaneciam apontando para o arquivo original; se ele mudava ou era removido (galeria, Downloads, nuvem, cache do Android) durante as etapas do editor, o Chrome recusava o envio com `ERR_UPLOAD_FILE_CHANGED`.
- `news-upload.js` agora copia cada arquivo (até 40 MB) para a memória na seleção, inclusive ZIP de fotos e anexos. Arquivo que já não pode ser lido é removido do campo com aviso para selecionar de novo. Otimização de fotos grandes e proteção contra seleção antiga inalteradas.
- Testes `tests/editor_media_122.js` cobrem a cópia em memória e o arquivo ilegível. Sem alteração de schema 37, backup v12 ou banco.

## 1.0.152 — Notícias abriam a página inicial sem reescrita de URL (2026-11-14)

- Causa: com "Usar URLs amigáveis", o link é `/noticia/slug`. Em `php -S 127.0.0.1:8000 -t public` (como o Termux Manager inicia o portal) sem `router.php`, o servidor entregava `index.php` sem `?p=` e a página inicial era exibida no lugar da notícia.
- `public/index.php` agora reconhece `/noticia/slug`, `/categoria/slug` e rotas de aplicativos pelo caminho da requisição quando `?p=` está ausente. Links com `?p=`, `.htaccess`, `router.php` e Nginx dedicado continuam funcionando.
- Sem alteração de schema 37, backup v12 ou banco. Validar no aparelho: abrir uma notícia pela home e pela URL direta.

## 1.0.151 — Notícias não abriam com URLs amigáveis no Nginx (2026-11-13)

- Causa: com "Usar URLs amigáveis" ativo, os links viram `/noticia/slug`, resolvidos apenas pelo `public/.htaccess` (Apache). No Nginx da EC2 essas rotas retornavam 404 e a notícia não abria ao clicar.
- Adicionado `deploy/aws/nginx-friendly-urls.conf` (rewrite de notícias, editorias e páginas de aplicativos, equivalente ao `.htaccess`) e seção Nginx em `docs/SEO_URLS.md`. Alternativa imediata: desativar a opção no painel.
- Sem alteração de código PHP, schema 37, backup v12 ou banco. Validar no servidor real: `sudo nginx -t && sudo systemctl reload nginx`.

## 1.0.150 — Leitura de matérias públicas (2026-11-10)

- Melhorias de leitura nas páginas individuais: hierarquia do título e resumo, parágrafos com espaçamento responsivo e metadados divididos em autoria, data, visualizações e tempo estimado de leitura (200 palavras/minuto, cálculo aproximado).
- Seção **Leia também** com até três publicações da mesma categoria, excluindo a própria matéria, somente notícias já publicadas e com data de publicação atingida. Link adicional para a editoria.
- Se não houver sugestões, a seção não é mostrada. Exceção de consulta de recomendações não derruba a notícia. Títulos e URLs escapados; miniaturas preguiçosas, sem rastreio.
- Sem mudanças no ADM, no conteúdo das matérias, em esquema 37, backup v12, módulo de ônibus ou serviço AWS. Testes offline PHP + visual em Chromium; confirmar a experiência no Chrome Android após atualização.

## 1.0.149 — Correção das sugestões de notícias (2026-11-10)

- Corrigida regressão da busca pública: o painel compacto descartava notícias e editorias quando o SEO gerava URLs amigáveis (`/noticia/slug` e `/categoria/slug`), exibindo apenas linhas de ônibus.
- Aceitos os formatos amigável e legado (`/index.php?p=...`), mantendo bloqueio de URLs externas, esquemas inseguros e rotas arbitrárias.
- Teste de interface Chromium cobrindo notícia amigável, editoria amigável, links legados, ônibus e rejeição de links inseguros.
- Nenhuma mudança na consulta SQL, banco, esquema 37, backup v12, ADM, deploy EC2 ou módulo de ônibus. Instalação em produção pendente.

## 1.0.148 — Navegação e leitura públicas (2026-11-10)

- Notícia pública: compartilhamento nativo pelo celular, cópia de link e fallback manual, sem rastreadores ou mudança de dados.
- Melhorias de acessibilidade: salto ao conteúdo, foco visível e menu móvel com Escape, clique externo e rótulo acessível.
- Priorização das imagens principais e decodificação assíncrona das miniaturas; comportamento real depende do navegador e rede.
- Somente frontend público; ADM, base MariaDB, schema 37, backup v12 e AWS intactos. `docs/EXPERIENCIA_PUBLICA_148.md`.

## 1.0.147 — Sugestões de pesquisa compactas e responsivas (2026-11-10)

- Redesenhado o menu de sugestões de busca: linhas horizontais com ícones de notícia/editoria/ônibus, tipo discreto, títulos em até duas linhas, destaque da parte procurada e setas de navegação. Mantidas acessibilidade de teclado e links gerados pela API.
- O painel possui cabeçalho curto, rolagem própria, rodapé para o acervo de notícias, estados sem resultado/erro e altura adaptável ao teclado móvel via `visualViewport` com fallback.
- Sem alterações de backend, schema 37, backup v12 ou integração AWS. Validar na EC2 após instalar o pacote.

## 1.0.146 — Próximo ônibus compacto (2026-11-10)

- A home agora mostra apenas a partida cronologicamente mais próxima saindo da cidade configurada. Reduzido o espaço vertical e removidas as informações de empresa, ponto e o texto de advertência deste card.
- Cabeçalho simplificado para “Próximo ônibus” e link “Ver horários”. Na linha: horário, Hoje/Amanhã, destino e tempo restante; a página completa de transporte mantém suas informações.
- Mantidos fallback quando não há partidas ou quando o banco falha, busca automática e navegação já existentes. Sem alteração de SQL, schema 37, backup v12, permissões ou AWS. Testes locais, implantação real pendente. `docs/HOME_ONIBUS_COMPACTO_146.md`.

## 1.0.145 — Busca automática e ônibus no lugar dos filtros (2026-11-10)

- Removida da home a faixa horizontal "Todas / Geral / Cidade / Política / Eventos", sem eliminar a navegação inferior ou as editorias.
- Card "Próximos ônibus" ocupa exatamente esse espaço: mostra até três saídas programadas saindo da cidade configurada, com destino, dia, hora, empresa, ponto e contagem regressiva. Sem dados cadastrados ou quando a consulta falha, exibe mensagem honesta.
- Pesquisa do topo oferece sugestões de notícias publicadas, editorias e trechos de linhas ativas enquanto se digita; há atraso de 300 ms, cancelamento, teclado, limites de consulta e fallback sem JS.
- Não adiciona horários fictícios, GPS, esquema SQL, segredos ou alteração de infraestrutura. Schema 37 e backup v12 preservados. Testes locais; verificar UX e MariaDB reais no Android/EC2 antes da liberação pública. Guia: `docs/HOME_BUSCA_ONIBUS_145.md`.

## 1.0.144 — Vistoria de permissões de atualização (2026-11-10)

- Corrigido o falso bloqueio de arquivos `VERSION`, `app/updater.php` e `public/admin.php` marcados como somente leitura quando **o diretório pai é gravável pela conta de deploy**. A instalação já usa `tempnam()` e `rename()`, sem exigir escrita no inode anterior.
- Vistoria verifica leitura do arquivo original para backup, permissão de escrita/travessia da pasta que recebe a troca e bloqueia links simbólicos/caminhos proibidos. Reporta a razão objetiva por caminho; não tenta `chmod`, `chown` nem suprime falhas reais.
- VPS `IGUA_DEPLOY_VPS=1` continua exigindo conta dedicada e worker com heartbeat válido; não concede escrita de PHP-FPM ao código. Nenhuma mudança no banco: schema 37, backup v12, autenticação, CSRF e rollback preservados.
- Adicionado teste isolado de destinos somente leitura e diretórios protegidos. Com `app/`, `public/` ou raiz sem escrita, corrigir permissões no servidor com SSH/gerenciador da hospedagem; um ZIP não consegue elevar privilégios.

## 1.0.143 — Editor mobile: Gemini legível, publicação e fotos (2026-11-09)

- Corrigidos os atalhos Gemini aparentemente vazios: `-webkit-text-fill-color: transparent` deixa de afetar botões inteiros, passando a atuar só no símbolo ✦. Título e resumo mostram "Gemini IA"; a barra SEO mantém identificação acessível.
- Barra SEO responsiva em até três colunas e botões da biblioteca dimensionados sem corte de nomes; sem perder funcionalidade de galeria/capa.
- Etapa final possui seletor nativo estilizado (Publicar agora, Rascunho, Agendar) junto do botão de concluir. Publicar agora é padrão para quem tem ACL publish; agendamentos preexistentes permanecem agendados, redatores continuam apenas com rascunho.
- Mantidos a submissão explícita, CSRF, ACL, modo de autosalvamento privado, `publication_choice` e data de agendamento do servidor. JS/CSS reconstruídos, testes PHP e JS de UI adicionados, sem SQL/schema.
- Guia de alterações e limitações em `docs/EDITOR_UI_143.md`.

## 1.0.142 — Instalação automatizada e reaproveitável de VPS (2026-11-09)

- Adicionado `deploy/aws/install.sh`: preflight somente leitura, confirmação de backup, criação da conta dedicada, permissões mínimas, fila de deploy/locks, pool PHP-FPM próprio e configuração do único upstream Nginx seguro.
- Integração de units systemd e timer condicionada a vistorias reais de escrita/rename, acesso web limitado e heartbeat válido. Proteção de estados interrompidos; rollback de configuração Nginx/FPM em falhas, sem exclusão de dados.
- Testes de vhosts isolados verificam rejeição de configurações compartilhadas, preservação de comentários, idempotência, sintaxe Bash e modo sem mutações.
- O instalador fica **somente no fonte completo**, não no pacote de atualização online. Schema 37, backup v12, conteúdo, banco e site de testes mantidos; instalação real em VPS ainda pendente.

## 1.0.141 — Editor, mídias e diagnóstico de erros (2026-11-09)

- Eliminada seleção duplicada de biblioteca no passo de fotos: escolher capa ou adicionar diversas fotos dentro de um único seletor; upload local preservado.
- Listagem de mídias com prazo de 18 segundos, mensagens de erro, tratamento de sessão/JSON inválido e botão Tentar novamente; prazos de POST maiores para uploads.
- Corrigida duplicidade de ID dos controles SEO que impedia o atalho de diagnóstico de funcionar. Identificação do botão Gemini IA, com distinção da sugestão local.
- Gemini com limite de espera de 38 s, cancelamento ao fechar e falhas expostas no modal; registro privado da falha técnica, sem chave ou corpo de requisição.
- Publicação (rascunho, agora, agendar) movida para o topo do resumo, em controles compactos, sem mudar regras de servidor.
- Novo Ferramentas → Diagnóstico de erros: estado de PHP, biblioteca, extensões e configuração Gemini, eventos técnicos e códigos fixos de falhas do navegador, rate limiting e CSRF; log Nginx permanece privado sob SSH.
- Scripts editoriais com versão na URL; suite `editor_diagnostics_241` e documentação. Schema 37 e backup v12 preservados.

## 1.0.140 — Métricas segmentadas por tipo de tráfego (2026-11-09)

- Painel de audiência com KPIs, participações percentuais e gráfico horário/diário para **público provável**, **robôs declarados** e **tráfego suspeito**.
- Filtros exclusivos para cada grupo nas páginas mais vistas, origens, referências, localização aproximada e identificação de agentes; campanhas e interações para o público provável.
- Cobertura de novos crawlers declarados de busca, IA e redes sociais, sem alegar autenticidade da origem ou identidade do visitante; histórico de scanners e rajadas lido como suspeito, sem atualização de registros anteriores.
- Novos eventos e limites por minuto usam o horário PHP America/Sao_Paulo, evitando divergência com o fuso da instância MariaDB. Eventos anteriores não são reescritos.
- Respeita GPC, DNT, opt-out, HMAC diário e retenção de 90 dias; backup v12 e schema 37 não mudam. Testes de classificação, SQL parametrizado, interface e integridade incluídos.

## 1.0.139 — VPS: permissões e controles de deploy corrigidos

- `VERSION` usa rename atômico em diretório-raiz cujo owner agora é a conta dedicada (0755), nunca `www-data`; instruções de implantação EC2 corrigidas.
- Controle de manutenção e lock de atualização transferidos para `storage/updater/vps/private/` (worker-only, grupo somente leitura). Bootstrap respeita o marcador protegido e o marcador legado.
- Heartbeat da conta de deploy só sinaliza pronto após testar criação, rename e exclusão em diretórios da aplicação, além de config, fila, backups e extensões. Vistoria do painel exibe falhas reais; não aceita falso positivo baseado apenas em tempo do serviço.
- Jobs/snapshots privados, migração de registros antigos, retenção de `running.json` após falha com manutenção e comando CLI `bin/aws-deploy-check.php`; documentação PHP-FPM, socket IndexNow, systemd e reversão via SSH atualizada.
- Sem alteração de schema 37, backup v12, APIs, editor ou instalação compartilhada; testes de compatibilidade e isolamento ampliados.

## 1.0.138 — VPS AWS EC2 e implantação separada

- Modo `IGUA_DEPLOY_VPS=1`: `www-data` somente solicita deploy e acompanha status; `iguanews-deploy` executa via systemd, fora do PHP-FPM.
- Origem GitHub fixa na VPS, ZIP remoto verificado, backup lógico MariaDB e snapshots de código, bloqueio de jobs simultâneos e recuperação manual via SSH. Hospedagens compartilhadas preservadas.
- Vistoria do atualizador reconhece serviço externo; Informações do Servidor distingue modo e escrita do código; IndexNow virtual via Nginx não exige escrita em `public/`.
- Documentação AWS, exemplo de unidades systemd/Nginx, ajustes PHP 8.3 e testes da fila/IndexNow. Sem migração do schema 37.

## [1.0.137] - 2026-11-09

### Corrigido
- `public/admin.php` agora carrega `app/server_info.php` antes de renderizar a rota Informações do Servidor. Na 1.0.136 a dependência faltava, causando erro fatal, página vazia e ausência do script do menu.
- JavaScript do menu administrativo carregado no `<head>` com `defer`; continua disponível mesmo se um diagnóstico falhar mais abaixo no HTML.
- Renderização de Informações do Servidor e Diagnóstico de DNS protegida com captura de falhas, descarte do HTML incompleto, resposta HTTP 500, mensagem amigável e log privado, sem divulgar rastreamentos de erro ao navegador.
- Consulta de espaço em disco resistente à indisponibilidade de funções de hospedagem compartilhada.

### Testes
- Novo `tests/admin_diagnostic_render_237.php`: 14 verificações da dependência, navegação inicial, renderização e fallback de erro. Regressão de PHP/JS, sintaxe, auditoria, CRC e SHA-256. Schema 37, backup v12, funções de DNS e conteúdo mantidos.

## [1.0.136] - 2026-11-09

### Adicionado
- Nova página Ferramentas → Diagnóstico de DNS, identificando domínio por `seo_site_url` e consultando automaticamente ao abrir.
- Registros A, AAAA, CNAME e NS via resolvedor local e comparação de DNS público Google/Cloudflare com DoH HTTPS em paralelo e tempo limitado.
- Diagnóstico responsivo com informações por resolvedor, divergências, indisponibilidade explícita, ajuda contextual e botão Atualizar.
- Verificações de domínio seguro, resposta DNS e permissões; testes específicos sem rede real.

### Preservado
- Sem alterações no esquema 37, backup v12, DNS real, credenciais, permissões existentes ou arquivos de produção.
- O histórico e o monitoramento periódico não são ativados automaticamente.

## [1.0.135] - 2026-11-09

### Correção de integração MariaDB no GitHub Actions
- Corrigida a origem real da conexão no ensaio de criação de usuário exclusivo. O runner Linux acessava o contêiner MariaDB pela bridge (`172.18.0.1`) e o usuário local era recusado; agora o teste usa `nsenter --net` no namespace do serviço, sem liberar `user@'%'` nem ampliar `GRANT`.
- A etapa valida ID e PID do contêiner e termina com erro se não conseguir executar o ensaio na rede correta. O teste MariaDB verifica também `SELECT USER()` para confirmar que o endereço visto pelo servidor é loopback.
- Novo contrato offline `tests/ci_mysql_local_235.php`; preservados testes de backup/restore, atualizador e publicação da Release dependente de integração bem-sucedida.
- Sem alteração no schema 37, backup v12, galeria pública, instalador de produção ou credenciais. A execução real corrigida depende do próximo workflow no GitHub Actions.

## [1.0.134] - 2026-11-08

### Galeria pública de notícias
- Layout responsivo em três colunas no desktop e duas no celular (uma em telas muito estreitas), com miniaturas leves, contador de fotos e legendas/créditos claros.
- Visualizador nativo dentro da página usando `<dialog>`; permite anterior/próxima, setas de teclado, swipe horizontal, Escape, fechamento e retorno do foco, sem bibliotecas externas.
- Imagem original carregada somente ao ampliar; status de carregamento e erro, acesso para abrir original em nova aba e fallback de links quando não houver suporte JS/dialog.
- Escaping de legenda e crédito preservado, sem HTML dinâmico com dados editoriais. Script carregado somente nas matérias; sem alteração de schema 37, backup v12, mídia armazenada ou permissões.
- Novos testes `gallery_public_234.php` e `.js`; requer conferir visual em Chrome Android após instalar.

## [1.0.133] - 2026-11-08

### Instalador e migração em etapas
- Separados os requisitos, escolha do modo, configuração de banco e finalização em quatro telas reais do servidor; o botão Avançar no topo e no rodapé depende dos requisitos obrigatórios.
- Instalador limpo e migração usam formulários progressivos responsivos, com uma pergunta por etapa, botões Voltar/Avançar, dicas recolhidas e resumo antes do POST, sem revelar senhas. Fallback sem JavaScript preservado.
- Botão mostrar/ocultar em todos os campos `password`. Senha nova do portal: confirmação obrigatória também no PHP, contador de caracteres (mínimo 10) e medidor informativo de força.
- Envio segmentado do backup atualizado para a nova etapa 4; segurança de chave inicial, CSRF, permissões do MySQL, autenticação da migração e banco vazio preservadas.
- Testes `setup_wizard_233.php/.js` e `setup_backup_upload_150.js`, regressão PHP/JS e validações de pacote. Schema 37 e backup v12 sem mudanças; testes reais de UI Chrome Android e MariaDB/ZipArchive ainda pendentes.

## [1.0.132] - 2026-11-08

### Correções do instalador e banco de dados
- `/setup.php` passou a exigir chave de instalação criada fora do navegador, com bloqueio de credenciais via HTTP público, CSRF, expiração de autorização e limite por sessão. Na migração, a chave é gerada dentro do ZIP portátil, sob `storage/.setup-access.key`.
- Provisionamento MySQL dedicado informa etapas concluídas antes de falhas em CREATE USER/GRANT, sem remoção automática de bancos e usuários.
- Modo de criação simples separa usuário de criação e usuário permanente da aplicação, exigindo confirmação explícita para reutilizar conta privilegiada. Banco vazio recebe verificação limitada de permissões DDL/DML, com limpeza de tabela de diagnóstico.
- Conexões MySQL remotas podem exigir TLS autenticado por CA privada (`storage/mysql-ca.pem`), com configuração persistente; conexões remotas sem TLS precisam de declaração explícita de rede privada confiável.
- Teste `tests/installer_hardening_232.php` (chave, falhas parciais e TLS), extensão de teste MariaDB isolado em CI. Nenhuma alteração em schema 37 ou backup v12. Códigos de autenticação não são adicionados ao ZIP normal de atualização.

## [1.0.131] - 2026-11-08

### Banco de dados no instalador
- Adicionadas opções na etapa 2: criar banco novo usando login MySQL com `CREATE DATABASE`, ou criar banco + usuário dedicado para MySQL local de VPS. O modo antigo de conectar a banco existente e o provisionamento Termux foram preservados.
- A criação simples não usa `IF NOT EXISTS`, `DROP`, `TRUNCATE` nem modifica bancos existentes. A criação dedicada gera usuário e senha aleatórios e concede acesso somente ao banco novo, sem contas `%`.
- Proteção para senhas via HTTPS em hospedagem, CSRF, validação estrita de identificadores/host/porta, tratamento de falhas parciais e ausência de persistência das credenciais administrativas.
- Adicionado teste de contrato `tests/installer_create_231.php` e teste MariaDB isolado `tests/integration/installer_create_mariadb_231.php` no CI. Os testes remotos ainda dependem de execução bem-sucedida no GitHub Actions.
- Nenhuma migração de esquema; permanecem schema 37, backup v12, instalador limpo e migração portátil existentes.

## [1.0.130] - 2026-11-08

### Backups e migração
- Divididos **Backups e migração** e **Restaurar dados** em rotas próprias no submenu Configurações. Listagem responsiva compacta, últimas cinco cópias e opção Ver todos; ajuda longa sob `?`; nomes extensos e comandos extras recolhidos.
- Corrigido fechamento PHP indevido que mostrava `?>` na interface.
- Retenção automática padrão reduzida a **3 diários e 2 semanais**, com controle configurável. Backups manuais, preventivos e protegidos não entram na limpeza automática.
- Gerenciamento privado com proteção/desproteção e exclusão individual, e limpeza com pré-visualização de quantidade, senha administrativa, token CSRF e confirmação explícita. Metadados de proteção inválidos bloqueiam limpeza.
- Backup JSON temporário gerado para compor ZIP completo/portátil não permanece em armazenamento após a operação. Backups de segurança antes de restaurar são `safety-`.
- Sem mudanças de banco, schema 37, backup lógico v12, funcionamento das rotas POST legadas, instalador ou segredos. Teste `tests/backups_center_230.php`, regressão e verificação de pacotes; confirmar funcionamento real na hospedagem.

## [1.0.129] - 2026-11-08

### Backup e migração: correções de auditoria
- Pacote portátil inclui `.htaccess` e `.user.ini` essenciais e manifesto v2 com SHA-256/tamanho para todos os arquivos do código, verificados antes da restauração.
- Impedido desvio pela instalação limpa/importação legada quando backup portátil está no destino; apenas banco inteiramente vazio, senha administrativa antiga e validação completa do ZIP/mídias são aceitos.
- Duplicação de mídias já incluídas no backup interno removida; pré-verificação da pasta, espaço livre e checksums reduz falhas após criação do schema.
- Em falha e estrutura ainda vazia, compensação controlada pode desfazer tabelas criadas pelo instalador; dados existentes nunca são descartados automaticamente.
- Domínio HTTPS opcional na migração; limpeza dos arquivos privados confirma exclusões e sinaliza pendências no login.
- Tests: `tests/migration_hardening_229.php` e atualização dos ensaios de migração 228. Limitação: MySQL/ZipArchive reais ainda não testados neste ambiente.

## [1.0.128] - 2026-11-08

### Migração de hospedagem
- Novo backup portátil com código do portal, instalador, backup do banco, fotos e anexos, acompanhado de manifesto SHA-256 e instruções de implantação.
- Instalador permite escolher **Instalação limpa** ou **Migrar meu portal**, detecta backup extraído em `storage/migration/` e usa as credenciais do banco novo informado pelo administrador.
- Proteções: banco novo vazio, CSRF, TLS, instalação bloqueada após conclusão, autenticação do administrador antigo com senha antes da migração (proteção contra instalação não autorizada), verificação de integridade, caminhos restritos, sem segredos de configuração privada no ZIP. Mantida importação anterior JSON/GZIP.
- Extensões PHP ZipArchive e PDO MySQL necessárias; migração real depende de teste na nova hospedagem. Sem alterações ao schema 37 nem ao backup lógico v12.

## [1.0.127] - 2026-11-08

### Ferramentas > Informações do Servidor
- Acrescentado resumo mobile-first de compatibilidade com seis recursos observáveis: PHP mínimo, PDO MySQL, ZIP, GD, Fileinfo e `file_uploads`, sinalizando os indisponíveis sem executar testes invasivos.
- Nova seção de diretivas de erro e sessão do PHP (`display_errors`, `log_errors`, `expose_php`, `session.cookie_secure`, `session.cookie_httponly`, `session.cookie_samesite`), apenas com estados categorizados. A aplicação pode sobrescrever essas opções; não são garantia de segurança.
- Expostos limite de número de arquivos por envio e estado de uploads do PHP. Sem nomes de host, caminhos internos, credenciais, comandos de shell, requests externos ou alterações de estado.
- Adicionado `tests/server_info_227.php`, preservando schema 37, backups, menu e permissões administrativas.

## [1.0.126] - 2026-11-08

### Ferramentas > Informações do Servidor
- Criado submenu dedicado com painel mobile-first em cartões, indicador de disco da partição visível ao PHP, limites de execução, extensões e dados de conexão MySQL/MariaDB.
- As leituras usam somente APIs internas do PHP, sem shell ou chamadas externas; valores indisponíveis não são inventados, e dados sensíveis do host não são exibidos.
- ACL `manage_settings`, GET sem cache, nova tela em `app/admin_views/routes/server_info.php`, coleta em `app/server_info.php` e CSS modular `19-server-info.css`.
- Teste `tests/server_info_226.php`, regressão geral e build CSS. Sem migrações, alterações do banco, backups ou configuração da hospedagem.

## [1.0.125] - 2026-11-08

### Gerenciador de Arquivos: experiência de navegação móvel
- Incluído botão **Selecionar** para mostrar/ocultar a seleção múltipla e os comandos em lote no celular, com cancelamento limpando os itens marcados.
- Busca da pasta com contagem de resultados, estado vazio e limpeza de itens ocultos pelo filtro; metadados secundários não ocupam espaço na lista em telas estreitas.
- Corrigido o JavaScript para não habilitar operações ZIP desativadas no PHP por falta de `ZipArchive`.
- Sem JavaScript, a interface básica permanece acessível. Mantidas autenticação, CSRF, limite de seleção e restrições de gravação anteriores. Sem migrações de banco.
- Testes `tests/file_manager_225.php` e `.js`, além das regressões completas.

## [1.0.124] - 2026-11-08

### Ferramentas > Gerenciador de Arquivos
- Refinado o visual mobile-first do gerenciador: cartão de status no topo, distinção clara entre exploração em leitura e pasta com edição liberada, e organização mais estável no celular.
- A barra de seleção da raiz foi simplificada para priorizar o download em ZIP; o atalho para uploads agora aparece como ação auxiliar separada, evitando o bloco azul dominante visto na versão anterior.
- Na pasta `public/uploads/arquivos`, as ações em lote passaram para uma grade mais compacta, com melhor alinhamento de botões, selo de itens selecionados e campo do nome do ZIP ocupando a largura adequada.
- O menu recolhido foi renomeado para **Novo arquivo ou pasta** e os estilos dos cartões/listas foram ajustados para leitura e toque mais confortáveis, sem alterar regras de segurança, schema 37 ou permissões.
- Novo teste `tests/file_manager_224.php` para contrato visual/estrutural, além da regressão `tests/file_manager_223.php`, suíte geral PHP/JS e rebuild do CSS.

## [1.0.123] - 2026-11-08

### Ferramentas > Gerenciador de Arquivos
- Ações em lista compacta e seleção de até 20 itens, menu por arquivo, área de transferência de 15 minutos, copiar/recortar/colar entre subpastas gerenciadas, upload ZIP, compactação, extração segura, exclusão em lote, renomeação e controle limitado de permissões.
- A raiz do projeto agora permite selecionar arquivos/pastas acessíveis e baixar ZIP autenticado. Arquivos protegidos e links simbólicos não entram no pacote.
- Limites de 300 arquivos/32 MiB por operação na área gerenciada, 8 MiB por arquivo, extração isolada, bloqueio de extensões executáveis, travessia e sobrescrita. `ZipArchive` necessário na hospedagem.
- Editor e pastas do código permanecem em somente leitura, sem alterações em schema 37, backups, métricas e integradores.
- Testes adicionais em `tests/file_manager_223.php`, suíte geral PHP/JS e inspeção estática. Testes ZIP com extensão real e interface móvel na hospedagem ainda pendentes.

## [1.0.122] - 2026-11-08

### Alterado
- Transformado o gerenciador de arquivos em um explorador mobile-first da **raiz do projeto**, diretamente no submenu Ferramentas.
- Removidos da página os cartões Biblioteca de mídias, Backups, Arquivos essenciais e o formulário sempre aberto; a listagem de pastas e arquivos agora é o conteúdo principal.
- Adicionados breadcrumbs, visualização em modo leitura de textos/código, prévia de imagens públicas, download autenticado e paginação de diretórios grandes.
- Preservadas as operações existentes no diretório público gerenciado, com upload/criação recolhidos, e a edição controlada de ads.txt/robots.txt dentro da navegação por pastas.
- Privacidade reforçada com bloqueio de storage, segredos, symlinks e caminhos externos, sem editor de PHP e com cache desativado para o explorador.
- Nenhuma alteração de schema 37, backup v12, métricas ou conteúdo publicado.

### Testes
- `tests/file_manager_221.php` e novo `tests/file_manager_222.php` com sandbox privado; validações locais não equivalem a homologação em produção.

## [1.0.121] - 2026-11-08

### Novo
- Submenu **Ferramentas → Gerenciador de Arquivos**, com interface responsiva e ACL de administrador.
- Gerenciamento seguro de arquivos públicos sob `uploads/arquivos/` (criar pastas, upload, download, renomear, excluir, editar TXT/CSV) e edição controlada de `ads.txt` e `robots.txt`.
- Proteções contra traversal/symlinks, tipos executáveis, sobrescrita acidental, uploads incompatíveis, e teste de regressão 221.
- Nenhuma mudança de schema, credenciais, métricas ou atualização automática da hospedagem.

## [1.0.120] - 2026-11-08

### Google Analytics sem aviso invasivo
- Retirado o aviso fixo de consentimento de métricas exibido no rodapé das páginas públicas.
- Transferida a escolha voluntária para a Política de Privacidade, acessível pelo link “Preferências de métricas” do rodapé.
- Preservados cookie de autorização/recusa de até 180 dias, sinais DNT/GPC, opt-out interno e carregamento da tag apenas mediante autorização.
- Removido CSS do banner flutuante; controles acessíveis inline, com validação de regressão sem modificar o schema 37, o banco ou o formato ZIP v2.
- O GA4 ainda depende de consentimento e de testes de envio reais na hospedagem; não confundir remoção do aviso com coleta confirmada.

## 1.0.119 — 2026-11-08

- GA4: distinguido rastreamento público condicionado ao aceite de métricas de consulta opcional à Analytics Data API.
- Janela GA4: status não afirma tráfego confirmado, link para consulta Tempo real, descrições dos IDs, relatórios recolhidos e credenciais explicadas.
- Melhorias mobile: campos e status legíveis; botões sem credencial visualmente desabilitados.
- Nenhuma mudança de regras de consentimento, chamadas à API, schema 37, migrações, dados ou backups.

## [1.0.118] - 2026-11-08

### Correção do teste de integração MariaDB/ZIP no CI
- Corrigida a fixture de ZIP adulterado identificada nos logs do workflow #33: ela modificava também o tamanho de `app/module.php` e falhava na verificação de tamanho, antes de alcançar a validação SHA-256.
- O ensaio agora verifica separadamente a rejeição de tamanho divergente e de conteúdo adulterado **com o mesmo tamanho**, exigindo erro SHA-256 neste segundo cenário.
- O teste de contrato offline reforça a exigência de payload do mesmo tamanho com hash diferente. Não foi modificado o mecanismo do atualizador, os dados publicados ou o schema 37.
- No workflow #33, os testes reais de MariaDB/ZipArchive, instalação, backup e rollback foram aprovados; o ensaio novo falhou apenas na última asserção. O CI atualizado ainda precisa ser executado no GitHub Actions para confirmar o cenário corrigido.

## [1.0.117] - 2026-11-08

### Testes integrados do atualizador

- Adicionado `tests/integration/updater_mariadb_217.php` para exercitar o ciclo instalação ZIP v2 → backup MariaDB real → verificação → rollback manual, em projeto fictício efêmero e banco de integração local exclusivo.
- Teste do ZIP adulterado recusa arquivos com SHA-256 divergente e garante que a falha não altera arquivos nem cria backups adicionais.
- Workflow `integration-mariadb.yml` executa novo ensaio após o preparo do banco e demais integrações; incluída verificação offline das guardas em `tests/updater_ci_contract_217.php`.
- Nenhuma alteração funcional no atualizador, nos dados do portal, schema 37, backup v12 ou formato ZIP v2. O novo cenário real depende de execução no CI; não foi reproduzido em Plesk.

## [1.0.116] - 2026-11-07

### Atualizador: proteção contra sobrescrita de mudanças externas
- Corrigida a recuperação de instalação `prepared`, `applying` ou `recovery_needed`: antes do primeiro rollback, todos os destinos devem corresponder ao conteúdo antigo ou novo conhecido; arquivos inesperados/alterados manualmente bloqueiam a restauração automática integral.
- Novos testes `tests/updater_foreign_changes_216.php` reproduzem o defeito da 1.0.115 e cobrem arquivo antigo alterado, arquivo novo substituído, estado preparado e retomada legítima de recuperação parcial.
- Mantidas a proteção de snapshots, verificação de integridade em jobs `complete`, recuperação repetível, journal e manutenção. Ver `docs/ROLLBACK_EXTERNO_116.md`.

### Compatibilidade
- Schema 37, backup v12 e ZIP v2 sem alterações. Nenhuma migração ou acesso ao banco real; testes apenas com arquivos isolados. Homologação com MariaDB, ZipArchive e Plesk continua pendente.

## [1.0.115] - 2026-11-07

### Atualizador: falhas e recuperação
- Pré-validação de **todas** as cópias de arquivos e do journal antes de iniciar o rollback: cópia ausente, adulterada ou symlink bloqueia a restauração sem sobrescrever parte do código.
- Recuperação manual registra `recovery_needed` e ativa o modo de manutenção **antes** de reverter arquivos. Interrupções durante rollback podem ser retomadas com os mesmos snapshots; sucesso exige journal `rolled_back` e remoção confirmada do marcador de manutenção.
- `VERSION` continua sendo aplicado por último. A remoção do marcador de manutenção deve ser confirmada; o atualizador não anuncia sucesso quando ela falha.
- `igua_updater_last_job` recusa journal com ID diferente do índice privado. Separação interna do loop de aplicação, com injeção opcional de falhas somente nos testes offline.
- Novo `tests/updater_failure_215.php`: substituição interrompida após 1, 3 ou 4 arquivos, queda no meio do rollback, retomada manual, restauração de versão completa, cópia adulterada, edição posterior e marcador não removível. Apenas arquivos fictícios em diretório temporário.

### Compatibilidade e pendências
- Schema 37, backup v12 e formato ZIP de atualização v2 preservados. **Não houve migração nem execução no Plesk**. Continua pendente testar implantação real com MariaDB + ZipArchive, falta de disco, timeout/fatal e cópias externas em ambiente de homologação.

## [1.0.114] - 2026-11-07

### Segurança e recuperação
- Backups regulares com nomes válidos continuam disponíveis, mas a listagem e o download agora rejeitam arquivos e diretórios de backup que sejam links simbólicos, evitando leitura de alvos externos.
- Novo `tests/recovery_safety_214.php`: testes de rejeição de backups malformados/GZIP, falta de administrador, travessia de caminhos, links simbólicos, tamanho/caminho/duplicação em manifestos de atualização e assinatura obrigatória do formato legado.
- Matriz de cobertura e limitações em `docs/SEGURANCA_RECUPERACAO_114.md`. Nenhuma tentativa de restauração ou instalação na hospedagem foi executada.

### Compatibilidade
- Schema 37, backup lógico v12 e ZIP completo v2 inalterados; backups existentes e mídias persistentes preservados. Integração MariaDB/ZipArchive do CI e homologação com falhas de disco/timeout ainda necessárias para afirmar restauração real.

## [1.0.113] - 2026-11-07

### Refatoração do Wizard de Notícias
- Controlador administrativo `news.php` dividido em cinco fragmentos especializados (`taxonomy`, `gemini`, `drafts`, `save`, `lifecycle`), mantendo a entrada POST e imports fixos.
- Código reconstituído idêntico ao controlador da 1.0.112 por SHA-256, preservando publicação, rascunhos, ACL, mídia, anexos, transação, rollback e proteção contra commit incerto.
- Testes de leitura estática adequados ao novo layout e novo contrato `tests/news_controller_refactor_213.php`.

### Compatibilidade
- Wizard e módulos JavaScript existentes inalterados. Nenhuma migração, mudança de esquema ou dados; schema 37 e backup v12 mantidos. Testes com hospedagem/MariaDB reais pendentes.

## [1.0.112] - 2026-11-07

### Refatoração
- Separados os nove blocos de Integrações e APIs em `app/admin_views/routes/integrations/`, mantendo `integrations.php` como template principal e preservando integralmente a apresentação e formulários existentes.
- Testes estáticos passam a recompor o código-fonte dividido; teste de checksum confirma equivalência exata com a versão 1.0.111.

### Segurança e compatibilidade
- Mantidos controles administrativos, senhas, CSRF, IDs do DOM e as APIs sob demanda. Nenhuma alteração em endpoints, conteúdo público, chaves ou banco de dados.
- Schema 37 e backup v12 inalterados, sem migração. Validação externa no Plesk pendente.

## [1.0.111] - 2026-11-07

### Refatoração
- Separados auxiliares de métricas em `app/analytics_helpers.php`; `analytics.php` mantém entrada pública, registro, relatórios e consultas. Mesmas funções externas, contratos de segurança e esquema SQL.
- Atualização da prévia SEO dividida em três rotinas específicas para textos, imagem social e favicon, sem alterar layout nem modo de salvar.
- Acrescentados testes `refactor_211.php` e `refactor_211.js` para rotas, privacidade, heurística de bots, prévias e diagnóstico.

### Compatibilidade
- Schema 37 e backups v12 inalterados; sem migração ou alteração de registros.

## [1.0.110] - 2026-11-07

### SEO
- Imagens social e favicon selecionados pela biblioteca, sem URLs técnicas no modal avançado; limpar ou retornar ao favicon padrão.
- Metadescrições independentes para seis páginas fixas; fallback seguro quando vazias. Descrições públicas configuradas não são truncadas arbitrariamente a 260 caracteres.

### Métricas
- Nomes e avisos deixam de classificar tráfego não detectado como humano comprovado.
- Detector conservador de rajadas e novas assinaturas de automação, sem confiança absoluta no User-Agent; URLs amigáveis registradas individualmente quando validadas.
- Sem alteração nem reclassificação dos eventos passados; nenhum IP ou User-Agent bruto é persistido.

### Compatibilidade
- Schema 37, backups v12 e permissões mantidos, sem novas migrações.

## [1.0.109] - 2026-11-07

### Melhorias
- Busca de ônibus em botão de lupa expansível, mantendo cidades e consulta GET.
- Títulos HTML configuráveis para a página inicial e páginas fixas; prévia sincronizada.
- Favicon escolhido pela biblioteca de mídia ou endereço HTTPS de imagem, com ícone padrão.
- Pop-ups de SEO ajustados para largura e altura compactas, rolagem interna e melhor disposição dos campos no celular.

### Compatibilidade
- Schema 37 e backup v12 inalterados; uploads e configurações privados preservados.

## [1.0.108] - 2026-11-07

### Melhorias
- Central Sitemap reorganizada em painel resumido, atalhos Verificações/IndexNow/Bing e janelas centralizadas, com busca de URLs como área principal.
- Paginação mais curta (12), caminho resumido com URL integral preservada nas ações.
- Contato do desenvolvedor adiciona link externo do portfólio `adriedsonlemos.vercel.app`.

### Segurança e compatibilidade
- Mantidas consultas sob demanda, validação de origem nos testes HTTP, controles de acesso, senha e CSRF nas integrações e schema 37/backup v12.

## [1.0.107] - 2026-11-07

### Alterado
- Menu administrativo abreviado para **Páginas**, sem mudar rotas ou permissões.
- Lista de ônibus refeita em cartões adaptáveis, sem largura mínima que obrigue rolagem horizontal, com filtro por cidade de origem e atalho para editar percurso.
- Central de Sitemap/Bing mostra endereço de verificação de propriedade e orientações para completar a verificação no Bing.

### Adicionado
- `public/BingSiteAuth.xml` original fornecido pelo proprietário, entregue na raiz pública; respostas HTTP e verificação no serviço devem ser validadas após a instalação.
- Teste `tests/bus_bing_207.php` para rótulo, filtro, cartões e integridade do XML.

### Preservado
- Schema 37, backup v12, chaves privadas, importações existentes e conteúdos do portal.

### v1.0.106 — Teixeira e Bing Webmaster Tools

- Corrigido bug do diálogo de confirmação da tabela Teixeira: `data-confirm` agora fica no botão de submit e formulários com confirmação são processados em evento submit com validação. Após confirmar, os registros são efetivamente enviados ao PHP.
- Incluída consulta privada Bing Webmaster Tools na Central de Sitemap: chave armazenada fora da raiz pública, teste sob demanda de propriedades verificadas e sitemaps, diagnóstico HTTP, limites de consulta, ação de remoção. IndexNow permanece responsável pelo envio de URLs.
- Testes PHP, JS e caso MariaDB isolado para importação/idempotência. Nenhuma migração, schema 37 e backup v12 intactos.

### v1.0.105 — IndexNow manual e seguro

- Primeira integração IndexNow na Central de Sitemap, com chave pública de verificação gerada no servidor.
- Envio manual de até 10 URLs publicadas e validadas pelo sitemap, diagnóstico HTTP e limites de taxa.
- Integração visível no Catálogo e link direto ao painel, sem nova tabela e sem envio automático.

# 1.0.104 (2026-11-07)

- Importador administrativo da fotografia da Viação Teixeira: 10 trajetos e 31 horários agrupados, sem duração/tarifa inventadas, com rodoviárias, proteção contra duplicações e confirmação explícita. Aviso de limitação em feriados. Nenhuma alteração automática dos dados durante o deploy.
- Google Gemini movido do Catálogo para Serviços Google. Salvar e Testar API alinhados; campo de remoção com senha reorganizado. Teste agora tem pop-up próprio e retorno JSON seguro, com código HTTP específico, orientação sobre 503 temporário e nova tentativa limitada.
- Regressões PHP/JS e documentação ampliadas. Schema 37 e backup v12 preservados; testes na hospedagem ainda pendentes.

# 1.0.103 (2026-11-07)

- Integração funcional opcional Gemini no card já existente do catálogo de Integrações: chave API privada (sem exposição no browser), modelo editável, senha administrativa para salvar/remover, Testar API e diagnóstico de erros HTTP/cota/TLS.
- Atalhos do wizard com símbolo ✦ exclusivamente, nome em tooltip/acessibilidade; sugestões de manchete, resumo, revisão do texto e metadescrição em janela central. Confirmação explícita antes de aplicar e sem publicação automática.
- Segurança: ACL, CSRF, HTTPS, endpoint Google fixo, respostas limitadas, validação de payload, proteção de segredo e intervalo mínimo de chamadas. Sem mudança no banco, schema 37/backup v12.
- Testes locais offline de contratos Gemini; resposta externa depende de chave real do proprietário e não foi simulada como sucesso.

# 1.0.102 (2026-11-07)

- Reformulado **Configurações → Geral e SEO**: visualização ilustrativa de resultados Google e compartilhamento social, com alternância acessível em abas.
- Configurações detalhadas (descrição, modelo de título, domínio HTTPS, imagem, URLs amigáveis e indexação) passam para pop-ups centralizados no padrão `igua-modal`, mantendo um único POST e CSRF.
- Diagnóstico local de seis critérios, sem alegar indexação real; prévia de imagem e aviso para URL inadequada, sem sobrescrever dados antigos.
- Confirmação antes de desativar a indexação já habilitada; campos inválidos em pop-up são exibidos na validação.
- A biblioteca atualiza a prévia quando seleciona uma imagem social. Sem migração (schema 37) ou alteração nos registros do banco.

# 1.0.101 (2026-11-07)

- Resolvido HTTP 404 ao adicionar categorias e fontes diretamente no wizard: entradas `news_create_category` e `news_create_source` autorizadas no roteamento central, mantendo validação CSRF, permissões e controlador existente.
- Requisições AJAX de taxonomia com falha validada retornam JSON e HTTP 422; falhas internas retornam mensagem neutra com HTTP 500 e registro privado na Central de Saúde.
- Destaque principal da home seleciona exclusivamente notícia `featured=1` publicada; sem marcadas, não promove outra notícia. Mensagem institucional substitui falso aviso de ausência de notícias.
- Atualizado plano EXPLAIN e acrescentados testes de regressão; sem migração (schema 37), sem mudanças em notícias ou fontes salvas.

# 1.0.100 (2026-11-07)

- Central privada **Sitemap e Indexação** na navegação administrativa e atalho em SEO, com busca, filtros, paginação, cópia, abertura de links e teste HTTP individual sob demanda.
- O XML do sitemap passa a consumir o mesmo catálogo das URLs exibidas na administração, incluindo notícias publicadas, categorias, ônibus e páginas legais públicas. Sem rascunhos/agendamentos/demonstrações.
- `robots.txt` declara o sitemap do domínio IguatamaOnline. Diagnósticos locais de SEO/robots/ads e verificação HTTP manual dos três arquivos pelo navegador; status não equivale à indexação Google.
- Mantidos os limites de sitemap (até 50.000 URLs), com aviso explícito caso fragmentação futura seja necessária. O `ads.txt` gerado no servidor permanece preservado, sem operação de escrita nova.
- Regressões PHP e JS adicionadas. Nenhuma migração: schema 37, backup v12 e configurações anteriores preservados.

# 1.0.99 (2026-11-07)

- Pop-ups de conteúdo administrativos reduzidos à altura real do texto, centralizados com limite de viewport; preservada rolagem interna, foco, autenticação e CSRF.
- Aplicativos e Páginas Legais: Informações do app em tela própria; páginas, cópia e publicação em botões compactos, com ações individuais alinhadas.
- Publicar tudo: preflight e publicação das três páginas principais numa transação, sem aplicar alterações parciais; revisão idêntica não muda a data publicada.
- Última atualização pública calculada da revisão ativa no banco; salvar/editar rascunho não muda data pública.
- Modelos Uai Cortes sem PREENCHER e sem datas fixas; migração conservadora de modelos originais por hash, não modifica conteúdo personalizado ou publicado.
- Testes PHP de segurança, modelos, data, roteamento e painel e simulação de popup no Chromium. Schema 37 e backup v12 mantidos.

# 1.0.98 (2026-11-07)

- Aplicativos e Páginas Legais: ação **Ver página** para páginas efetivamente publicadas, em nova aba.
- Páginas em rascunho exibem **Prévia** com abertura automática do modal privado no editor, sem permitir leitura pública do rascunho.
- Três ações responsivas por cartão: Editar, Ver página/Prévia e Copiar URL. Regressores PHP/JS adicionados.
- Schema 37, backup v12 e demais módulos preservados.

# 1.0.97 (2026-11-07)

- Atualizador: pop-ups compactos, diagnostico sanitizado do GitHub, inspeção não destrutiva de ZIP antes da confirmação e bloqueio preservado para mudança de schema.
- Aplicativos legais: três modelos iniciais de Uai Cortes, com importação conservadora sob ação do administrador; nenhum documento é publicado automaticamente.
- Banco inalterado: schema 37 / backup v12.

## [1.0.96] — 2026-11-07

### Aplicativos e Páginas Legais

- Adicionado módulo administrativo integrado para múltiplos aplicativos, dados editáveis, logotipo opcional e slugs únicos, com a conta administrativa e CSRF existentes.
- Rotas públicas `/app`, `/app/privacidade`, `/app/termos` e páginas personalizadas; HTML server-side, SEO, links internos e URLs canônicas.
- Separados rascunhos das revisões efetivamente publicadas; histórico, restauração para rascunho e confirmação de despublicação/exclusão.
- Publicação inicial do Uai Cortes bloqueada até substituir os modelos `PREENCHER`; nenhuma alegação sobre coleta de dados foi inventada.
- Migration aditiva para schema **37**, quatro tabelas novas e backup lógico **v12** com suporte de leitura para backups v1–v11.
- Regressão offline do módulo e teste MariaDB isolado adicionado ao workflow; implantação real/integração MySQL pendente.
- **Instalação assistida obrigatória:** o atualizador do schema 36 não instala normalmente um pacote com schema 37.

---

## [1.0.95] — 2026-11-07

- Corrigida a quebra do PHP 8.3 na suíte GitHub Actions: `igua_news_relative_date()` deixa de construir `DateTimeImmutable` de uma data inválida, evitando `DateMalformedStringException` e o erro fatal secundário de `xdebug_message`.
- Leitura de datas agora retorna “Data indisponível” para entrada inválida, impossível ou com falha de parsing, sem alterar datas legítimas.
- Regressão `tests/news_relative_date_195.php` para datas válidas, futuras, ausentes e inválidas; mantida a verificação `news_wizard_194.php`.
- Metadados, documentação e pacotes sequenciais sincronizados. Nenhuma alteração no schema 36 ou nas rotinas de backup/restauração. A integração completa com MariaDB ainda depende de nova execução no GitHub Actions.

## [1.0.94] — 2026-11-07

- Wizard editorial com botão Sair alinhado ao título e remoção da importação externa do formulário.
- Correção dos inputs de imagem, galeria, ZIP e anexos sem duplicação de seletores pelo JavaScript compartilhado.
- SEO reorganizado em quatro botões compactos e pop-ups reutilizáveis; alterações de título, descrição e slug só são aplicadas ao formulário após confirmação, sem publicar.
- Diagnóstico com pontuação, edição local de SEO e atalhos às etapas apropriadas. Botão de confirmação no rodapé direito.
- Lista de notícias e publicações recentes do painel compartilham cartões responsivos com ações, exclusão por ícone de lixeira e categoria seguida de data relativa no fuso de Brasília.
- Testes adicionais de HTML, JS, datas, upload e versionamento; sem migração de schema (36).

## [1.0.93] — 2026-11-07

- Introduzidas as classes reutilizáveis `igua-modal` (narrow/medium/wide) e o controlador `admin-dialogs.js` para abertura, fechamento, foco, bloqueio de rolagem e interação com o fundo. Menu drawer de navegação não usa o componente.
- Os diálogos de Google Analytics 4, AdSense, Search Console, PageSpeed, atualizador, publicidade, avisos e editor passam ao mesmo padrão: cartão central com margens laterais, botão X com alvo de 44px, cores, bordas e tamanhos coerentes.
- Corrigido o modo antigo de integrações `100vw × 100dvh` em celulares; rolagem contida no conteúdo, cabeçalho/rodapé disponíveis, prevenção de estouro de largura de campos e texto longo.
- PageSpeed reorganizado em abas internas Celular/Computador com seleção por toque e teclado, sem requisições automáticas; ambas as medições continuam independentes, com CSRF e cache inalterados.
- Preservados formulários reais e dados configurados, diálogos de ajuda aninhados, controle de permissões, envio ZIP, progresso do atualizador, recuperação de foco e caminhos de compatibilidade quando API de diálogo nativo não está disponível.
- Testes e documentação atualizados; schema 36 sem migração. Validação de layout em Chromium headless com fixture, sem autenticação real na hospedagem nem teste físico Android.

## [1.0.92] — 2026-11-07

- Atualizador redesenhado: removidos o link Releases, os cartões Fonte oficial e Servidor e o formulário de instalação GitHub fora do modal. Ações principais Visualizar e Enviar ZIP.
- Visualizar abre janela central, consulta o GitHub somente após o clique e mostra versão, novidades e eventual opção de instalação sem sair do painel. Configuração da origem e vistoria preservadas nas opções avançadas.
- Instalação remota usa CSRF, senha e confirmação existentes, com indicador de etapas confirmadas em armazenamento privado (download, validação, compatibilidade, backup, aplicação e conclusão); não inventa porcentagem de execução.
- Consulta de progresso autenticada por administrador e token aleatório, liberando temporariamente o bloqueio da sessão durante o processamento. Modal informa sucesso somente após confirmação do PHP e oferece Atualizar página. Falhas de rede não disparam reenvio.
- Preservado instalador ZIP manual, preflight, journal, backup e rollback; testes PHP/JavaScript adicionados. Sem alteração no schema 36.
- Instalação real e atualização concorrente durante troca de código ainda exigem validação na hospedagem.

## [1.0.91] — 2026-11-07

- Wizard reduzido: remoção de "Como preencher", barra de progresso com menu de etapas, recuperação de rascunho tratada apenas uma vez por aba para o mesmo editor, com opções Recuperar e Ignorar.
- Editor de matéria com seis ferramentas numa só linha no Android e Texto simples dentro do menu Mais; cartões estruturados ocultos para novas matérias, mantendo edição de conteúdo legado.
- Fotos: botões Capa/Biblioteca/Limpar e Capa/Fotos/ZIP em grupos de três, escolha de arquivos nativa invisível, visualização do nome e miniaturas existentes preservadas; limpeza real de capa já cadastrada.
- Classificação: criação de categorias e fontes pelo modal com AJAX autenticado, CSRF e permissão `manage_taxonomy`, com opção recém-criada selecionada. Um vínculo principal de fonte, sem migração de banco.
- SEO: pontuação e barra compactas, checklist em diálogo modal, prévia mantida, ajustes de slug/título/descrição recolhidos. A pontuação é local, não previsão do Google.
- Anexos: formatos comuns PDF/TXT/CSV/JSON/RTF/OOXML/ODF/JPG/PNG/WebP/MP3/WAV/MP4/ZIP; bloqueio de executáveis e MIME inconsistente, ZIP/Office validados com ZipArchive, 10 arquivos de até 12 MiB. Limpeza de rollback e backup/restauração completos atualizados.
- Testes estáticos/regressão atualizados; schema 36 mantido. Integração em servidor com MariaDB, ZipArchive e navegador Android permanece pendente.

## [1.0.90] — 2026-11-07

- Novo assistente editorial mobile-first de nove etapas, com perguntas em tela dedicada, progresso acessível, revisão e decisão final de rascunho, publicação imediata ou agendamento.
- Separação de título, descrição, corpo, fotos, créditos, anexos, classificação, SEO e revisão mantendo campos existentes e editores avançados.
- Galeria e capa da biblioteca preservadas; seleção múltipla de fotos diretas com miniaturas locais. Importação de ZIP de fotos com validação de entradas, MIME, dimensões, quantidade e tamanho no servidor; sem extrair caminhos fornecidos no ZIP.
- Seleção automática da primeira foto vinculada como capa quando habilitada e sem outra capa.
- Sugestão SEO conservadora com frases completas ou fallback ao título, sem reticências artificiais. Prévia permanece estimada e Gemini não é chamado.
- Nenhuma migração do schema 36. Testes estruturais atualizados para o novo fluxo e módulos consolidados.
- Limites: uploads locais não integram o autosave; ZIP necessita extensão ZipArchive e limites suficientes no PHP; validação em hospedagem e com arquivos reais ainda pendente.

## 1.0.89 — 07/11/2026 — Pop-ups e documentação das Integrações

- Corrigido HTML inválido no atributo de navegação da Central (`data-integrations-nav`), que quebrava a inicialização das abas e exibia várias seções na sequência.
- Substituída a expansão direta dos serviços GA4, AdSense, Search Console e PageSpeed por diálogo nativo com modo tela inteira no celular e centralização no desktop.
- Credenciais GA4, cliente OAuth AdSense, metatag, listas dos relatórios, sugestões PageSpeed, inspeção da URL, histórico de diagnóstico e ajuda `?` abrem como telas internas com Voltar, Fechar e rolagem contida. Os controles reais são movidos e devolvidos ao DOM, sem clonagem de formulário.
- Corrigido conflito com `admin-ui.js`, que abria seções `<details>` automaticamente a partir do hash da URL; links profundos retornam abrindo a janela adequada.
- Quatro guias `?` completos com referências oficiais e orientações para obter IDs, contas de serviço, OAuth, permissões, DNS/metatag e interpretar PageSpeed; sem credenciais incluídas no HTML.
- Preservados CSRF, senha administrativa, autorização, consentimento GA4, cotas/limites de consulta, banco schema 36 e mecanismos de atualização.
- Regressões para modais e sintaxe em `tests/integrations_modal_189.php` e `tests/integrations_modal_189.js`; teste real de UI em navegador Android/hospedagem ainda pendente.

## 1.0.88 — 07/11/2026 — Encerramento da série de Integrações e APIs

- Aba Diagnóstico reformulada: sete serviços/estratégias com pré-requisitos locais, status da última consulta, horário local e atalhos para as configurações e testes, no layout mobile-first.
- Histórico temporário e limitado às 12 últimas operações da sessão do administrador. Erros agrupados como autenticação, permissão, quota, conexão, configuração ou indefinido, sem copiar mensagens, tokens, URLs OAuth, chaves ou respostas da API.
- Registro de êxito somente após consultas manualmente concluídas; falhas registradas no tratamento administrativo central e no callback OAuth, com CSRF/ACL existentes. Trocar uma configuração relevante invalida a indicação da última verificação, preservando a trilha da sessão.
- As APIs não são chamadas ao abrir o painel. Um ID salvo não significa conexão aprovada, DNS encontrado não significa propriedade confirmada e chamada bem-sucedida não significa eventos/receita registrados.
- Banco permanece na revisão 36, sem alteração de dados, cookies de visitantes ou permissões de serviço. Regressões offline novas em `tests/integration_diagnostics_188.php`.

## 1.0.87 — 07/11/2026 — AdSense Management API via OAuth 2.0

- Central de Integrações adiciona cliente OAuth Web privado, login Google com state, PKCE, senha de administrador e callback HTTPS fixo. Reutilização das credenciais GA4 foi **proibida** porque o AdSense não suporta conta de serviço.
- Conexão restringida ao ID ca-pub configurado; relatório em GET autenticado com métricas ESTIMATED_EARNINGS, IMPRESSIONS, CLICKS e PAGE_VIEWS para LAST_30_DAYS. Cache resumido em sessão por até uma hora, sem tokens em HTML.
- Novas rotas GET/POST, testes offline de OAuth, API, autenticação, segurança e revisão visual do painel. Schema 36 sem alterações.

## 1.0.86 — 07/11/2026 — Relatórios de audiência e conteúdo no GA4
- Central de Integrações GA4 ganhou botão **Consultar audiência**, com métricas oficiais `activeUsers`, `sessions` e `screenPageViews` para 28 dias completos até ontem; listas de `pageTitle`, `sessionDefaultChannelGroup` e `deviceCategory` agrupadas por métricas específicas.
- Uma autenticação JWT com escopo mínimo e uma chamada `batchRunReports` para quatro relatórios na mesma propriedade; HTTPS com whitelist de endpoint, SSL, timeout e limite de resposta. Nenhum token ou chave entra em sessão, HTML, banco ou pacote.
- Cache estritamente privado de até 1 hora amarrado à propriedade, limite de 90 segundos entre tentativas e 3 minutos entre resultados bem-sucedidos; erros não sobrescrevem resultado anterior válido.
- Interface responsiva com três métricas e listas expansíveis de páginas, canais e dispositivos; nomes externos escapados e totais ausentes não tratados como zeros medidos. Mantidos GA4 de tempo real, Search Console, PageSpeed, AdSense, consentimento e schema 36.
- Testes `tests/ga4_audience_186.php` cobrem JWT, token, lote, escopo, ordenação, parsing, cache, ACL, CSRF, erro HTTP, ausência de dados e XSS. API real, permissões Google e visual Android ainda pendentes.

## 1.0.85 — 07/11/2026 — Inspeção individual de notícias no Search Console
- Nova consulta manual à URL Inspection API oficial, autenticada com o mesmo OAuth de leitura `webmasters.readonly` já utilizado no relatório Search Console. Confirma permissão `sites.list` antes da inspeção e usa somente endpoint Google HTTPS fixo.
- Na aba **Páginas**, permite selecionar notícia real e publicada e consultar o estado da versão no índice Google. A URL é derivada do slug e das configurações HTTPS oficiais do banco; POST contém somente ID seletor, nunca uma URL externa enviada pelo navegador. Bloqueia rascunhos, demonstrações, URL inválida e indexação global desativada.
- Mostra indexada / excluída / problema / inconclusiva, detalhes de cobertura, regras robots/noindex, busca HTTP, última varredura e canônicas quando retornados. Orientações são condicionais aos problemas realmente informados pelo Google. O resultado não é inspeção de URL ao vivo nem pedido de indexação.
- Atalho de **Índice Google** no editor de notícias publicadas, somente para quem pode gerenciar configurações; inclusive notícias antigas fora da seleção dos 35 mais recentes.
- Cache resumido e seguro na sessão (uma hora), vinculado à notícia, URL e propriedade, com intervalos de 90/180 segundos; sem tokens, chave Google ou JSON bruto, e tratamento de erros/permissões sem exibir corpo da API.
- Preservados GA4, PageSpeed, DNS/metatag, relatórios Search Console, schema 36, CI de Releases e pacote ZIP v2. Testes offline para URLs, token/permissões, respostas, escaping HTML e indicador JavaScript. Sem teste real da API ou navegador Android na hospedagem.

## 1.0.84 — 07/11/2026 — Search Console API real sob demanda
- Integração de leitura autorizada à Search Console API para domínio ou prefixo HTTPS derivados de `seo_site_url`. O administrador salva o tipo de propriedade e consulta resultados sob demanda, sem permitir URL arbitrária.
- Reutiliza a conta de serviço privada Google da integração GA4, com OAuth JWT de escopo `webmasters.readonly` e verificação de permissão via `sites.list` antes de buscar dados. O e-mail da conta precisa ser adicionado **separadamente** ao Search Console, e a API deve estar ativada no Google Cloud.
- Relatório agregado dos 28 dias completos até três dias antes da consulta (datas no fuso do Pacífico), com cliques, impressões, CTR, posição média, principais pesquisas e páginas. Sem linhas, não inventa zeros nem prova de indexação; o Google pode atrasar, omitir e anonimizar dados.
- Resumo em sessão administrativa por até 1 hora, limites entre tentativas, HTTPS com cURL/TLS, endpoints fixos, CSRF e ACL; nenhuma credencial é enviada à página ou salva em backup.
- Preservados DNS TXT, metatag, GA4, AdSense, PageSpeed, workflow de Releases e banco revisionado em schema 36. Adicionados testes offline da API/JWT, permissões, URLs e interface mobile.
- Limitações: API externa e comportamento visual Android ainda dependem de testes na hospedagem, com extensão cURL, OpenSSL e conta autorizada.

## v1.0.83 — 07/11/2026

- PageSpeed Insights solicita e exibe as quatro categorias oficiais para celular e computador, tratando ausências como indisponíveis.
- Resumo de recomendações em português condicionado a auditorias efetivamente reprovadas; botão expansível e interface mobile-first.
- Sem migração de dados (schema 36), sem alteração em autenticação, GA4 ou AdSense; consulta permanece manual e limitada.
- Adicionada regressão offline da API, auditorias, UI e compatibilidade de cache.

## 1.0.82 — 07/11/2026 — Comparação PageSpeed em celular e computador
- Central de Integrações com dois cartões compactos e independentes para **Celular** e **Computador**, cada qual com botão de consulta, nota Lighthouse, horário e métricas FCP/LCP/CLS retornadas.
- A API PageSpeed v5 recebe `strategy=mobile` ou `strategy=desktop` validado por whitelist; URL HTTPS oficial do portal permanece fixa, sem parâmetros livres, redirecionamentos ou armazenamento de credenciais.
- Cache em sessão e limitação de consultas por dispositivo (3 minutos após resultado, 90 segundos entre tentativas), sem misturar pontuações; o resultado mobile legado continua legível por até 1 hora.
- Progresso de envio individual nos formulários, resumo compacto na Central e Diagnóstico; notas continuam de laboratório, sem alegar CrUX real ou que um dispositivo seja objetivamente melhor.
- Novos testes offline `tests/pagespeed_182.php` e `tests/integrations_182.js`; ajuste do teste estático 1.0.81 para o roteador com duas estratégias.
- Sem mudanças em schema 36, GA4, DNS, AdSense, dados privados, autenticação, consentimento, backup ou automação de GitHub Releases. Teste PageSpeed real na hospedagem e UI Android ainda pendentes.

## 1.0.81 — 07/11/2026
- PageSpeed Insights v5 operacional, somente por consulta do administrador, URL canônica HTTPS validada e requisição fixa/sem redirecionamentos, limites de uso, resultado resumido por sessão e sem persistência de relatórios externos.
- Central de Integrações com cartões de acesso rápido, botões para copiar identificadores públicos e estado/andamento do teste mobile; sem confundir configuração local com aprovação ou métricas de usuários reais.
- Novos testes offline `tests/pagespeed_181.php` e `tests/integrations_181.js`; regressões de JS antigas adaptadas à adição de controles.
- Sem migração de MySQL (schema 36), alterações nas credenciais GA4, segurança, consentimento ou no workflow de publicação automático da 1.0.80.

## 1.0.80 — 07/11/2026 — Releases automáticas após validação do CI
- O workflow `integration-mariadb.yml` agora possui job de publicação dependente do sucesso de todos os testes PHP, JavaScript, upload segmentado e integração real MariaDB/ZipArchive.
- Em push para `main` que altera `VERSION`, gera com `tools/build_update_package.py` um pacote v2 `Atualizacao-vX.Y.Z.zip`, confere manifesto e SHA-256, e publica uma GitHub Release `vX.Y.Z` com o ZIP anexado.
- Publicação usa `GITHUB_TOKEN` com `contents: write` **somente** no job publicador. Não exige PAT, não cria release se os testes falharem e impede sobrescrever tags/versões já publicadas.
- Pushes de `VERSION`, metadados e documentação também disparam o workflow; execuções manuais continuam testando sem publicar.
- Adicionado teste preventivo `tests/release_workflow_180.js`; documentação e metadados atualizados. Mantidos schema 36, backups, autenticação e atualizador. A instalação no site continua manual e protegida por senha. Pacote sem assinatura Ed25519 porque nenhuma chave foi fornecida.

## 1.0.79 — 07/11/2026 — Dependências do teste de migração de índices
- Corrigida a falha no teste `tests/integration/news_indexes_mariadb_146.php`: `igua_migrate_schema()` chama migrações de Publicidade, Editor, URLs e Métricas. O processo CLI agora carrega explicitamente `ads.php`, `news_editor.php`, `analytics.php`, `auth_remember.php` e `elections/schema.php` junto dos módulos anteriores.
- Adicionado preflight que verifica todas as funções de migração **antes de remover índices** no banco MariaDB isolado; uma dependência ausente não deixa o banco de teste parcialmente modificado.
- Criada regressão offline `tests/integration_bootstrap_179.php` que verifica imports e ordenação do preflight sem realizar SQL.
- Os logs do workflow #6 confirmaram backup, restauração, autenticação persistente e eleições aprovados, com falha apenas no ensaio final de migração dos índices. Sem alteração em PHP de produção, schema 36, mídias ou banco da hospedagem.
- A execução real do teste final na infraestrutura GitHub Actions ainda precisa ser confirmada.

## 1.0.78 — 07/11/2026 — Integração eleitoral e prévia de serviços no CI
- Corrigida a inclusão ausente de `app/schema_migrations.php` no teste eleitoral MariaDB (`elections_mariadb_141.php`), que falhava com `Call to undefined function igua_schema_revision()` após o teste de login persistente passar.
- Acrescentada regressão `tests/integration_bootstrap_178.php` que verifica a dependência antes do workflow real.
- Completados os dados sintéticos do renderizador `render_integrations_169.php`, evitando warnings de variáveis indefinidas; nenhuma consulta externa é executada.
- Corrigido o selo visual da Central de Integrações para refletir a versão real, em vez de permanecer em 1.0.72.
- Mantidos schema MySQL 36, cookies seguros, dados reais e pacotes sem arquivos privados. A execução do workflow MariaDB após a alteração ainda é necessária.

## 1.0.77 — 07/11/2026 — Correção da integração de login persistente no CI
- Corrigido `tests/integration/remember_mariadb_140.php`: o runner CLI agora simula explicitamente HTTPS antes de testar a emissão do cookie, sem liberar cookies em HTTP na aplicação.
- Saída de verificações do teste é bufferizada até a operação de cookie terminar, evitando `headers already sent`.
- Adicionado `tests/remember_cli_headers_177.php` para reproduzir e evitar regressões desse cenário sem depender de MariaDB.
- Os logs do workflow #4 confirmaram integração real MariaDB/ZipArchive de backup e restauração aprovada; a falha seguinte ocorreu somente no ensaio de login persistente.
- Sem mudanças de schema (36), regras de cookies de produção, interfaces ou arquivos privados. GitHub Actions real ainda precisa ser reexecutado.

## 1.0.76 — 07/11/2026 — Auditoria completa e documentação atual
- Inventariados código, scripts, GitHub Actions, configuração, testes, backups e pacotes; confirmada identidade web/PHP e ausência de Android/Uai Cortes.
- Limpeza de arquivos Markdown históricos (relatórios `VALIDACAO_*`, inventários `RELATORIO_*` e guias antigos) e centralização em `docs/INDICE.md`, `BACKUP.md`, `ATUALIZADOR.md`, `INTEGRACOES.md` e `TESTES_CI.md`.
- README, AGENTS e notas de release reescritos para refletir as funcionalidades atuais sem recomendações ultrapassadas.
- Explicação no painel dos dois formatos de backup e das mídias não incluídas; nenhuma mudança na lógica de restauração.
- Adicionados verificador de estrutura/documentação e regressão própria, além de etapa no GitHub Actions.
- Schema 36, ZIP v2, GA4, Search Console, mídia e interface mantidos. Tests locais documentados em `docs/AUDITORIA_176.md`.

## 1.0.75 — 06/11/2026 — Atualização por janela central
- "Enviar atualização" fica ao lado de "Releases", na barra de ações. Em telas estreitas, o botão apresenta "Enviar ZIP" sem perder o nome acessível da operação.
- O formulário manual saiu da expansão permanente e abre em `<dialog>` centralizado, com arquivo ZIP, senha e botão Enviar.
- Antes de transmitir o arquivo, surge uma confirmação explícita; o ZIP só é enviado quando o administrador marca a declaração e pressiona "Confirmar e enviar".
- O modal exibe bytes e percentual **reais apenas do upload**; durante validação/backup/instalação no PHP utiliza barra indeterminada. Bloqueia fechamento acidental da janela enquanto a requisição estiver ativa.
- Conclusão e erro permanecem no modal, com "Ver resultado" ou revisão de dados. Não há rolagem forçada nem redirecionamento automático na instalação manual; respostas ambíguas/timeout não geram nova tentativa automática.
- Mantidos CSRF, reautenticação, limites de ZIP, backup, rollback, revisão 36 do banco, atualização v2 sem assinatura e menus existentes. Sem alteração de schema ou dados privados.
- Testar `php tests/updater_modal_175.php`, `node tests/updater_modal_175.js`, regressão, PHP-FPM real e validação visual móvel.

## 1.0.74 — 06/11/2026 — Teste de integridade do ZIP corrigido
- Corrigido `tests/backup_integrity_133.php`: o caso de nomes duplicados agora usa um ZIP de teste com **duas entradas reais de mesmo nome** no diretório central, em vez de depender de `ZipArchive::addFromString`, que substituía a entrada anterior.
- O teste inspeciona `numFiles` e `statIndex()` antes de validar, evitando um falso positivo se o fixture perder a duplicidade.
- O empacotador do código-fonte permite **somente** esse ZIP de teste sob `tests/fixtures/`, mantendo o bloqueio para outros ZIPs, segredos e arquivos Android de projetos estranhos.
- O validador real `media_bundle_verify_manifest()` permanece intacto: já rejeita nomes repetidos; nenhuma mudança em backup/restauração, SQL 36, uploads ou formato do ZIP de atualização.
- A extensão PHP ZipArchive e a restauração MariaDB precisam ser reexecutadas no workflow GitHub Actions para confirmar a correção no CI com serviços reais.

## 1.0.73 — 06/11/2026 — Correção de identidade e empacotamento
- Removidos do código-fonte do Meu Site os arquivos Android/Gradle e a documentação do editor Uai Cortes, misturados em entregas anteriores.
- Corrigidos `app_identity.json` e `github-manager.json` para identificar o portal PHP 1.0.73, sem propriedades Android fictícias.
- Criado empacotador com inclusão restritiva e validações que rejeitam estrutura e versões incompatíveis.
- O gerador de atualização não inclui scripts Android nem Gradle. Mantido schema MySQL 36 e todas as funções PHP existentes.
- Importação efetiva no GitHub Manager e implantação PHP na hospedagem ainda requerem teste real.

## 1.0.72 — 06/11/2026
- Search Console permite verificação sob demanda de registros DNS TXT do domínio configurado em Geral e SEO. Detecta registro Google sem token salvo, ou compara o TXT completo esperado para indicar correspondência exata.
- O estado deixou de depender exclusivamente da metatag e agora mostra "Não testado", "TXT salvo", "TXT detectado" ou "Tag pronta" conforme a evidência; jamais declara propriedade aprovada sem autorização do Google.
- Novo campo opcional `google_dns_verification_txt`, persistido na tabela existente `settings`, sem migração MySQL. Consulta DNS limitada ao domínio HTTPS configurado, sem hosts arbitrários do usuário.
- UI móvel compacta com botão "Consultar DNS", status e data da consulta, ajuda contextual e metatag mantida como alternativa para prefixo de URL.
- Cache de consulta por sessão expira em 15 minutos, com intervalo mínimo entre consultas idênticas; possíveis falhas de resolução não são confundidas com ausência de registro.
- Esquema SQL permanece na revisão 36; ZIP v2 sem assinatura, backup, GA4, AdSense, uploads, consentimento e funções anteriores preservados.

## 1.0.71 — 06/11/2026
- **GA4:** consulta real via Data API, sob demanda, mostrando eventos e usuários ativos em 30 min e eventos dos últimos 7 dias.
- **Conta de serviço:** importação e remoção com senha admin e CSRF; chave JSON privada em storage/integrations/ (não distribuída), sem SQL novo.
- **Identidade:** campo separado para ID numérico da propriedade, sem substituir a medição G- nem o consentimento.
- **Interface:** resumo mobile compacto, teste em andamento, status que distingue dados recebidos de zero eventos.
- **Segurança:** hosts HTTPS fixos, tempo e corpo limitados, sem tokens em HTML/logs.

## 1.0.70 — Verificador de Páginas e diagnóstico editorial (06/11/2026)
- Criado `app/page_inspector.php` com seleção restrita de páginas locais, consultas preparadas, análise sem escrita e resumo por status.
- Integrações agora oferecem aba Páginas com visual responsivo mobile-first, seletor de páginas, cartões resumidos e `?` para explicações.
- Notícia: alerta sobre capa ausente, alt text, metadados, condição de geração `NewsArticle` e checklist SEO existente.
- Página inicial e categorias: configuração HTTPS, regras de indexação e templates; arquivos de rota/sitemap verificados apenas localmente.
- Google Search Console permanece opção de metatag + conferência manual; API OAuth não habilitada sem credenciais/autorização.
- Novos testes `tests/page_inspector_170.php`; CSS consolidado; sem migração SQL e sem alteração no backup ou assinatura opcional do ZIP.

## 1.0.69 — Central única de Integrações e diagnóstico mobile (06/11/2026)
- Novo menu Configurações → Integrações e APIs com layout mobile-first: hero em degradê, indicadores compactos, abas acessíveis, serviços expansíveis e ajuda contextual.
- GA4 e ID de editor AdSense agora usam edição única nesta central e as mesmas chaves `settings` existentes; Métricas e Publicidade mantêm seus recursos e links para a central, sem salvar valores em duplicidade.
- Search Console: edição validada do valor de metatag de propriedade por prefixo de URL. Publicação pública somente do valor escapado em `google-site-verification`. Não solicita conta Google nem comprova propriedade.
- Diagnóstico local somente leitura: HTTPS, existência de sitemap.php, opção de indexação, ID GA4 ativo, ID AdSense, ads.txt e token; nunca inventa aprovação do provedor.
- Catálogo visual para PageSpeed, Gemini, Tag Manager, Google Ads, Google Notícias, Bing, Clarity, Cloudflare e IndexNow — sem autenticação ativa ou código externo.
- CSRF, permissões administrativas, consultas preparadas, validação, transações, consentimento GA4, proteção de uploads e atualização ZIP v2 preservados.
- Sem alteração no esquema MySQL 36 ou dados privados; compilação CSS de 16 módulos. Testes em `tests/integrations_169.php` e regressões existentes; experiência real no celular e integração API externas ainda pendentes.

## 1.0.68 — Métricas por hora e Google Analytics 4 opcional (06/11/2026)
- Audiência: filtros Hoje (00h de Brasília), últimas 24 horas móveis, 7/30/90 dias; séries horárias nos filtros curtos, incluindo horas vazias; todas as tabelas usam o mesmo recorte.
- Central de Métricas compacta: 5 filtros, 4 KPIs, explicação de visitantes estimados por dia no botão `?` e configurações organizadas.
- GA4: ID `G-...` validado, ativação explícita pelo administrador com CSRF e salvamento transacional. Sem código JS livre e sem tag Google no admin.
- Privacidade: banner exclusivo de análise, bloqueio total da tag antes de consentimento, revogação e controles GPC/DNT/opt-out; Política de Privacidade ampliada.
- Nenhuma migração do banco (schema 36); ZIP v2 continua sem assinatura e com SHA-256. Testes de faixa horária/GA4 e regressão do projeto.

## 1.0.67 — progresso de atualização e terceira etapa visual (06/11/2026)
- Atualizações via ZIP: upload por XMLHttpRequest, porcentagem derivada de bytes transferidos e MiB enviados, sem valores inventados para processamento PHP. Após o upload, estado indeterminado explícito até receber a resposta do servidor.
- Instalação remota: indica processamento, sem porcentagem fictícia. Erros do PHP aparecem na interface e o botão de verificar resultado permite conferir o histórico; envio HTML tradicional continua como fallback.
- Manutenção: resumo compacto, ajuda contextual para explicações opcionais e avisos irreversíveis sempre visíveis.
- Ônibus: assistente mais compacto com ajuda contextual; campos e validações preservados. Publicidade: descrições secundárias em ajuda, ações existentes preservadas.
- Schema MySQL 36, backup, CSRF, autenticação, ZIP v2 sem assinatura e integridade SHA-256 mantidos; não altera dados da hospedagem.

## 1.0.66 — segunda etapa de compactação do painel (06/11/2026)
- Central de Saúde reorganizada: problemas e avisos sempre visíveis, verificações normais recolhidas, informações técnicas em `?` e logs sob expansão.
- Usuários em cartões compactos no celular, e-mails legíveis, ações com toque de 44 px e ajuda contextual para funções; permissões, CSRF e confirmações preservados.
- Notícias com ações móveis de 44 × 44 px em uma linha própria, eliminando a colisão com manchetes e status.
- Configurações de SEO agrupadas sem remover campos do formulário nem avisos de indexação e roteamento. Visão geral compactada.
- Banco/schema 36 e formato de backup mantidos; atualização ZIP v2 sem assinatura com senha e hashes SHA-256.
- Testes: `php tests/ui_166.php`, `php tests/smoke.php`, `python3 tools/build_css.py --check`, `php -l` e `node --check`.

## 1.0.65 — primeira etapa da revisão visual (06/11/2026)
- Biblioteca: mostra estado de arquivos de mídia ausentes e tenta imagem original se o thumbnail falhar; fallback local para imagem indisponível, sem ocultar referência original em banco.
- Portal público: fallback para capas/galerias que falham ao carregar; não renderiza seções editoriais vazias na página inicial; navegação inferior mostra ícones distintos e item ativo correto.
- Backups: tabela convertida em cartões móveis com nome de arquivo legível; ajuda técnica do pacote ZIP sob `?`, alertas críticos preservados.
- Fontes: mostra domínio em vez de URL enorme, com endereço integral em ajuda.
- Publicidade: diálogos com cabeçalho de fechamento fixo e rolagem interna, especialmente em celular.
- Segurança: indicadores e avisos informativos compactados; explicações transferidas para ajuda `?`, mantendo alertas e confirmações importantes visíveis.
- Ajustes de espaçamento em cartões e rodapé mobile, sem alterar MySQL (schema 36), autenticação, backup e o formato de atualização v2 sem assinatura.
- Testes: executar regressão PHP/JS, análise de sintaxe, sincronização CSS e verificação do ZIP. Funcionalidade na hospedagem ainda deve ser testada.

## 1.0.64 — 06/11/2026 — Central de Segurança
- Nova Central de Segurança no painel com estatísticas de 1/7/30 dias, filtros por evento, gravidade e IP e alertas derivados de eventos reais.
- Registro privado de logins, bloqueios de autenticação, acessos negados, falhas de CSRF, pedidos administrativos sensíveis, mudanças em usuários/configurações, instalação de updates e restaurações.
- Bloqueios temporários manuais de IP público apenas no admin, com senha, CSRF, proteção para não bloquear o próprio IP e prazo de expiração.
- Armazenamento em JSONL privado, limite de 1 MiB por dia, 30 dias de retenção, sem alterar schema SQL 36 nem o backup lógico.
- Compatível com ZIP de atualização v2 sem assinatura; hashes conferem integridade, não autoria. Ver `docs/SEGURANCA.md`.
- Validação local de código e rotas; testes visuais e hospedagem reais pendentes.

## 1.0.63 — 06/11/2026 — Menu lateral mais estreito
- Drawer do painel: largura máxima de 248 px no celular (antes 310 px); para telas maiores, 270 px. Margem mínima de 72 px preserva área do painel visível.
- Recuos e espaçamentos internos revistos, com alvos de toque de pelo menos 40 px e rolagem para acessar as opções restantes.
- CSS compilado e entregue no atualizador ZIP v2, sem assinatura, compatível com o painel v1.0.62.
- Sem alterações no banco (schema 36), módulos, mídias, autenticação, backups ou validação do atualizador.
- Testes sintáticos, CSS, UI e pacote executados; validação visual no celular e instalação real na hospedagem ainda pendentes.

## 1.0.62 — 06/11/2026 — Atualizador sem chave privada obrigatória
- Novo ZIP `meu-site-update-v2` aceita `release.json` com SHA-256 por arquivo sem `release.sig`; o formato v1 continua exigindo assinatura Ed25519 válida e assinaturas presentes nunca são ignoradas.
- Instalação por upload ou GitHub requer novamente senha do administrador, além de permissão, CSRF e confirmação; cinco erros em 15 minutos bloqueiam novas tentativas na sessão.
- Mantidos limites de ZIP, validação de caminhos e hashes, versão estritamente superior, schema 36, preflight, backups, modo manutenção e rollback. Extensão Sodium só é requerida ao instalar pacote assinado.
- Gerador `tools/build_update_package.py` não exige chave; `--key-file` permanece opcional. Aviso: SHA-256 não autentica a origem de um ZIP sem assinatura.
- A v1.0.61/v1.0.60 não aceita esse ZIP pelo atualizador antigo. A primeira instalação exige troca manual segura dos arquivos públicos/de código pela hospedagem. Consultar `docs/ATUALIZADOR.md`.
- Testes PHP de manifesto e UI, validação sintática e arquivo ZIP; o fluxo PHP-FPM/MySQL na hospedagem permanece pendente.

## 1.0.61 — 06/11/2026 — Rodapé compacto, drawer estreito e biblioteca integrada
- Remove Projetos/GitHub/Portfólio do rodapé público; conserva navegação institucional e ajusta colunas.
- Normaliza a reserva inferior da navegação móvel e inclui versão na URL do CSS público para evitar cache obsoleto.
- Reduz o drawer administrativo de 370px para 310px (92vw para 88vw) e compacta itens.
- Biblioteca de Mídias é componente embutido na rota administrativa, mantendo menu, cabeçalho e rodapé; seleção nos editores segue em modal. Miniatura em modo biblioteca abre detalhes.
- Endpoints, CSRF, ACL, uploads, backups, schema SQL 36 e demais funções preservados. Veja `docs/ARQUITETURA_ADMIN.md`.

## 1.0.60 — 06/11/2026 — Navegação única e formulários compactos
- Menu lateral à direita em `<dialog>`, aberto pelo ícone superior, com seções recolhíveis; retiradas as duas barras horizontais administrativas. ACL e saída com CSRF preservadas.
- Notícias: ícone de pesquisa abre filtros em janela, quatro ações agrupadas em uma linha no celular e status separado. Exemplos editoriais recolhidos.
- Cadastro de usuários e eleições só abre ao solicitar ou editar; links diretos de edição permanecem válidos.
- Mídias permanecem em tela cheia no celular, com cabeçalho fixo e upload opcional recolhido.
- Interceptação de `data-confirm` na fase de captura, com diálogos próprios e prevenção de aprovação por Escape; avisos do envio de fotos personalizados.
- Atualizador diferencia ZIP com a versão já instalada e pacote antigo, recusando ambos antes de aplicar arquivos. Esquema 36, backups e assinaturas preservados.
- Testes específicos: `tests/admin_ui_160.php` e `tests/admin_ui_160.js`; testes reais no PHP-FPM da hospedagem continuam pendentes.

## 1.0.59 — 06/11/2026 — Publicidade simplificada
- Interface móvel de Publicidade compactada em duas listas (posições e campanhas); eliminada tabela larga e formulários permanentes.
- Botão + Nova campanha oferece criação guiada de publicidade local ou associação de bloco Google AdSense, com janelas nativas, avisos de ocupação e edição dos espaços P01–P06.
- Configurações gerais, editor `ca-pub`, `ads.txt`, vistoria Google e ferramentas de teste reunidos na engrenagem, sem remover nenhuma proteção de consentimento ou indexação.
- Backend impede campanha local sobre bloco AdSense ativo e AdSense sobre posição com campanhas locais ativas. Datas sobrepostas exigem consentimento explícito de revezamento; concorrência protegida por transações e locks.
- Botão Remover anúncios demonstrativos na Publicidade e na Manutenção, com contagem, confirmação textual, backup e exclusão filtrada pelo prefixo oficial de teste. Preserva todos os anúncios reais e seus banners.
- Geração dos seis anúncios fictícios não substitui posições comerciais existentes nem provedores ativos. Nenhuma limpeza automática durante a atualização.
- Sem alteração do schema MySQL 36 nem dos formatos de backup. Regressão `tests/ads_admin_159.php` e docs/PUBLICIDADE.md.

## 1.0.58 — 06/11/2026 — Manutenção Alpha e avisos localizados
## Meu Site 1.0.58 — Demonstrações isoladas e manutenção Alpha

- O aviso global "Acervo de referência" foi retirado. Somente matérias `is_demo=1` exibem aviso de demonstração na página da notícia; cards podem ter a etiqueta "Exemplo". SEO e proteções do AdSense permanecem conservadores.
- Nova tela **Configurações → Manutenção** para remover apenas demonstrações ou todo o conteúdo editorial, preservando categorias, fontes, contas e arquivos físicos. As duas ações exigem administrador e backup lógico prévio.
- Reinstalação Alpha da mesma base MySQL pela administração ou pelo recuperador da primeira instalação: inventário fechado de 25 tabelas, senha do administrador, confirmação textual e backup antes de apagar. O reset não é atômico em MariaDB, por isso não deve ser usado em dados de produção.
- Instalação nova inicia sem notícias fictícias. As 10 categorias iniciais são criadas independentemente dessa escolha.
- O carregamento de notícias demonstrativas não executa DDL enquanto a transação de instalação estiver ativa, evitando COMMIT implícito em MariaDB.
- Schema 36 preservado; atualização não apaga nada por si só. Detalhes: `docs/ARQUITETURA_ADMIN.md`.

## 1.0.57 — 06/11/2026 — Pré-avaliação Google AdSense
- Metatag de verificação da conta AdSense adicionada ao head somente com ID real configurado, independentemente dos anúncios, sem carregar script de terceiros.
- Painel Publicidade: diagnóstico de requisitos técnicos/editoriais, indicação de notícias demonstrativas, acompanhamento da indexação e links institucionais.
- Opção protegida para publicar ads.txt preservando outras redes e bloqueando alteração de um ID Google diferente; atualizador nunca substitui ads.txt.
- Nova página Sobre e links no rodapé; Política de Privacidade detalha cookies publicitários e controle de personalização.
- Regras do AdSense e revisão humana de notícias continuam externas; nenhuma aprovação é garantida. Esquema 36 inalterado.

## 1.0.56 · 2026-11-06 — origem e vistoria em modais; rodapé móvel compacto
- Configuração da origem GitHub e vistoria do servidor passam a abrir em janelas modais nativas com controles acessíveis, economizando altura na aba Atualizações.
- `drilemoz/Meu-Site` confirmado como repositório do projeto e gravado em `app/update-origin.json`, sem ler metadados Android; configuração manual anterior é preservada, com ação explícita para restaurar a origem oficial.
- Repositório sem GitHub Releases retorna estado sem atualização, com cache de 30 minutos, em vez de alerta genérico HTTP 404. Segurança Ed25519 e autorização não alteradas.
- Rodapé móvel: elimina a soma de dois recuos inferiores (105px + 74px), reservando apenas o necessário para a barra fixa de 68px, incluindo safe area.
- Sem mudanças no esquema do banco (revisão 36), em conteúdos, imagens ou backups.

## 1.0.55 · 2026-11-06 — histórico e integridade do atualizador
- Histórico somente leitura de até 6 operações, com status e data, armazenado em `storage/updater/jobs/` (sem novas tabelas).
- Verificação de integridade SHA-256 dos arquivos gravados na última operação concluída; alerta sobre alterações, ausências e divergência de versão.
- Simulação de ZIP assinado mostra quantos arquivos serão novos, substituídos ou idênticos, com exemplos (sem instalar).
- Mantido layout compacto, assinatura Ed25519, CSRF, confirmação de instalação, senha apenas na restauração e bloqueio de migrações do banco.
- Nenhum dado editorial, mídia, configuração privada ou backup foi alterado. Schema continua na revisão 36.

## 1.0.54 · 2026-11-06 — tela de atualizações compacta

- Redesenhada a aba Atualizações para celular: versão instalada, versão disponível e status resumidos; textos explicativos movidos para ajuda `?`; diagnóstico, simulação, instalação manual e recuperação em seções recolhidas.
- Atualização remota e upload manual deixam de solicitar novamente a senha do administrador, usando a sessão verificada no servidor, CSRF e confirmação explícita. A restauração de código anterior mantém reautenticação por senha.
- Fonte de Releases detectável automaticamente por metadados do próprio portal (`app/update-origin.json`) ou variável de ambiente `IGUA_UPDATE_REPOSITORY`. O empacotador inclui metadados quando executado no checkout GitHub legítimo. Sem fonte verificada, exibe configuração discreta; nunca assume repositório de outro projeto.
- Aceita o novo padrão `Atualizacao-v1.0.54.zip` em GitHub Releases, mantendo compatibilidade com o padrão anterior `Meu-Site-update-v...zip`.
- Evita cache HTTP da página de atualizações; mantém assinatura Ed25519, verificação SHA-256, proteção de uploads e credenciais, backup prévio e revisão SQL 36.
- Testes: `php tests/updater_154.php`, `php tests/updater_153.php`, `php tests/updater_152.php`, `php tests/smoke.php` e sintaxe PHP. Integração real deve ser validada na hospedagem.

## 1.0.53 · 2026-11-06 — diagnóstico de atualização e simulação de ZIP

- Adicionada vistoria no painel Atualizações: PHP, ZipArchive, Sodium, cURL (opcional para upload manual), leitura do MySQL, pastas privadas, estrutura pública, permissões de escrita no código e manutenção pendente.
- Corrigida divergência entre gerador e verificador: arquivos de `public/uploads/` agora são inteiramente excluídos dos pacotes de atualização assinados.
- Adicionada simulação autenticada por CSRF de ZIP oficial assinado, com validação Ed25519, SHA-256, versão, revisão do banco e permissões, sem substituir código ou gravar no MySQL.
- O motor bloqueia a instalação se detectar falhas obrigatórias na vistoria do pacote; avisos sobre cotas, execução e falta de cURL são informativos.
- Relatório diferencia "OK", "falha" e "aviso" e evita afirmar que uma cota de hospedagem foi verificada quando só há dados do sistema de arquivos.
- Sem migrações de banco: schema 36 e backup lógico v11 preservados. As assinaturas usam a chave pública Ed25519 original, sem gerar outra chave.
- Testes locais focados na vistoria, sintaxe PHP e empacotamento; execução de upgrade real no Plesk e teste com MariaDB permanecem pendentes.

## 1.0.52 · 2026-11-06 — atualizador seguro de código PHP

- Adicionado menu **Atualizações** exclusivo do administrador, com consulta GitHub Releases, verificação de novas versões e envio de ZIP oficial assinado.
- Verificação criptográfica Ed25519 com chave pública fixa e SHA-256 individual de arquivos, sem comandos remotos ou atualização de caminhos privados.
- Backup lógico MySQL antes da instalação, snapshots de código, modo manutenção e recuperação manual/automática dos arquivos após falhas.
- Mantidos esquema SQL 36, backup lógico v11, uploads e instalação portátil Plesk/cPanel/Termux; migrações SQL futuras bloqueadas no modo automático.
- Documentação do fluxo de publicação e teste de assinatura em `docs/ATUALIZADOR.md`.
- **Limites:** sem execução em segundo plano, sem cron, sem exclusão de arquivos obsoletos; requer ext-zip, ext-sodium, ext-curl no servidor.

## 1.0.51 · 2026-11-06 — instalação segura, recuperação e portabilidade

- Consertada instalação que deixava tabelas e usuário no MySQL, mas falhava na criação de `storage/config.php`: agora o instalador valida escrita + `rename` e prepara configuração privada antes do primeiro DDL, ativando-a só depois da persistência final.
- Inventário somente leitura identifica as **25 tabelas** do esquema atual, distingue banco vazio, estrutura vazia parcial, instalação recuperável, banco ocupado e tabelas de terceiro. Nunca limpa nem duplica dados existentes.
- Modo de recuperação exige revisão de esquema atual, conjunto completo de tabelas e senha do administrador ativo existente. Recria somente a configuração privada (sem criar ou alterar tabelas), com limite de tentativas por sessão.
- Instalação nova impede uso de bancos contendo registros; falhas indicam etapa técnica (`config`, `schema`, `admin`, `restore`) nos logs sem divulgar credenciais.
- Preserva upload segmentado, backup lógico v11, mídia ZIP v2, esquema SQL 36, instalação local Termux e hospedagem Plesk/cPanel.
- Adicionados testes `tests/setup_recovery_151.php` e guia `docs/DEPLOY.md`. Teste real no MariaDB/BoaHost segue pendente.

## 1.0.50 · 2026-11-02 — importação automática sem depender de php.ini

- Instalador envia backups `.json` e `.json.gz` até 15 MiB em blocos de até 512 KiB quando `upload_max_filesize`/`post_max_size` limitam um envio único (por exemplo, PHP 2M/8M).
- Arquivos temporários ficam em `storage/setup-imports/` (0700), com identificador aleatório, sessão autenticada pelo token CSRF, tamanho total limitado, sequência de blocos validada e limpeza após instalação ou expiração. Nunca são expostos na raiz web.
- Upload direto continua disponível quando permitido. Sem JavaScript, a importação convencional depende dos limites PHP vigentes. Não tenta alterar limites fixados pelo provedor nem cria banco automaticamente na hospedagem.
- Etapa Requisitos e wizard distinguem envio direto de envio segmentado; os limites de 15 MiB e 40 MiB descompactados, backup v11 e esquema 36 permanecem.
- Cobertura de testes unitários e integração HTTP com pequenos arquivos. Testes reais no provedor/Termux e importação de backup de produção ainda são recomendados.

## 1.0.49 · 2026-11-01 — limite de upload em Termux e hospedagem

- `public/.user.ini` solicita `upload_max_filesize=20M` e `post_max_size=24M` em PHP-FPM/CGI quando o provedor autoriza configurações por diretório. Não tem efeito no PHP embutido, Apache mod_php ou ambientes que bloqueiam overrides.
- `bin/start-termux.sh` mantém 20M/24M na execução do servidor local e informa que servidores antigos precisam ser encerrados; não tenta mudar o php.ini global.
- Diagnóstico exibe capacidade conservadora por upload, orientação para ambiente e código CLI apresenta a correção mesmo sendo opcional.
- Instalador mostra limite efetivo na etapa de importação e valida tamanho antecipadamente no navegador; no servidor diferencia erros de upload. A aceitação é determinada pelo PHP/HTTP efetivo.
- Protegido acesso HTTP ao `.user.ini` via Apache e roteador do PHP embutido. Nginx exige configuração própria para bloquear arquivos ocultos.
- Backups de até 15 MiB no instalador, esquema SQL 36, backup lógico v11 e ZIP de mídias v2 preservados. Sem migração de banco.

## 1.0.48 · 2026-11-01 — diagnóstico e integridade da instalação híbrida

- Verificação obrigatória dos arquivos públicos (entradas PHP, CSS e editor JS) na pasta efetivamente servida, inclusive no layout `public_html/`: cópia incompleta é diagnosticada antes de gravar credenciais.
- A Central de Saúde também informa arquivos ausentes na pasta pública e orienta refazer a publicação, sem expor dados internos.
- Diagnóstico corrigido de upload de backup até 15 MiB, distinguindo `upload_max_filesize` e `post_max_size` com margem de 1 MiB para multipart; POST excedido apresenta mensagem apropriada no instalador, em vez de erro CSRF enganoso.
- Aviso explícito de envio de credenciais sem HTTPS na etapa final da hospedagem, sem confiar em cabeçalhos de visitantes para afirmar TLS.
- `bin/check-environment.php` oferece pré-verificação CLI em Termux/SSH, incluindo modo `--json`, sem solicitar ou mostrar senhas; sessões e DocumentRoot são remetidos à verificação WEB.
- A seleção de `IGUANEWS_PUBLIC_DIR` por tarefas CLI não aceita links simbólicos que saiam da raiz privada do projeto. `bin/start-termux.sh` verifica `pdo_mysql` antes de iniciar o serviço.
- Compatível com esquema SQL revisão 36, backup lógico v11 e mídias ZIP v2; nenhuma migração no banco e nenhuma mudança de rotas.
- Testes específicos em `tests/runtime_148.php`. Testes com MariaDB e hospedagens reais permanecem necessários.

## 1.0.47 — 01/11/2026

- Adicionado `app/environment.php` para reconhecer Termux pelo prefixo/binário PHP e distinguir hospedagem PHP e desenvolvimento local, sem confiar em cabeçalhos enviados pelo navegador.
- Instalador mantém as 3 etapas, apresenta diagnóstico de raiz web, HTTPS e permissões; impede instalar quando `DocumentRoot` expõe a pasta privada ou não pode ser verificado, ou quando o servidor PHP embutido não está restrito ao loopback.
- Em hospedagem oferece conexão manual com MySQL/MariaDB e campos adequados; a criação privilegiada de contas SQL só é habilitada em Termux real com servidor/navegador em loopback. Revalida a permissão no POST.
- Suporte explícito a hospedagem com `public/` como DocumentRoot e hospedagem compartilhada com `public_html/`, `www/` ou `htdocs/` como pasta pública irmã de `app/` e `storage/`; mídias, backups e permissões usam a pasta pública efetiva, identificada pelo caminho real do script PHP.
- Central de Saúde mostra o ambiente PHP e sinaliza configuração insegura de raiz web ou HTTPS ausente na hospedagem. Mensagens de diagnóstico e de uploads deixam de presumir Termux.
- Novo iniciador privado `bin/start-termux.sh`, guia `docs/DEPLOY.md` e regressão `tests/runtime_147.php`, com cenários de falsificação de ambiente, raízes web e layouts de hospedagem.
- Nenhuma alteração nas rotas públicas, no esquema SQL 36, nos backups lógicos v11, ZIP de mídias v2, credenciais existentes ou na identidade visual. Falta validar instalação completa contra MariaDB real em Termux e hospedagem, além de navegar no Android.

## 1.0.46 — 01/11/2026
- Esquema SQL 36: índices novos `idx_public_featured(status,featured,published_at,id)` e `idx_public_popular(status,views,published_at,id)` para as ordens públicas. Migração idempotente consulta `SHOW INDEX` e registra revisão somente após sucesso; instalação nova já cria índices.
- Busca administrativa `LIKE` passa a escapar `%`, `_` e `!`, mantendo correspondência literal consistente com a busca pública. Sem troca para FULLTEXT: a semântica de trecho foi preservada.
- Ferramenta somente leitura `php tools/news_explain.php`: cinco padrões de SQL via `EXPLAIN`, sem escrever dados; índice efetivamente escolhido depende do MariaDB.
- Testes `tests/news_indexes_146.php` e integração isolada `tests/integration/news_indexes_mariadb_146.php` no workflow de CI. EXPLAIN/integração reais dependem da execução no banco de CI, não demonstrados no ambiente local.
- Backup lógico JSON v11, pacote de mídias v2, rotas, filtros, editor de três etapas e dados existentes preservados. Atualizações de tabelas grandes podem exigir janela de manutenção e espaço livre.

## 1.0.45 — 01/11/2026

- `app/news_queries.php`: consultas públicas de feed, destaque e mais lidas com projeção de colunas, sem carregar `body MEDIUMTEXT` nem relacionar usuários quando não exibidos. Página da notícia individual continua com dados completos.
- Busca de existência de publicações demonstrativas com `SELECT 1 ... LIMIT 1`, preservando o bloqueio de indexação e de anúncios quando houver exemplos.
- Desempates determinísticos no destaque e no ranking. Paginação pública e administrativa deixam de executar a busca das linhas quando `COUNT(*)` retorna zero.
- Painel valida página e pesquisa de modo estrito, sem conversão de arrays GET; mantém limites e filtros. Novo teste de regressão `tests/news_queries_145.php`, contrato de composição de v1.0.44 atualizado para as mudanças intencionais.
- Esquema SQL 35, backups v11/ZIP de mídia v2, rotas, CSS, formulários, editor e identidades preservados. Sem índice novo ou alegações de desempenho medido; análise `EXPLAIN` e carga real pendentes.

## 1.0.44 — 01/11/2026
- Refatoração da apresentação PHP sem mudança de endpoints: `public/admin.php` (de 271 para 126 linhas) e `public/index.php` (de 208 para 115 linhas) mantêm o fluxo de entrada, enquanto os layouts e visões passam a ficar em `app/admin_views/` e `app/public_views/`, fora do DocumentRoot.
- Login administrativo, página de saúde, cabeçalhos/rodapés e renderização de rotas separados. Criados 9 componentes de rotas administrativas e 8 componentes de rotas públicas, com dispatchers explícitos e sem `include` derivado de parâmetros do visitante.
- Testes estruturais existentes adaptados para ler a composição real dos entrypoints, não para exigir HTML inline nos arquivos `public/`. Teste `tests/refactor_144.php` verifica integridade da extração com hashes do fonte 1.0.43, presença das proteções CSRF/autenticação e localização privada dos templates.
- Saída HTML comparada com a v1.0.43 nas rotas estáticas de Privacidade, Termos, 404 e Biblioteca de Mídias, sem diferenças de bytes. Integração PHP/HTTP completa no MariaDB/Termux e teste de navegador Android permanecem pendentes.
- Sem mudança SQL (revisão 35), backup lógico v11, ZIP mídias v2, editor de três etapas, URLs e formulários existentes.

## 1.0.43 — 01/11/2026

- Refatoração do backup lógico para escrita progressiva por tabela, preservando formato v11, REPEATABLE READ e limites de tamanho e quantidade de linhas, reduzindo o pico de memória PHP durante a exportação.
- Geração de ZIP completo passa a usar temporário privado e publicação apenas após validação. ZIP gerado pelo endpoint de download é excluído após a transferência/encerramento da requisição; o backup lógico fica salvo para recuperação.
- Exclusão automática restrita a arquivos temporários reconhecidos e abandonados há pelo menos 24 horas; rotação existente dos diários/semanais inalterada. Pacotes ZIP antigos e backups manuais não são apagados automaticamente.
- Adicionados testes `tests/backup_143.php` e documentação `docs/TESTES_CI.md`. Sem mudança de esquema (revisão 35), do formato lógico (v11) ou do formato ZIP (v2).

## 1.0.42 — 01/11/2026
- Autenticação com limite por IP de 5 falhas / 15 minutos, independente de sessão PHP, arquivo privado com `flock` e sem IP/senhas em texto; bloqueio falha fechado quando armazenamento indisponível.
- Gravação de configurações agora usa serviço com validação de todos os valores antes de iniciar transação InnoDB, evitando salvamento parcial.
- Editor de notícias rastreia uploads inéditos (capa, galeria, anexos) e os elimina após rollback SQL confirmado. Exceções durante registro/conversão de imagem também limpam o arquivo parcial. Em falha ambígua no COMMIT, preserva arquivos e registra o evento sem dados sensíveis.
- Workflow MariaDB considera mudanças em `public/**` e `tools/**` e verifica sintaxe somente do JS consolidado (trechos-fonte do editor são parciais de uma IIFE); teste de branding acompanha novo serviço; nova regressão local `tests/refactor_142.php`.
- Sem alteração de esquema (rev. 35) nem de backup lógico v11 / pacote de mídia v2. Compatibilidade PHP 8.1+, MySQL/MariaDB e editor de três etapas mantida; teste real de HTTP/MariaDB/Android pendente.

## 1.0.41 — 01/11/2026
- Novo módulo administrativo **Resultados Eleitorais** (fase 1): cadastro de pleitos, cargos, turnos, municípios/UF e candidaturas, com controle de acesso de administrador e CSRF.
- Módulo opcional, inicialmente desativado; desativar não remove cadastros. Sem votos fictícios, publicação pública ou importação TSE nesta fase.
- Esquema revisão **35**: tabelas `elections` e `election_candidates` com FK e restrição de número por eleição; migração idempotente.
- Backup lógico **v11** inclui ambas as tabelas; restaura backups v1–v10 com tabelas eleitorais vazias e preserva ZIP de mídias v2. Tokens de sessão continuam fora do backup.
- Referências e arquitetura previstas para importação verificada TSE em futuras etapas, sem requisições a fontes externas nesta versão.
- Testes de regras, permissões, compatibilidade do backup e rotas. Integração real no MariaDB e Android ainda pendente.

## 1.0.40 — 01/11/2026
- Login administrativo com botão acessível para mostrar ou ocultar senha, sem armazenamento de senha pelo site.
- Checkbox opcional de sete dias, desmarcado por padrão. Token selector/validator aleatório, somente hash no banco, HttpOnly, SameSite, HTTPS ou localhost, revogação no logout e após troca de senha/desativação.
- Esquema revisão 34: tabela privada `admin_remember_tokens` com FK ON DELETE CASCADE. Backups v10/ZIP v2 inalterados e sem tokens em exportações.
- Testes de autenticação, integração e regressão; integração MariaDB real ainda requer execução no ambiente com driver.

## 1.0.39 — 31/10/2026
- Projeto e ZIP renomeados para **Meu Site**; o nome editorial continua configurável e o site já instalado mantém o valor salvo no banco.
- Corrigido bloqueio de instalação por `storage/backups/` ausente: marcadores `.gitkeep` e preparo de diretórios restrito à árvore do projeto, sem sobrescrever dados.
- Novo nome padrão de portal e banco em instalações novas; identificadores de backups, variáveis de ambiente e sessão antiga mantidos para compatibilidade.
- Diagnóstico de upload de 2 MB agora orienta reiniciar o PHP com limites suficientes no Termux (20M/24M), sem fingir que a aplicação pode alterar `php.ini`.
- Testes adicionais das pastas, proteção de upload, symlinks e retrocompatibilidade. Sem migração SQL; backup lógico v10 e mídias v2 preservados.

## 1.0.38 — 31/10/2026
- `app/bus_admin.php` virou fachada com controles de permissão e mapeamento explícito das dez ações POST. Importação oficial, rotas, partidas e visualizações foram separados em cinco módulos privados de `app/bus_admin/`.
- Telas de linhas e importação mantêm o HTML idêntico ao da 1.0.37 nos cenários de teste (SHA-256); rotas, formulários, dados, permissões e revisão humana de dados ANTT/DER-MG preservados.
- Migrações: marcador do esquema inválido ou revisão mais nova que a do código agora provoca erro explícito, em vez de converter valores indevidos em zero ou rebaixar o marcador de uma base mais recente. Revisão instalada permanece 33, sem novo DDL.
- Novas suítes `tests/bus_admin_138.php` e `tests/schema_safety_138.php`; backup lógico v10 e mídias v2 sem alteração. Testes reais em MariaDB e navegação Android continuam pendentes.

## 1.0.37 — 31/10/2026

- `news_admin_editor()` preservada; arquivo de visualização dividido em oito componentes sob `app/news_admin_view/`, por preparação, cabeçalho, etapas Básico/Texto/Foto, botões, revisões e scripts.
- Renderização da notícia nova e existente comparada byte a byte contra 1.0.36 usando PDO simulado; preservados nomes de campos, CSRF, permissões, SEO, uploads, histórico e três etapas.
- Testes legados agora inspecionam os parciais reais concatenados por ordem, não um arquivo PHP monolítico. Novo teste `tests/news_admin_view_137.php` e hash de referência de markup em `tools/news_editor_view.sha256`.
- Sem alterações em CSS/JS, banco, formatos de backup lógico v10 e mídias v2 ou versão de esquema 33. Integração com MariaDB/Android permanece pendente.

## 1.0.36 — 31/10/2026
- Instalador inicial com nome, frase, descrição SEO e cidade/região configuráveis, pré-visualização dinâmica e validação no servidor.
- Identidade aplicada às telas públicas e administrativas, títulos e metas de compartilhamento, transporte e rodapés, com edição posterior em Configurações.
- Rodapé com versão real do arquivo VERSION e crédito do desenvolvedor em todos os layouts; modal acessível para e-mail e telefone, sem alteração no painel.
- Mantidos banco/esquema revisão 33, backup v10 e pacote ZIP v2; sem migração SQL.
- Testes de validação e CSS modular recompilado.

## 1.0.35 — Fontes JS do editor por responsabilidades (30/10/2026)

- Refatoração de origem: `public/assets/js/news-editor.js` agora é montado a partir de oito arquivos em `public/assets/js/news-editor-modules/`.
- Preservados os bytes, ordem e SHA-256 do JavaScript executado na 1.0.34: nenhuma mudança de comportamento visual, formulários, três etapas, SEO ou autosave.
- Ferramenta `tools/build_news_editor.py` com modo `--check`; código pronto para produção no ZIP e sem novo script HTTP.
- Novos testes de composição e integridade `tests/news_editor_modules_135.js` e documentação `docs/EDITOR_JS_MODULOS.md`.
- Sem migração de banco, alteração de backups (lógico v10/mídias v2) ou revisão de esquema 33.
- Teste no navegador Android e MariaDB real permanece pendente.

## 1.0.33 — Verificação de backups e migrações (30/10/2026)

- Backup lógico v10 preservado; exportação interrompe de forma segura se o JSON ultrapassar 40 MiB ou qualquer tabela superar 100 mil linhas, usando os mesmos limites da importação. Sem publicação de arquivo parcial.
- Pacote ZIP de mídias v2 passa a registrar `db_sha256` para detectar adulteração/corrupção do JSON do banco. O importador continua aceitando pacotes v1/v2 antigos sem esse campo, mas valida o hash sempre que estiver presente.
- Importador rejeita arquivos não listados no manifesto, entradas duplicadas e arquivos ausentes antes de alterar o banco ou salvar mídias.
- Migrações centralizadas em `app/schema_migrations.php`, com revisão 33 registrada em `settings` após sucesso. O instalador também registra a revisão inicial; futuras alterações de esquema devem incrementar o marcador.
- Central de Saúde confere todas as tabelas esperadas e a revisão registrada do esquema.
- Testes novos de integridade do manifesto, compatibilidade, limite lógico e comportamento do registrador de migrações; regressão existente preservada.
- Pendente: testes de restauração em MariaDB e interação Android/Termux, pois o ambiente de validação não possui `pdo_mysql`, servidor MariaDB nem `ext-zip`.

## 1.0.32 - 2026-10-30
- Refatoração: `app/news_editor.php` virou fachada de compatibilidade para sete módulos em `app/news_editor/` (schema, blocks, format, import, library, media, revisions), mantendo assinaturas públicas e campos de banco.
- Segurança editorial: restauração de revisão não altera `is_demo` e nunca transforma notícia de demonstração em notícia real.
- Testes: adicionados testes de correspondência da API pública original e de preservação da marca fictícia durante restauração, sem MariaDB real.
- Sem migração SQL, alteração dos backups lógicos v10, pacote de mídias v2 ou etapas Básico/Texto/Foto.

## 1.0.31 — Fontes CSS modularizadas sem alteração visual (30/10/2026)

- O CSS foi separado em 15 módulos de origem sob `public/assets/css/modules/`, agrupando instalador, notícias, transporte, publicidade, editor, mídia, SEO e outras áreas.
- O arquivo `public/assets/css/style.css` continua sendo o único CSS servido ao navegador e mantém os mesmos **90.852 bytes** e SHA-256 da versão 1.0.30: `a71d0dd4ccefffbae4b94d67c7a926898d60cd11c6678931253d2298fac9073a`.
- Novo `tools/build_css.py` monta o arquivo na ordem original, com modo `--check` para detectar divergências sem modificá-lo; Termux não precisa executar o script para usar o portal.
- Novo `tests/css_modules_131.php` compara os bytes do CSS consolidado e o das fontes modulares e verifica as páginas que fazem o carregamento.
- Incluída documentação `docs/CSS_MODULOS.md`; nenhuma regra de estilo foi alterada, removida ou reordenada, nenhum script/rota/migração SQL foi modificado.
- Pendente: inspeção visual em Android e desktop. Backup lógico v10 e mídia v2 permanecem inalterados.

## 1.0.30 — Controladores administrativos por módulo (30/10/2026)

- Refatorado `public/admin.php` para separar APIs de mídia, downloads e ações POST em controladores privados `app/admin_controllers/`.
- Ações de notícias, editorias, configurações, usuários, publicidade, ônibus e backups passaram para arquivos independentes; mantidas as mesmas rotas `admin.php?action=...` e respostas antigas.
- Nova tabela de roteamento POST em código `post_routes.php`, com nomes de controladores explícitos; o nome do arquivo nunca é derivado diretamente da URL.
- Verificações de sessão, autorização, token CSRF e tratamento de erros permanecem antes/ao redor da execução dos controladores. Nenhuma mudança de esquema SQL ou backup lógico v10/mídias v2.
- Testes estruturais existentes passam a verificar os controladores corretos; novo teste `tests/admin_routes_130.php` confere registro, rejeição de ações desconhecidas e fronteiras de segurança.
- Pendente: teste de integração com sessão e MariaDB reais no Android/Termux. A separação de HTML do painel poderá ser feita em versão posterior.

## 1.0.29 — Biblioteca de Mídias: buscas concorrentes e uploads parciais (30/10/2026)

- Corrigido erro de referência de `searchBox`, `searchToggle`, `uploadName` e `uploading` ao abrir/usar a galeria da v1.0.28.
- Criado `public/assets/js/media-state.js` com coordenador de requisições (abort/geração) e fila de upload sequencial; módulos testados sem banco ou DOM real.
- Navegação rápida, pesquisa, troca de pasta e fechamento não aceitam resposta atrasada de listagem; resultados antigos não alteram conteúdo atual.
- Em falha parcial, preserva apenas arquivos sem confirmação de sucesso para retry; arquivos confirmados não são reenviados automaticamente.
- Corrigido enriquecimento visual duplo do campo de seleção de mídia; envio automático e botão manual permanecem.
- Novo teste Node `tests/media_state_129.js` cobre corridas de consultas, falha parcial, retry e bloqueio de envio concorrente.
- Sem migração SQL; backup lógico v10, pacote de mídia v2 e demais módulos preservados. Validação em navegador Android/MariaDB ainda pendente.

## 1.0.26 — Pesquisa e paginação de notícias (21/10/2026)

- Arquivos públicos de notícias e editorias agora usam consulta paginada de 12 itens, com contagem real, navegação de páginas acessível e filtros por palavras, editoria e período.
- Busca literal trata `%`, `_` e `!` como texto usando `LIKE ... ESCAPE '!'` com parâmetros PDO, e considera editorias secundárias; consulta limita colunas para reduzir RAM.
- Filtros persistem ao navegar; redirecionamento de categoria da querystring para URLs amigáveis e `RewriteRule [QSA]` preservam paginação e período; canonical de editoria acompanha a página.
- URLs públicas de busca ficam `noindex` e páginas de categoria com filtros temporais também, para reduzir duplicação no índice. Editor e central SEO continuam inalterados.
- Incluída suíte `tests/archive_126.php`. Sem migração de banco. Backup lógico v10, pacote de mídia v2, mídias e dados existentes intactos.

## 1.0.25 — Central de SEO editorial e testes de URLs (20/10/2026)

- Nova **Notícias → SEO**: revisão das últimas 40 notícias por situação, com diagnóstico de título, resumo, descrição, slug, texto/blocos, capa e texto alternativo; filtro por papel (redator só acessa as próprias notícias).
- Diagnóstico reativo na área recolhida **Básico → SEO e destaque**. Pontuação interna até 100, informativa, sem prometer ranking ou impedir salvar.
- Capa do artigo público passa a usar o texto alternativo da Biblioteca de Mídias, quando houver, com fallback da legenda existente; imagens não foram alteradas.
- Regras de auditoria com testes PHP/Node; novos testes HTTP reais no roteador PHP, incluindo 404 e recusas de caminhos codificados suspeitos. Proteção explícita do roteador contra `..`, barra invertida e codificação residual.
- Mantidos slugs manuais, histórico e HTTP 301, URLs canônicas HTTPS, URLs antigas, três etapas de edição e permissões. Sem migração SQL, backup lógico v10 e pacote de mídias v2 inalterados.
- **Pendente:** integração e redirecionamento de artigo publicado em MariaDB real, testes de Apache e comportamento visual no Android/Termux.

## 1.0.24 — Controle de URLs amigáveis e SEO (20/10/2026)

- Editor permite slug manual com prévia, normaliza acentos e barra nomes utilizados em matérias ativas ou em redirecionamentos históricos.
- Mudanças de slug criam redirecionamento permanente 301 para matérias publicadas; mudanças são transacionais com o salvamento do artigo. Links de matérias agendadas/rascunhos não são expostos.
- Formato opcional de URL limpa para notícias e categorias com roteador PHP de desenvolvimento e RewriteRule Apache; formato querystring mantém compatibilidade e segue padrão desativado.
- Nova tabela `article_slug_redirects` com migração incremental idempotente. Backups lógicos evoluídos **v9 → v10** com leitura dos formatos v1–v10, pacote ZIP de mídias v2 inalterado. Nunca restaurar um v10 em uma versão antiga do portal.
- Preservação de slugs antigos com mais de 120 caracteres. Ajuste de retorno à página de edição após erros de salvamento (inclusive conflitos de slug).
- Testes PHP de colisões e histórico, testes JS de normalização, regressão de suites e lint PHP/JS; implantação MariaDB e roteamento Android pendentes.

## 1.0.23 — Recuperação de rascunhos sem perda de seleção (20/10/2026)

- Restauração do autosave agora respeita grupos de checkboxes marcados e desmarcados e valores repetidos por posição; antes uma opção já desmarcada podia continuar marcada e campos repetidos podiam receber listas achatadas.
- Snapshot passa a excluir explicitamente ID da notícia, token CSRF e metadados de arquivos ainda não enviados. Recuperação não modifica os arquivos selecionados pelo navegador.
- Aviso de limitação no painel, validação de dados do rascunho e testes de comportamento do JavaScript + regressão PHP.
- Banco e APIs de autosave sem alterações, backup lógico v9 e pacote v2 preservados, editor com três etapas mantido.

## 1.0.22 — Confiabilidade de mídias na etapa Foto (20/10/2026)

- Corrigida perda de legendas e créditos de fotos/arquivos ao adicionar ou trocar arquivos em outro campo da prévia; uma nova seleção limpa apenas os próprios metadados.
- Otimização de fotos no navegador usa identificador de seleção para impedir substituição tardia dos arquivos atuais por tarefa anterior; processamento descartado não bloqueia salvamento.
- Erros de fotos permanecem associados ao campo onde ocorreram, mesmo após alterações em outros uploads.
- Adicionados testes comportamentais Node.js (`tests/editor_media_122.js`) e regressões PHP (`tests/editor_122.php`); atualizados README, AGENTS, guia e relatório de validação.
- Sem migração SQL, sem alterações de APIs de upload, com backup lógico v9 e pacote de mídias v2 inalterados.

## 1.0.21 — Segurança e confiabilidade do backup completo (20/10/2026)

- Corrigida incompatibilidade entre ZIP de exportação (mídias até 300 MiB) e importação antiga (150 MiB): a importação agora aceita até 350 MiB totais, incluindo banco/manifesto, mantendo limite de 300 MiB para mídias descompactadas.
- Restaurador de mídia usa streaming em blocos de 64 KiB com verificação SHA-256 incremental, sem guardar todas as fotos em memória.
- Mídias novas são preparadas em arquivos temporários e validadas antes da cópia preventiva e da transação de restauração; conflitos preservam mídia existente, e falha na transação provoca limpeza tentativa dos arquivos novos. Operações entre disco e banco não são uma transação única.
- Exportação verifica o caminho real dos arquivos para impedir inclusão de symlinks fora de `uploads/` ou `storage/media/`; limite explícito de 3000 mídias por pacote e verificação de falhas de adição ao ZIP.
- Atualizados README, manual de backup, regra de versionamento, informações do painel, testes e relatório de linhas.
- **Sem migração SQL**, backup lógico continua **v9**, pacote de mídia **v2**, compatibilidade de restauração v1–v9 preservada no parser. Testes locais não substituem um ciclo de restauração no MariaDB real.

## 1.0.20 — Notícias em três etapas, sem tela de revisão (20/10/2026)
- Novo fluxo padrão para criar e editar notícia: 1. Básico → 2. Texto → 3. Foto, com um cartão de cada vez.
- Removida a quarta etapa “Confira e salve” e a alternância inicial para página contínua. O botão Salvar notícia fica na última etapa.
- SEO automático permanece no salvamento; ajustes manuais e opção de destaque agora estão recolhidos em Básico, sem criar uma tela adicional.
- Navegação por etapas com progresso, validação de manchete/categoria e presença de conteúdo antes de avançar. Mantidos editor visual, blocos, biblioteca de mídia, galerias e anexos.
- Sem migração SQL. Compatibilidade com backup lógico v9 e pacote de mídia v2. Testes estruturais/regressão; testes visuais e MariaDB no Android ainda pendentes.

## 1.0.19 — Editor visual e responsividade (20/10/2026)
- Editor em página contínua por padrão tanto em Nova notícia como em Editar, com assistente opcional.
- Área de texto com formatação visual sincronizada com texto seguro, edição em modo simples e prévia.
- Botões Mídias, Limpar e Galeria em uma linha. Removida inserção automática de atalhos duplicados; upload direto e documentos ficam numa opção avançada.
- Arquivos com seletor visual consistente no painel e no instalador. Capa atual exibida compacta.
- Listagem de notícias em cartões responsivos no celular, sem exigir arraste horizontal.
- Sem alteração SQL e sem troca do backup v9; testes estruturais e regressão executados. MariaDB e Android reais pendentes.

## 1.0.18 — Biblioteca de Mídias (20/10/2026)
- Biblioteca central com navegação ano/mês, busca, seleção na notícia e publicidade, upload, downloads e lixeira com verificações de referências.
- Imagens novas em public/uploads/AAAA/MM, miniaturas e otimização progressiva WebP quando GD disponível. Fotos legadas preservadas.
- Backup lógico v9 com tabela media_library, pacote ZIP v2 recursivo e leitura de backups antigos v1–v8.
- Relatório completo de arquivos e linhas em docs/AUDITORIA_176.md e CSV externo.
- Sem mover nem apagar imagens de instalações existentes. Testes MariaDB reais ainda pendentes.

## 1.0.17 - Upload de fotos no editor (2026-10-19)
- Otimização opcional/automática no navegador para capa e galeria com fotos grandes: conversão para JPG leve, tamanho/alvo conservador para PHP padrão 2M, proteção contra envio antes da conclusão, proporção preservada.
- Mensagens de erro discriminam limite interno da capa (4 MB), limite de upload do PHP (geralmente 2M), post_max_size, falha parcial ou falha no armazenamento temporário.
- Limites de PHP visíveis no cadastro; testes isolados de diagnóstico e regressão sem modificar banco ou backup v8.
- Fotos recriadas artificialmente para demonstração não equivalem a registros fotográficos de fatos reais.

## 1.0.16 - Correção de Warning no painel Métricas (2026-10-19)

- Corrigida leitura de `$_GET['days']` sem parâmetro na rota `/admin.php?action=analytics`, que emitia `Undefined array key "days"`.
- Novo parser isolado para 7/30/90 dias, com padrão 30 e descarte de entradas inválidas ou não escalares.
- Testes de regressão do filtro e verificação do uso do parser pelo controlador; sem alteração do banco, modelos de dados, painel público ou formato de backup v8.
- Sinalização clara de que esse bug não requer reinicializar nem reinstalar MariaDB.

## 1.0.15 - Editor 2.0 e biblioteca de fotos (2026-10-19)

- Novo Modo rápido na criação de notícias: dados, texto e capa no mesmo formulário, sem exigir navegação entre quatro etapas. O assistente completo permanece disponível.
- Barra de formatação editorial restrita para texto simples: negrito, itálico, subtítulo e listas, com prévia HTML escapada; o conteúdo continua editável em texto e HTML arbitrário não é executado.
- Biblioteca de imagens locais já vinculadas a notícias ou galerias: reutilização na capa e na galeria sem duplicar arquivos; preserva crédito e legenda quando disponíveis.
- Validação de arquivo real no diretório de uploads, tipo MIME permitido, sem caminhos externos; vínculos compartilhados não apagam arquivos ao remover da notícia.
- Versão e documentação sincronizadas. Sem migração de tabelas; backup v8 permanece compatível.
- Testes: sintaxe PHP, JS, testes isolados de biblioteca e HTML escapado, regressão do projeto e integridade ZIP. MariaDB real e inspeção de celular pendentes.

## 1.0.14 - Estabilidade, backups e Central de Saúde (2026-10-19)

- Menu administrativo **Saúde do sistema**: banco, tabelas, PHP, gravação, espaço, backups, SMTP e GeoIP.
- Registros resumidos de falhas fatais e operações internas, sem mensagens, IP, credenciais nem conteúdo pessoal; rotação local.
- Verificação manual e não destrutiva do backup mais recente (JSON/GZIP, esquema e SHA-256).
- Backups gravados atomicamente por arquivo temporário, ordenados por data real; script CLI valida antes da retenção.
- Erros internos PDO no painel deixam de exibir mensagens técnicas. Em caso de falha de migração, a Central de Saúde pode continuar acessível.
- Sem alterações no esquema SQL ou no formato de backup v8. Testes de integração MariaDB no Termux continuam pendentes.

## 1.0.13 - Fluxo editorial e estabilidade (2026-10-19)

- Lista de notícias no painel ganhou busca por título/resumo, situação (todas, rascunhos, publicadas, agendadas) e paginação de 20 registros, respeitando permissões de redatores.
- Permite duplicar uma notícia como rascunho mediante CSRF e autorização; copia textos, categorias e blocos, conserva a marca de demonstração; não duplica galerias e anexos e não publica automaticamente.
- Edição de manchete preserva o `slug` anterior, evitando quebrar URLs públicas compartilhadas, links de busca e SEO.
- Salvamento automático do editor só considera um rascunho salvo depois de resposta JSON confirmada; falhas de rede voltam a ser tentadas. Impede requisições simultâneas de autosave.
- Estilos responsivos para filtros de administração. Sem alteração de esquema nem do backup v8.
- Testes isolados de filtros/slug/fluxo e todos os testes de regressão PHP/JavaScript aprovados; gravação integrada MariaDB e teste físico Android permanecem pendentes.

## 1.0.12 - Editor simplificado e guia (2026-10-19)
- Formulário de notícias em quatro cartões mais limpos: Básico, Texto, Foto e Publicar.
- Informações avançadas (fontes, mais categorias, publicação agendada, blocos, anexos e SEO manual) recolhidas por padrão. Edições com blocos anteriores os mantêm visíveis.
- Campo de texto principal visível; compatibilidade com notícias legadas e blocos expansíveis preservada.
- Guia de preenchimento em PDF acessível no editor, arquivo Markdown em docs/ e download independente.
- Botão opcional para acrescentar 3 matérias didáticas fictícias (acidente, evento, empregos), pré-backup, idempotente e sem alterar matérias próprias.
- Exemplos continuam identificados como fictícios e não indexáveis mesmo após edição.
- Banco e formato de backup v8 inalterados.

## 1.0.11 - Métricas próprias (2026-10-19)
- Menu **Métricas** para administradores com painel de 7/30/90 dias, visitas humanas, visitantes diários aproximados, cliques, origens, referenciadores, bots, dispositivos, países e regiões quando houver GeoLite2 instalado.
- Eventos no MySQL, HMAC diário sem IP gravado, limpeza de registros após 90 dias, respeito a GPC/DNT e opção de não participação na Política de Privacidade.
- Rastreio de cliques first-party com sendBeacon e defesa básica contra spam; bots classificados pelo User-Agent (heurística, não verificação oficial).
- Localização offline opcional, sem envio de IP a serviços externos. Dependências/documentação opcionais para GeoLite2.
- Backup v8 inclui analytics_events e mantém leitura dos backups v1–v7. Chave privada storage/analytics.key nunca vai no ZIP do código.
- Preservados layout, editor inteligente, transportes, publicidade, instalação e demais recursos da 1.0.10.

## 1.0.10 (19/10/2026)
- Editor de blocos, mídias, SEO automático e backup v7.

## 1.0.9 · 2026-10-18
- Publicidade gerenciável: seis posições, ativação global/por espaço, anúncios locais com upload seguro, empresa, datas, prioridade e contagem básica de cliques.
- Google AdSense manual integrado com ID de editor/bloco e carregamento apenas após escolha explícita do visitante; consentimento simples no Brasil, sem substituir CMP certificada em regiões onde exigida.
- Cadastro por painel restrito a administrador. Redes externas futuras requerem adaptador específico, sem injeção arbitrária de JavaScript no painel.
- Backups v6 incluem anúncios e configurações; importação v1–v5 mantida. Padrão totalmente desligado.
- Ajustada Política de Privacidade e documentação de anúncios/ads.txt.
- Testes unitários e lint local; homologação em MariaDB e inspeção mobile pendentes.

## 1.0.7 - Cadastro guiado de ônibus e partidas locais (2026-10-18)

- Cadastro manual de horários redesenhado para assistente em cartões: origem e hora, cidades/paradas sucessivas com horário previsto, empresa, tarifa do percurso completo e dias de circulação. Uma etapa por vez, botões Voltar/Avançar e revisão antes de salvar.
- Suporta paradas após a meia-noite com dia de viagem explícito; não inventa passagem quando o horário é desconhecido. Ao finalizar, cria linha, paradas e primeira partida em transação InnoDB, sem salvar percursos incompletos.
- Edição de trajetos/horários no mesmo assistente, além de lista compacta para alterar, pausar ou excluir saídas. Uma mudança nas paradas de uma linha existente afeta todas as suas partidas e deixa fontes oficiais como linha fixa.
- Página Ônibus abre por padrão os próximos ônibus saindo de Iguatama (cidade configurada), com destinos variados, dia Hoje/Amanhã/Em N dias, hora local e contador regressivo. Origem e destino continuam pesquisáveis.
- Navegação inferior móvel substitui Mais por Ônibus; o endereço antigo `?p=mais` redireciona para a consulta. Engrenagem do rodapé permanece para administração.
- Migração aditiva para `fare_amount` em `bus_routes`; preço exibido como tarifa do percurso integral, quando informado. Backup lógico v5, restauração compatível com v1–v4; fotos continuam fora do backup SQL/JSON.
- Verificações locais PHP, JavaScript e testes isolados de cronologia/virada de dia/backup. MariaDB real e UI em telefone ainda exigem homologação.

## 1.0.6 - Integração DER-MG e ANTT (2026-10-18)

- Tela administrativa para carregar CSV/TXT do DER-MG e ANTT, revisão de pendências e aprovação individual.
- Download direto do CSV ANTT de setembro/2026 com HTTPS e limite de tamanho; demais edições via upload oficial.
- Linhas oficiais com modo automático (revisão) ou fixo (não sobrescrever). Todas as linhas manuais são fixas.
- Horários de chegada não presentes na fonte permanecem desconhecidos, sem inventar deslocamentos.
- Histórico preservado; backup v4 cobre fila de revisão, mantendo leitura de v1/v2/v3.
- Migração aditiva de tabelas e campos.

## 1.0.4 · 2026-10-18
- Painel simplificado: Visão geral, Notícias, Usuários e Configurações. Gerenciamento editorial de Notícias com abas internas Todas, Nova notícia, Categorias, Nova categoria, Autores e Fontes. Ícone Ver portal junto de Sair.
- Perfis editoriais de autores e catálogo de fontes reutilizáveis. Matérias podem indicar assinatura, fonte cadastrada, SEO de título e descrição; mantém legendas e fotos.
- Sistema de usuários com papéis Administrador, Editor e Redator, autenticação existente reforçada por checagem de conta ativa e permissões no servidor; bloqueia exclusão do último administrador ativo e restringe redatores aos próprios rascunhos.
- Configurações de SEO: modelos de título, descrição geral, domínio HTTPS para canonical, Open Graph, Twitter card, JSON-LD NewsArticle, controle de indexação, sitemap XML. Indexação desativada inicialmente e notícias demonstrativas nunca indexadas.
- Migração aditiva e compatível de usuários e artigos, tabelas author_profiles e editorial_sources. Backups v2 incluem novos dados e restauração aceita backups v1.
- Tema público e instalador mantidos. Testes sintáticos e isolados; MariaDB real e interface no dispositivo continuam pendentes.

## 1.0.3 (2026-10-18)
- Acervo de 100 resumos originais de referência com fontes, dez em cada uma de dez categorias.
- Menu Geral e seis editorias em destaque no topo.
- Imagens ilustrativas com novo enquadramento, legendas e créditos; nenhum recorte estreito do mockup.
- Migração aditiva dos campos image_caption, image_credit, source_name e source_url.
- Importação de amostras em instalações existentes com backup prévio e proteção por senha.

# Histórico do IguaNews

## 1.0.2 · 2026-10-18

- Instalador modernizado sem alterar a home: cartões expansíveis e responsivos para **criação automática** ou conexão manual com MySQL/MariaDB.
- Provisionamento local automático: cria base **nova** (ou reutiliza uma **vazia**, se autorizado), usuário exclusivo aleatório com senha forte e permissões restritas somente à nova base. Não guarda a credencial administrativa no arquivo de configuração nem concede privilégios globais.
- A criação automática requer MariaDB iniciado, conta com privilégios `CREATE DATABASE`, `CREATE USER` e `GRANT`, e acesso pelo navegador no mesmo dispositivo (`127.0.0.1`). Hospedagens compartilhadas continuam com configuração manual.
- Terceira etapa permite **instalação nova** ou **importação de backup IguaNews** `.json`/`.json.gz` em banco vazio. Importação preserva usuários/senhas antigas, notícias, categorias e configurações; arquivos `public/uploads` são copiados separadamente.
- Mantidas barreiras contra sobrescrever bases com conteúdo; importação aceita apenas formato conhecido com tamanho limitado, sem executar SQL arbitrário.
- Novo guia `docs/MIGRACAO.md`, verificações de limite de upload e testes unitários do provisionamento SQL. Sem mudanças nas tabelas existentes.
- Necessário validar a criação automática e o fluxo completo com um MariaDB real no Termux; testes locais não substituem esse teste.

## 1.0.1 · 2026-10-18

- Novo assistente de instalação prévia em **três etapas**: requisitos do ambiente, teste de conexão ao banco e cadastro do administrador.
- Diagnóstico individual de PHP, PDO, pdo_mysql, Fileinfo, JSON, sessões e gravação em storage, backups e uploads.
- Avisos não bloqueantes para compressão GZIP e funções de texto UTF-8.
- Mensagens específicas para MariaDB/MySQL inacessível (2002/2003), usuário/senha rejeitados (1045), permissão insuficiente (1044), banco inexistente (1049) e hostname incorreto (2005), incluindo comandos úteis para o Termux.
- Teste de conexão sem alterar dados, identificação de bancos com tabelas ou registros existentes e prevenção de sobrescrita acidental.
- Armazenamento temporário das credenciais testadas apenas na sessão do instalador (expira em 20 min); senha não volta ao HTML do formulário.
- Instalador trava concorrência com flock, mantém a marca e o visual público da versão anterior.
- Novo teste isolado em tests/setup_diagnostics.php; teste com MariaDB real continua pendente.

## 1.0.0 · 2026-10-18

- Portal responsivo com design inspirado no mockup aprovado e marca IguaNews.
- Página inicial, pesquisa, editorias, artigos e mais lidas.
- Instalador inicial guiado em PHP + MySQL/MariaDB.
- Painel com login, estatísticas, notícias, fotos, editorias e configurações.
- Backup manual, restauração protegida e script de backup automático com retenção.
- Conteúdo demonstrativo explicitamente fictício.
- Documentação de implantação no Termux e em hospedagem PHP convencional.

## 1.0.5 · Horários de ônibus locais
- Módulo público de consulta por origem e destino, com próxima partida, contagem regressiva e aviso quando não houver horários hoje.
- Cadastro administrativo de trajetos em paradas sequenciais, horários e dias da semana; controle de ativação/exclusão de linhas e horários.
- Navegação móvel **Mais → Horários de ônibus**; acesso administrativo por engrenagem discreta no rodapé, preservando login seguro.
- Migração SQL aditiva com `bus_routes`, `bus_stops` e `bus_departures`; backup lógico v3 inclui o módulo e mantém leitura v1/v2.
- Sem horários fictícios nem dependência de API de transporte; chegadas são estimativas cadastrais.

## 1.0.8 | 18/10/2026
- Buscador de cidades editável e com autocompletar a partir de municípios do IBGE (via cache privado, com retorno ao cadastro local em falhas), incluindo destinos ainda sem linhas cadastradas.
- Cartões de ônibus mostram duração derivada de horários conhecidos; sem tempo previsto, informam explicitamente ausência da duração.
- Importação DER-MG aceita TXT de quadro de horários separado por tabulação, ponto e vírgula, CSV ou campos com espaçamento fixo, tolera texto antes do cabeçalho, trajeto separado por barra, horário HHhMM, identifica limites de upload do PHP e explica registros ignorados.
- Cabeçalho de Ônibus no painel reorganizado: apresentação no topo e botões em linha inferior; cartões, tabelas e espaçamento lateral adequados ao celular.
- Rodapé reestruturado com links institucionais, GitHub, portfólio e engrenagem discreta de administração alinhada à direita.
- Páginas de Política de Privacidade, Termos de Uso, Contato e Anuncie, incluindo formulário com validação, CSRF, antispam, limite de envios e entrega SMTP via PHPMailer após configuração da hospedagem, sem endereço de e-mail exposto ao visitante.
- Mantidos esquema do banco, assistente, backups v1–v5, login e proteção das linhas fixas. Sem migração de banco nesta atualização.
