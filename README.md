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

- Validação do link institucional e rodapé sem contatos pessoais; schema preservado.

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

## 1.0.168 — Aparência pública (2026-11-30)

- Temas claro, escuro e automático, preferência local do visitante e rodapé compacto. Administração e schema 39 preservados.
- Homologação visual e MariaDB pendentes.

## 1.0.167 — Páginas internas (2026-11-30)

- Editorias e pesquisa com filtros responsivos, cartões compactos, paginação acessível e estados vazios; transporte com horários legíveis e cartões compactos. Schema 39 preservado.
- Validação visual no navegador e em produção pendente.

## 1.0.166 — Redesign da página inicial (2026-11-30)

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

> **1.0.154 (2026-11-17):** ações compactas nas matérias, cadastro de autor no editor, Economia entre as categorias iniciais e atalho para voltar ao topo nas páginas públicas. Veja [os detalhes](docs/EXPERIENCIA_EDITORIAL_154.md).

> **1.0.153 (2026-11-14):** corrigido o erro `ERR_UPLOAD_FILE_CHANGED` ao publicar notícia com fotos, ZIP ou anexos: os arquivos escolhidos agora são copiados para a memória do navegador na seleção, sem depender do arquivo original no aparelho até o envio. Sem alteração de schema 37 ou backup v12.

> **1.0.152 (2026-11-14):** corrigido o clique nas notícias quando as URLs amigáveis estão ativas e o servidor entrega tudo ao `index.php` (por exemplo `php -S ... -t public` do Termux sem `router.php`): `/noticia/slug` abria a página inicial. Sem alteração de schema 37 ou backup v12.

> **1.0.151 (2026-11-13):** correção das notícias que não abriam ao clicar quando "Usar URLs amigáveis" está ativo em servidor Nginx: novo `deploy/aws/nginx-friendly-urls.conf` com as regras equivalentes ao `.htaccess`. Sem alteração de código PHP, schema 37 ou backup v12.

> **1.0.150 (2026-11-10):** leitura das matérias mais confortável no celular, tempo estimado de leitura e até três notícias relacionadas da mesma editoria. Nenhuma alteração do ADM, banco, ônibus ou AWS. Consulte `docs/LEITURA_NOTICIAS_150.md`.

> **1.0.149 (2026-11-10):** corrigida regressão da busca automática que ocultava notícias/editorias em sites com URLs amigáveis habilitadas; o painel preserva links legados, ônibus e rejeita endereços externos. Consulte `docs/CORRECAO_BUSCA_149.md`.

> **1.0.148 (2026-11-10):** melhorias focadas no site público: compartilhamento das matérias, navegação por teclado e prioridade de carregamento das imagens principais, sem modificar o ADM, banco ou configuração de servidor. Consulte `docs/EXPERIENCIA_PUBLICA_148.md`.

> **1.0.147 (2026-11-10):** painel de sugestões da busca redesenhado com linhas compactas, ícones, texto destacado, rolagem interna e altura adaptativa para teclado Android. Continua sendo uma pesquisa progressiva com envio GET tradicional; sem alterações no banco. Consulte `docs/BUSCA_UI_147.md`.

> **1.0.146 (2026-11-10):** card de ônibus da home reduzido a uma única próxima partida com hora, destino, dia e contagem regressiva. Removidos subtítulos, empresa/ponto e aviso longo; quadro completo mantido. Sem mudanças de banco. Consulte `docs/HOME_ONIBUS_COMPACTO_146.md`.

> **1.0.145 (2026-11-10):** faixa de categorias removida da home e substituída pelo card de próximas saídas programadas de ônibus. Pesquisa superior com sugestões automáticas de notícias, editorias e trechos cadastrados. Sem migração do banco. Consulte `docs/HOME_BUSCA_ONIBUS_145.md`.

> **1.0.144 (2026-11-10):** vistoria do atualizador ajustada à substituição atômica: arquivos do código somente leitura não impedem atualização quando seus diretórios são graváveis pela conta de instalação. Caso a pasta esteja protegida, é preciso corrigir permissões no servidor ou configurar o worker na VPS. Consulte `docs/PERMISSOES_CODIGO_144.md`.

> **1.0.143 (histórico):** Editor com Gemini identificável, controles responsivos e seletor de publicação junto ao botão de finalizar.

# Meu Site — Portal Iguatama Online

**Versão atual do código-fonte: 1.0.162** · PHP 8.1+ · MySQL/MariaDB · schema 39.

Portal de notícias locais com editor, categorias, autores/fontes, mídias, horários de ônibus, eleições, publicidade, métricas e administração com segurança, backups e atualizador de código. O sistema publicado pode estar numa versão anterior até o administrador instalar o pacote na hospedagem.

## Estrutura

- `public/`: arquivos públicos PHP, CSS, JS e recursos; a raiz web deve apontar aqui (ou equivalente configurado conforme [DEPLOY](docs/DEPLOY.md)).
- `app/`: lógica de aplicação, autorização, templates, schema e módulos.
- `storage/`: dados privados em produção (configuração, logs, backups e credenciais); no fonte somente arquivos vazios `.gitkeep`.
- `bin/`: rotinas CLI, como agendamento de backup do **banco**.
- `tools/`: geradores de CSS/editor, pacotes e auditoria.
- `tests/`: regressões e fixture de ZIP deliberadamente inválido.
- `.github/workflows/integration-mariadb.yml`: integração com MariaDB e PHP zip no CI.

**Identidade do projeto:** exclusivamente web/PHP, repositório `drilemoz/Meu-Site`; não incluir arquivos Android, Uai Cortes, Kotlin, Gradle ou APK. `github-manager.json` e `app_identity.json` acompanham `VERSION`.

## Versão 1.0.143 — Editor e publicação claros no celular

- Identificados os botões Gemini que apareciam vazios: o gradiente foi restringido ao símbolo, deixando os rótulos visíveis no título, resumo e SEO. As cinco ações SEO são distribuídas em três colunas para evitar cortes.
- "Escolher da biblioteca" deixa de ser espremido em um terço da largura; o passo Fotos organiza os dois botões responsivamente.
- A etapa Revisão usa lista estilizada **Publicar agora / Rascunho / Agendar** e o botão de conclusão ao lado. "Publicar agora" é o padrão apenas para quem possui permissão; agendamentos existentes e ACL são preservados. Autossalvamento não publica.
- Leia [Editor 1.0.143](docs/EDITOR_UI_143.md) para regras, testes e limitações. Nenhuma migração SQL.

## Versão 1.0.142 — Instalação automatizada de VPS

- O ZIP **de código-fonte completo** incorpora `deploy/aws/install.sh` e `deploy/aws/nginx_upstream.py`. Depois de instalar/restaurar o portal e realizar backups, executar `sudo bash deploy/aws/install.sh` por SSH para configurar conta de deploy, diretórios seguros, pool PHP-FPM exclusivo, vhost Nginx e timer systemd.
- `--check` inspeciona sem alterar. O instalador recusa vhost compartilhado, recursos ausentes e atualização pendente; só habilita o timer depois do diagnóstico do worker e verificação de permissões. Não altera SQL, mídias, DNS ou HTTPS, nem toca no site de testes.
- Não há migração de esquema. A instalação normal pela interface/GitHub **não inclui arquivos de infraestrutura**. Manual e limitações em [Instalador VPS 1.0.142](docs/INSTALADOR_VPS_142.md).

## Versão 1.0.141 — Fotos, SEO e diagnóstico de falhas

- Ferramentas → Diagnóstico de erros (sem segredos), PHP, mídia, Gemini, logs sanitizados e código de falhas JS.
- Biblioteca única para escolher capa e várias imagens; carregamento com timeout, erros visíveis e reenvio sob controle.
- Gemini IA com botão identificado, timeout/cancelamento e testes de configuração acessíveis em Integrações; diagnóstico SEO funcional.
- Rascunho, Publicar e Agendar no início da revisão em uma linha.
- Leia [a documentação técnica](docs/DIAGNOSTICO_ERROS_141.md) para comportamento, limites e testes pendentes.

## Versão 1.0.140 — Métricas de audiência mais confiáveis

O painel **Métricas** agora separa visualizações em **público provável**, **robôs declarados por User-Agent** e **acessos suspeitos** (ferramentas HTTP, navegadores automatizados e rajadas). Traz comparação horária/diária, proporção de tráfego, filtros dos relatórios por grupo, origens, páginas, campanhas, agentes e indicadores de interação por cliques. Nenhuma categoria prova identidade humana ou legitimidade do crawler. Novos eventos recebem horário do PHP em Brasília para evitar divergências entre PHP-FPM e MariaDB na EC2; dados antigos permanecem intactos. Não há DDL nem alteração de backup: schema 37 e backup lógico v12 são preservados. Ver [Métricas](docs/METRICAS.md).

## Versão 1.0.137 — Correção do painel em branco e menu administrativo

**Falha reproduzida na 1.0.136:** `public/admin.php` chamava a rota `server_info`, mas não carregava `app/server_info.php`. O erro fatal interrompia a resposta logo após o cabeçalho, antes de carregar o JavaScript do menu. A atualização registra a dependência corretamente, antecipa `admin-ui.js` para o `<head>` com `defer` e protege as visualizações de Informações do Servidor e Diagnóstico de DNS contra erros inesperados, exibindo mensagem genérica e registrando a exceção nos logs privados. O diagnóstico de armazenamento também tolera funções de disco desabilitadas pela hospedagem. Nenhuma mudança de banco ou DNS. Veja [Correção do painel 1.0.137](docs/CORRECAO_PAINEL_137.md).

## Versão 1.0.136 — Diagnóstico automático de DNS

**Ferramentas → Diagnóstico de DNS:** identifica o domínio configurado em Geral e SEO, consulta A, AAAA, CNAME e NS pelo DNS do PHP e compara com Google DNS e Cloudflare por DNS-over-HTTPS quando houver cURL/TLS e saída HTTPS disponíveis. Mostra `www` e domínio raiz, resultados divergentes, ausência real versus erro de consulta, e permite atualizar a página. Consulta sob demanda ao abrir, sem cron, histórico ou alertas em segundo plano. Não mede o IP de origem quando há proxy/CDN. Sem chaves de API, tabelas novas ou edição de DNS. Veja [Guia de DNS](docs/DNS_DIAGNOSTICO_136.md).

## Versão 1.0.135 — Correção do CI de provisionamento MySQL local

O workflow 47 falhou apenas no teste de provisionamento: ao conectar pelo runner GitHub Actions à porta publicada de um MariaDB Docker, o serviço viu o IP do gateway `172.18.0.1`, não o `localhost` permitido ao usuário exclusivo. Agora **somente esse teste** executa no namespace de rede do serviço MariaDB com `nsenter`, para usar realmente `127.0.0.1`; o teste também valida `SELECT USER()` para impedir falsas aprovações. Não se alteram privilégios, autenticação ou banco de produção. O teste do atualizador continua após o provisionamento e a Release segue condicionada a todos os testes passarem. Ver [Correção CI MariaDB 1.0.135](docs/CI_MARIADB_LOCAL_135.md).

## Versão 1.0.134 — Galeria de fotos mais prática nas notícias

Nas matérias com imagens vinculadas, a galeria pública ganhou miniaturas responsivas, contador, legendas e crédito dos autores. Toque em uma imagem para abrir a versão integral em um visualizador dentro do site, com setas, gesto de deslizar, teclado, botão Fechar e acesso à imagem original. Os links continuam funcionais sem JavaScript; imagens grandes só são solicitadas na abertura da visualização. Não altera o banco nem o cadastro de imagens. Ver [Galeria pública](docs/GALERIA_PUBLICA_134.md).

## Versão 1.0.133 — Instalador guiado e acessível no celular

O instalador agora separa **Requisitos → Tipo de instalação → Banco de dados → Concluir**. O botão Avançar dos requisitos aparece no topo e no rodapé somente quando os critérios obrigatórios passam. Formulários MySQL, criação de portal e migração recebem campos progressivos e revisão final, preservando formulários sem JavaScript e validação no servidor. Todas as senhas podem ser mostradas/ocultadas; a senha nova do administrador tem confirmação, indicação de caracteres restantes e força estimada. Consulte [o guia do wizard](docs/INSTALADOR_WIZARD_133.md).

## Versão 1.0.132 — Proteção e diagnóstico da instalação MySQL

- Antes de aceitar qualquer senha ou operação de instalação, `/setup.php` exige a **chave privada de instalação** localizada em `storage/.setup-access.key`. Na instalação limpa, gerar uma chave via `php bin/setup-access.php` (terminal, na raiz do projeto) ou criar manualmente o arquivo privado com 48 caracteres hexadecimais aleatórios. Na migração, o ZIP portátil contém uma chave nova: consulte o arquivo dentro do pacote **na nova hospedagem**. Nunca publicar a chave no domínio.
- No modo simples de criação de banco, diferenciar credenciais autorizadas a criar banco da conta do aplicativo. Se a mesma conta privilegiada for necessária, o instalador exige aceitação explícita da reutilização. A conta de criação **não** é salva caso uma conta separada seja informada.
- O provisionamento dedicado registra imediatamente cada etapa bem-sucedida (`CREATE DATABASE`, `CREATE USER`, `GRANT`) e explica criação parcial sem executar DROP automático. Em banco completamente vazio, a instalação faz um teste reversível de `CREATE/INSERT/SELECT/UPDATE/DELETE/ALTER/INDEX/DROP` antes de criar tabelas definitivas.
- Conexão remota pode usar TLS autenticado por certificado de CA privado `storage/mysql-ca.pem`, com verificação de certificado; sem TLS em host remoto, exige confirmação explícita de que a conexão ocorre em rede privada confiável. O portal preserva a configuração TLS nas conexões posteriores. O certificado CA não viaja no backup portátil e deve ser reconfigurado na nova hospedagem.
- Teste de regressão `tests/installer_hardening_232.php` e teste MariaDB real ampliado no CI (pendente de execução nesse ambiente). Nenhuma migração do schema 37, formato do backup v12 ou mudança na hospedagem atual. Veja [Instalador seguro](docs/INSTALADOR_SEGURO_132.md).

## Versão 1.0.131 — Criar o banco no instalador (hospedagem ou VPS)

- A etapa 2 de `public/setup.php` oferece **Criar banco automaticamente** com usuário MySQL que já tenha `CREATE DATABASE`. Cria somente um banco **novo**, sem alterar ou remover bancos existentes; depois testa a conexão com a mesma conta.
- Em VPS com MySQL local e conta administrativa autorizada, o modo avançado **Criar banco e usuário exclusivo** gera credenciais aleatórias da aplicação e concede permissões apenas à base nova. Não aceita servidor MySQL remoto nesse modo.
- **Conectar a banco existente** e o fluxo Termux continuam disponíveis. Em hospedagem pública, as credenciais são recebidas somente via HTTPS; credenciais do administrador MySQL não são persistidas. A criação do banco pode ser bloqueada pelo provedor.
- A migração portátil da 1.0.129 permanece com validação de banco vazio e autenticação do administrador antigo. Testes em `tests/installer_create_231.php` e um ensaio real de banco novo no CI MariaDB. Sem alteração do schema 37 ou do backup v12.
- Detalhes e limitações: [Criação de banco no instalador](docs/CRIACAO_BANCO_INSTALADOR.md).

## Versão 1.0.130 — Backups e recuperação em páginas separadas

- **Configurações → Backups e migração** contém banco, ZIP completo e pacote portátil, além de indicador de quantidade/espaço, últimas 5 cópias, navegação completa e ajuda contextual (`?`) com textos longos recolhidos.
- **Configurações → Restaurar dados** agora é uma página própria com formulários separados para JSON/GZIP ou ZIP, avisos de substituição e autenticação anterior preservados. Corrigido o marcador `?>` exibido fora dos cartões.
- Retenção automática padrão reduzida de 7 diários/4 semanais para **3 diários/2 semanais**, configurável dentro de limites seguros (diários 1–14 e semanais 1–8). Backups **manuais e preventivos** não são apagados automaticamente; proteção por arquivo mantém itens fixados.
- Exclusão individual ou limpeza explícita dos automáticos exige sessão com permissão de backup, CSRF, senha do usuário, confirmação `EXCLUIR` e arquivo válido fora de symlink. Nenhuma lixeira; mantenha cópia externa. Metadados privados corrompidos bloqueiam rotação, não liberam exclusões.
- O JSON/GZIP intermediário gerado **apenas para compor ZIP completo/portátil** é removido ao terminar, evitando acumular cópias que não foram solicitadas. Backups preventivos de restauração recebem prefixo `safety-`.
- Sem alteração de schema 37, formato lógico v12, mídia, artigos, contas ou instalador de migração; hospedagem pública não é modificada até instalar a atualização.
- Teste `tests/backups_center_230.php`, regressão PHP/JavaScript completa, CSS e lint. Teste real de restauração/migração com MariaDB e ZipArchive permanece pendente.

## Versão 1.0.129 — Auditoria e correção de segurança da migração

- O ZIP portátil agora inclui obrigatoriamente `public/.htaccess`, `public/.user.ini` e `public/uploads/.htaccess`, preservando regras Apache e parâmetros PHP transportáveis. **Configurações do provedor como Nginx, DNS, TLS e tarefas agendadas continuam externas.**
- Manifesto portátil v2 com hash SHA-256 e tamanho para **cada arquivo do código**, validado pelo instalador antes de criar tabelas. Pacotes v1 devem ser regenerados: não migre usando ZIP portátil 1.0.128.
- O instalador bloqueia a instalação limpa ou importação legada se detectar payload portátil pendente; exige autenticação do administrador antigo, verifica todas as mídias do ZIP interno e espaço disponível antes de gravar no MySQL novo completamente vazio.
- O gerador evita embutir duas vezes as mídias já incluídas no backup interno. Em falhas iniciais, tenta desfazer somente tabelas criadas que permaneçam vazias; MySQL DDL e sistema de arquivos **não formam uma transação conjunta**.
- Campo opcional para trocar o domínio oficial HTTPS durante a migração. A limpeza final confirma se removeu o backup privado; se falhar, o login avisa para remover `storage/migration/` manualmente.
- Testes de regressão e segurança: `tests/migration_hardening_229.php` e os testes 228. ZIP real e ciclo integral com MariaDB/ZipArchive continuam exigindo teste na hospedagem antes de desligar o provedor antigo.

## Versão 1.0.128 — Migração portátil de hospedagem

- **Backups e restauração → Baixar pacote para migrar hospedagem** gera um ZIP único com código PHP em execução, instalador `public/setup.php`, backup do banco em JSON/GZIP e fotos/anexos, inclusive arquivos adicionais permitidos em `public/uploads/` e `storage/media/`.
- O ZIP exclui arquivos de configuração privada, `storage/config.php`, logs, chaves de serviço, tokens fora do banco e qualquer arquivo executável enviado. O backup de banco permanece contendo configurações e contas, inclusive hashes de senha: o ZIP é CONFIDENCIAL.
- Na nova hospedagem, extrair na raiz do projeto com document root apontando para `public/`, criar um MySQL vazio, abrir `/setup.php`, escolher **Migrar meu portal**, testar conexão, autenticar um administrador do portal antigo e restaurar o backup embutido. A instalação limpa mantém o fluxo anterior; o JSON/GZIP legado continua opcional.
- Manifesto e SHA-256 validam integridade do backup e arquivos extras, sem provar autoria. Não há exclusão automática dos dados da hospedagem antiga; credenciais MySQL novas são configuradas na instalação de destino.
- PHP ZipArchive é obrigatório na origem e no destino, e há limites de tamanho/quantidade. Testes isolados não equivalem a migração real entre hospedagens: fazer ensaio em subdomínio com banco vazio antes de alterar DNS.

## Versão 1.0.127 — Compatibilidade e parâmetros do PHP

- O submenu **Ferramentas → Informações do Servidor** recebeu uma seção de **compatibilidade do portal**, com seis verificações locais: versão mínima do PHP, PDO MySQL, ZIP, GD, Fileinfo e uploads habilitados.
- Nova seção **Configurações do PHP**, mostrando somente o estado permitido de diretivas de exibição/log de erros, assinatura PHP e opções de cookies de sessão (`Secure`, `HttpOnly`, `SameSite`), sem expor caminhos de configuração, tokens ou informações internas.
- Também exibe `max_file_uploads` e a situação da diretiva `file_uploads`. Todas as informações são pontuais e somente leitura; status de extensão não é prova de funcionalidade e diretivas não são auditoria completa de segurança.
- Teste `tests/server_info_227.php`, sem alteração no banco, backups, permissões ou integrações. O painel não executa comandos nem varreduras externas.

## Versão 1.0.126 — Informações do Servidor em Ferramentas

- Novo submenu **Ferramentas → Informações do Servidor**, separado da Central de Saúde, com cartões responsivos e botão para consultar novamente os dados.
- Exibe informações reais da execução PHP: versão, SAPI, família do servidor web quando detectável, status e versão do banco via `SELECT VERSION()`, extensões PHP, limite de memória por processo, pico de memória **desta requisição**, upload, POST, tempo e variáveis.
- Mostra espaço total e livre **da partição acessível ao PHP**, sem afirmar que essa é a franquia contratada da hospedagem; também verifica se `storage` e a pasta de uploads estão graváveis.
- Sem varredura de rede, shell, `phpinfo`, endereços IP, hostnames, paths privados, tokens ou credenciais. Não informa CPU/RAM física ou uptime sem fonte confiável. Apenas administradores (`manage_settings`), somente leitura e sem cache.
- Novo módulo CSS `19-server-info.css`, com testes `tests/server_info_226.php`. Sem mudança no schema 37 nem no formato de backup.

## Versão 1.0.125 — Seleção sob demanda no Gerenciador de Arquivos

- A navegação pela raiz ficou mais compacta no celular: as caixas de seleção e os comandos em lote aparecem somente ao tocar em **Selecionar**. O mesmo botão permite cancelar e limpar os itens marcados.
- A busca mostra quantos itens correspondem ao filtro e uma mensagem quando não há resultados. Ao filtrar, itens ocultos são desmarcados. A lista reduz metadados secundários no celular, mantendo as informações completas no computador e nos detalhes.
- Corrigido o JavaScript que poderia habilitar o botão ZIP mesmo quando `ZipArchive` está indisponível no servidor. Sem JavaScript, a seleção tradicional permanece funcional.
- Testes `tests/file_manager_225.php` e `.js`, sem alterações de backend, banco, permissões, uploads ou políticas de segurança.

## Versão 1.0.124 — Refino visual do Gerenciador de Arquivos

- A tela do gerenciador ficou mais limpa no celular: cartão de status para distinguir **modo leitura** e **pasta com edição**, ações principais agrupadas e menos poluição visual.
- Na raiz do projeto, o botão para ir à área de uploads deixa de competir com o comando de download em ZIP. A barra de seleção ficou mais compacta e o contador de itens selecionados aparece como selo.
- Na área gerenciada `public/uploads/arquivos`, os comandos em lote agora ficam organizados em grade mobile-first, com melhor alinhamento para **copiar**, **recortar**, **compactar ZIP** e definir o nome do arquivo ZIP.
- O menu recolhido de criação foi renomeado para **Novo arquivo ou pasta**, mantendo upload e criação de diretórios, mas com apresentação mais clara. Nenhuma mudança de banco, schema ou permissões de segurança.
- Testes visuais/contratuais adicionados em `tests/file_manager_224.php`, além da regressão 223 e da suíte geral. Validar a aparência real no aparelho após instalar.

## Versão 1.0.123 — Comandos do Gerenciador de Arquivos

- Navegação permanece em **Ferramentas → Gerenciador de Arquivos**, na raiz do site. Seleção múltipla permite baixar pastas/arquivos do projeto em um único ZIP autenticado, excluindo caminhos privados.
- A área gerenciada `public/uploads/arquivos` ganha **copiar, recortar, colar, selecionar em lote, compactar ZIP, descompactar para pasta nova, excluir múltiplos, renomear e alterar permissões seguras**; upload ZIP é validado antes da gravação.
- O gerenciador não altera código PHP/JS/CSS nem áreas privadas. Arquivos da pasta gerenciada podem ser públicos por URL; nunca armazenar segredos. É necessário PHP com a extensão `ZipArchive` para comandos ZIP.
- Testes locais adicionados em `tests/file_manager_223.php`; validação real de compactação/extração depende da extensão ZIP na hospedagem. Nenhuma migração do banco.

## Versão 1.0.122 — Explorador da raiz do projeto

- **Ferramentas → Gerenciador de Arquivos** agora abre diretamente na raiz do site (`IGUA_ROOT`), com navegação por pastas como `app/`, `public/`, `tools/` (quando presentes), breadcrumbs, busca local e páginas de até 120 itens. A interface é um explorador compacto, sem os antigos cartões de Biblioteca de Mídias, Backups e Arquivos essenciais.
- Arquivos são abertos em tela de visualização: fonte PHP/JS/CSS, JSON, Markdown e outros textos em **somente leitura**, imagens públicas com prévia, e download autenticado com limite de 8 MiB. Textos de até 128 KiB; arquivos maiores oferecem download.
- **Gravação permanece restrita** a `public/uploads/arquivos/` para JPG/PNG/WebP/PDF/TXT/CSV e aos arquivos especiais `public/ads.txt` e `public/robots.txt`. Ações de envio/criação aparecem recolhidas somente na pasta autorizada. Não se altera código PHP pela web.
- Diretórios privados (`storage/`), credenciais e links simbólicos aparecem bloqueados ou são omitidos; não há navegação fora do projeto. Download/leitura exigem sessão de administrador e cabeçalhos anti-cache. Sem alterações de schema, backups, SEO, GA4 ou AdSense.
- Testes: `tests/file_manager_221.php` (compatibilidade) e `tests/file_manager_222.php` (raiz, bloqueios, navegação, página, integração e limites). A interface na hospedagem deve ser validada após instalar.

## Versão 1.0.121 — Ferramentas > Gerenciador de Arquivos

- Incluído no **submenu Ferramentas** do drawer administrativo (somente administradores).
- Gerenciamento restrito à pasta pública `public/uploads/arquivos/`: criar pastas, enviar, listar, filtrar, baixar, renomear e excluir arquivos/pastas vazias. Upload até 8 MiB de JPG/JPEG/PNG/WebP/PDF/TXT/CSV com validação de tipo real; textos TXT/CSV podem ser editados até 128 KiB.
- Editor explícito para `public/ads.txt` e `public/robots.txt`, com proteção contra sobrescrita de arquivo modificado após a abertura. Operações de escrita usam CSRF e controle de acesso, sem tocar em `storage/`, segredos, scripts PHP ou outras áreas.
- Arquivos enviados são **públicos**. O gerenciador não é FTP nem editor irrestrito do código. Mudanças permanentes em `public/uploads/` não entram no ZIP de atualização; schema 37, GA4, AdSense, bancos e backups não foram alterados.
- Testes locais: `tests/file_manager_221.php`. Validar no servidor real antes de administrar conteúdos importantes.

## Versão 1.0.120 — Leitura sem aviso fixo do GA4

- Retirado o cartão flutuante de autorização Google Analytics que cobria notícias e rodapé no celular. A autorização **não aparece automaticamente** em nenhuma página.
- No rodapé, **Preferências de métricas** direciona à seção correspondente da **Política de Privacidade**, com escolha opcional para autorizar ou recusar o GA4. Sem escolha, a tag externa não é carregada.
- Consentimentos antigos válidos permanecem respeitados; opt-out, GPC/DNT e revogação continuam bloqueando o envio externo. A coleta interna do próprio portal não foi modificada.
- Não há mudanças na propriedade/ID GA4, consultas da API, schema 37, banco ou backups. O relatório Tempo real deve ser verificado depois que um navegador autorizar; remover o aviso não faz o GA4 coletar dados automaticamente.

## Versão 1.0.119 — Clareza no Google Analytics 4

- Reorganizada a janela GA4 para separar **rastreamento público com consentimento** de **consultas opcionais pela Analytics Data API**. O formulário identifica a finalidade de cada ID, e o estado visual não afirma coleta confirmada quando só há valores salvos.
- Incluído acesso à confirmação de coleta pelo relatório **Tempo real** no Google Analytics, sem exigir credencial JSON. A seção de relatórios internos ao painel inicia recolhida e explica quando é necessária uma conta de serviço.
- Botões de API realmente desabilitados deixam de parecer ativos; UI e estilos mobile-first alinhados. Formulários e rotas continuam protegidos, sem alterações na coleta, consentimento, consultas, schema 37 ou backups.
- Conferência por testes de código/HTML e simulação das respostas da API. A coleta real na propriedade 563104989 continua pendente de verificação com acesso ao Google Analytics e consentimento de um visitante.

## Versão 1.0.118 — Correção do teste integrado de ZIP adulterado

- Os logs do workflow MariaDB #33 confirmaram instalação, backup e rollback em sandbox; a falha restante era do teste de adulteração, que mudava também o tamanho do arquivo e exigia, indevidamente, erro SHA-256.
- O teste `updater_mariadb_217.php` agora cobre duas alterações independentes: tamanho divergente, rejeitado antes da extração, e conteúdo divergente de mesmo tamanho, rejeitado por SHA-256.
- Reforçado o teste de contrato offline e documentado o resultado real do CI. Motor do atualizador, schema 37, backup v12 e aplicações públicas sem alteração funcional. Validar novamente o workflow após publicar o código.

## Versão 1.0.117 — Ensaio integrado do ciclo de atualização

- Novo `tests/integration/updater_mariadb_217.php` exercita, em CI com MariaDB e ZipArchive reais, instalação do ZIP v2, criação de backup lógico, verificação de integridade, rollback manual e rejeição de ZIP adulterado, **somente em diretório efêmero**.
- O workflow existente agora executa o cenário após os demais testes de integração com o banco `igua_ci_backup134`. A regressão offline `tests/updater_ci_contract_217.php` verifica a configuração de segurança, a ordem e o isolamento.
- O teste não executa SQL de restauração nem altera o portal publicado. A execução real depende do GitHub Actions; localmente, PHP sem `pdo_mysql` e `ZipArchive` só permite lint e verificações estáticas. Ver [Integração do atualizador 1.0.117](docs/INTEGRACAO_ATUALIZADOR_117.md).
- Schema 37, backup v12, formato ZIP v2 e código do atualizador inalterados. Não afirmar homologação no Plesk apenas com um CI aprovado.

## Versão 1.0.116 — Rollback que respeita mudanças externas

- O atualizador verifica **os arquivos de destino** antes de reverter uma atualização interrompida, além de conferir snapshots; só aceita o conteúdo antigo, o novo ou a ausência esperada de arquivos recém-criados.
- Se alguém editar um arquivo durante a interrupção, a restauração automática é bloqueada antes da primeira troca, em vez de sobrescrever essa edição. A recuperação de arquivos parcialmente revertidos continua suportada.
- Adicionado `tests/updater_foreign_changes_216.php` com reprodução do defeito e testes de retomada, sem usar dados reais. Consulte [Validação do rollback 1.0.116](docs/ROLLBACK_EXTERNO_116.md).
- Nenhuma alteração no schema 37, backup v12 ou formatos ZIP. Homologação do Plesk com MariaDB e ZipArchive continua necessária.

## Versão 1.0.115 — Recuperação segura do atualizador

- A restauração de código verifica **todas** as cópias de segurança antes de alterar o primeiro arquivo. Ausência, symlink ou adulteração bloqueiam a operação sem sobrescrever destinos.
- O rollback manual ativa o modo de manutenção e grava `recovery_needed` antes das substituições; uma recuperação interrompida pode ser retomada. O marcador só é removido quando o processo termina e o journal é registrado como `rolled_back`.
- `VERSION` segue como último arquivo da atualização. Falhas para remover o marcador de manutenção são relatadas; operações não são dadas como bem-sucedidas apenas porque os arquivos foram trocados.
- Novo `tests/updater_failure_215.php` faz injeção de falhas e valida recuperação **em diretório temporário, sem MariaDB ou hospedagem real**. Consulte [Falhas do atualizador 1.0.115](docs/RECUPERACAO_FALHAS_115.md).
- Schema 37, formato ZIP v2 e backup v12 inalterados. A instalação na hospedagem exige backup externo e validação após deploy.

## Versão 1.0.114 — Segurança de backup e recuperação

- `list_backups()` e `backup_path()` agora recusam links simbólicos em arquivos e na pasta de backups, mantendo acesso normal aos backups regulares com nome válido.
- Nova suíte `tests/recovery_safety_214.php` verifica GZIP e estruturas inválidas, administradores ativos, limites do atualizador e tentativas de usar links simbólicos/caminhos indevidos.
- Documento [Segurança de recuperação 1.0.114](docs/SEGURANCA_RECUPERACAO_114.md) distingue testes offline, CI com MariaDB real isolado e cenários que ainda exigem homologação.
- **Sem alteração no formato de backup v12, no schema 37, nas credenciais, nos arquivos privados ou na restauração transacional.** A atualização é somente de código, não instala nem restaura nada automaticamente.

## Versão 1.0.113 — Refatoração do controlador do Wizard de Notícias

- `app/admin_controllers/news.php` foi reduzido a uma entrada de cinco inclusões fixas: taxonomia, Gemini, rascunhos/importação/revisões, salvamento transacional e ações de publicação/duplicação/exclusão.
- A lógica original é reconstruída byte a byte pelos testes, incluindo permissões, CSRF no ponto de entrada, upload de arquivos/ZIP, revisão, rollback e tratamento de commit incerto. O JavaScript modular e a interface do wizard permanecem sem alterações.
- Acrescentados teste de equivalência `tests/news_controller_refactor_213.php` e leitura dos fragmentos para regressões antigas. Não altera dados existentes, permissões, formulários, campos, schema 37 ou backup v12. A publicação no Plesk permanece sob responsabilidade do administrador.

## Versão 1.0.112 — Refatoração de Integrações e APIs

- A visualização administrativa `app/admin_views/routes/integrations.php` foi dividida em nove componentes de apresentação, separados por GA4, AdSense, Search Console, PageSpeed, Gemini, diagnóstico, inspeção de páginas, catálogo e janelas.
- Preservados o HTML original, os formulários, as URLs/ações POST, identificadores do DOM, JavaScript, credenciais no armazenamento privado, CSRF, ACL e as chamadas sob demanda. Nenhuma mudança visual pretendida.
- Os testes que conferem o código-fonte da view agora recompõem os componentes; o teste `tests/integrations_refactor_212.php` compara o template reconstituído com a versão original por SHA-256.
- Schema 37, backup v12, registros e configurações existentes permanecem inalterados. A integração real na hospedagem ainda precisa ser verificada após instalar.

## Versão 1.0.111 — Refatoração interna de métricas e SEO

- Rotas, identificação de automações, privacidade (GPC/DNT) e normalização de acessos foram isoladas em `app/analytics_helpers.php`, mantendo `app/analytics.php` como interface de entrada e responsável por SQL, séries e relatórios. Não modifica classificação, armazenamento, tabelas, contadores nem dados existentes.
- A lógica das prévias de SEO foi organizada em três funções internas (títulos/descrições, imagem de compartilhamento e favicon), preservando os controles, mensagens, atualizações e cancelamento de pop-ups. Nenhuma mudança visual planejada.
- Inclusão de testes de compatibilidade PHP e testes JavaScript executados com DOM simulado. Banco schema 37, backup v12 e autorização existentes preservados; sem migração.

## Versão 1.0.110 — SEO por página e métricas sem certeza artificial

- SEO: a imagem de redes sociais e o favicon agora são selecionados na biblioteca, com miniatura e botões de troca/limpeza. Os caminhos continuam armazenados internamente, mas não aparecem como texto no pop-up avançado.
- Cada página fixa (Ônibus, Sobre, Contato, Anuncie, Privacidade, Termos) aceita metadescrição individual opcional. O conteúdo público usa a descrição específica ou mantém o fallback existente. A descrição geral permanece na página inicial e deixa de ser truncada silenciosamente de 320 para 260 caracteres.
- Métricas: painéis distinguem visualizações não classificadas como automação de pessoas comprovadas, que não podem ser identificadas por este sistema. Acrescentados novos sinais de User-Agent e um detector conservador de rajadas (30 ou mais requisições no mesmo minuto, por identificador diário pseudonimizado). Nenhuma visita histórica é reclassificada.
- Rotas amigáveis de notícias e categorias e URLs públicas de aplicativos agora podem aparecer individualmente no relatório quando a solicitação chega por rota validada; consultas arbitrárias não são armazenadas. O armazenamento continua sem IP bruto ou User-Agent bruto; respeita GPC/DNT.
- Schema 37 e backup v12 preservados, sem migração. A classificação é heurística; não comprova que um visitante é humano nem que um bot é legítimo.

## Versão 1.0.109 — Busca de ônibus, títulos das páginas e favicon

- Na página pública de ônibus, o formulário grande foi recolhido em **Buscar ônibus**, uma lupa expansível acessível via elemento `<details>`; buscas com destino ou origem personalizada começam abertas. Nenhum horário, linha ou regra foi alterado.
- Configurações → SEO: **Títulos das páginas** permite definir o `<title>` completo da página inicial e das páginas fixas (ônibus, sobre, contato, anuncie, privacidade, termos). Em branco, mantém o título padrão existente. Artigos, categorias e páginas de aplicativos mantêm seus próprios editores/nomes.
- Favicon configurável pela biblioteca ou URL HTTPS segura; ícone SVG padrão inspirado na identidade visual do portal. Configuração salva no banco de settings, sem schema novo.
- Pop-ups SEO com cabeçalho e ações fixas, corpo de rolagem independente, campos de URL dentro dos limites no Android. Nenhuma alteração no banco ou indexação automática.

## Versão 1.0.108 — Sitemap compacto e link do desenvolvedor

- A Central de Sitemap mostra os indicadores e a listagem de URLs na página principal; verificações, IndexNow e Bing abrem em pop-ups compactos, com formulários originais, CSRF e diagnósticos preservados.
- A lista mostra caminho curto e pagina 12 resultados por vez; as ações Abrir, Copiar e Testar HTTP continuam usando a URL completa original do banco.
- O contato do desenvolvedor ganhou o link externo HTTPS `https://adriedsonlemos.vercel.app`, sem mudar os canais de e-mail ou telefone.
- Schema 37 preservado, nenhuma migração nem alteração de conteúdo da hospedagem. As consultas externas são voluntárias.

## Versão 1.0.107 — Bing verificado por XML e ônibus responsivos

- O arquivo de verificação **BingSiteAuth.xml** fornecido pelo administrador está incluído sem alterações em `public/` e deve ficar acessível em `https://iguatama.online/BingSiteAuth.xml` após instalar o pacote, desde que o domínio aponte para a raiz pública correta. A Central de Sitemap ganhou link para conferência, mas a verificação é finalizada no próprio Bing Webmaster Tools.
- O menu lateral mostra **Páginas** no lugar do nome longo. O módulo e todas as permissões permanecem os mesmos.
- Em **Ônibus**, a tabela horizontal foi substituída por cartões responsivos com resumo de empresa, paradas, horários, status e proteção. Um filtro por cidade de origem permite alternar a lista; **Editar percurso** abre o mesmo assistente para mudar a origem com revisão das paradas e dos horários.
- Não modifica banco de dados, viagens ou conteúdo; mantém schema 37 e backup v12. Verifique a versão na hospedagem antes de solicitar a validação ao Bing.


## Versão 1.0.106 — Importação Teixeira corrigida e Bing Webmaster

- A confirmação da tabela Teixeira agora submete de fato o formulário com CSRF e aceite, em vez de tentar clicar em `<form>`. Compatibilidade também corrigida para confirmações em outros formulários. Após a instalação, clicar novamente em **Cadastrar tabela Teixeira** para gravar as linhas; não há importação automática no deploy.
- Bing Webmaster Tools integrado à **Central de Sitemap e Indexação**, com chave de API armazenada em `storage/integrations/`, administrada apenas com senha; botão para consultar a propriedade HTTPS verificada e os sitemaps conhecidos pelo Bing. Resultados resumidos só na sessão. Reutiliza IndexNow para envio de URLs, sem duplicar notificações.
- Teste PHP offline para chave, domínio, erros e respostas; teste de navegador Chromium para confirmação Teixeira e novo teste MariaDB incluído no CI. Schema 37/backup v12 preservados. O teste real da API Bing depende de chave e hospedagem.

## Versão 1.0.104 — Ônibus Teixeira e teste Gemini

- Na seção **Ônibus**, o administrador pode conferir e cadastrar a tabela fotografada da Teixeira (14/09/2026): 10 trajetos, 31 grupos de partidas, rodoviárias como pontos e nenhuma duração ou tarifa inventadas. A importação é explícita, transacional e não substitui linhas existentes. Atenção: feriados em dias úteis não são alterados automaticamente pela máscara semanal do calendário.
- Gemini está na aba **Google**, não no Catálogo. Salvar configuração e Testar API estão na mesma linha; a remoção ganhou bloco separado com senha. Testar abre pop-up de resultado e código HTTP real, com orientações para 503/429/404, sem revelar credenciais.
- A instalação dos arquivos não grava automaticamente horários no banco. Depois de atualizar, use **Ônibus → Cadastrar tabela Teixeira** e confirme. Sem migração, schema 37.

## Versão 1.0.103 — Google Gemini opcional

- **Configurações → Integrações e APIs → Google → Google Gemini** agora permite cadastrar chave de API em armazenamento privado, configurar modelo, ativar/desativar, remover e executar um **Teste da API** real sob demanda. A chave não aparece no HTML nem no código-fonte.
- No wizard de notícia os botões Gemini exibem apenas o símbolo **✦**, com acessibilidade por nome e pop-up de revisão da sugestão. O Gemini pode sugerir manchete, resumo, revisão da matéria e descrição SEO, sem preencher ou publicar automaticamente.
- O Gemini envia texto à API somente depois do clique, com limite de tamanho e frequência; respostas devem ser conferidas, pois a IA pode errar. Modelos, planos, cotas e custos dependem do Google e podem mudar. Sem schema novo, mantendo backup v12.

## Versão 1.0.102 — Central visual de SEO e Compartilhamento

- Configurações gerais preservadas; SEO ganha prévias locais em abas Google e WhatsApp/Facebook, com atualização enquanto se digita.
- Descrição, título, URL pública, imagem e indexação são editados em diálogos centralizados, sem painel expansível, reutilizando o formulário protegido por CSRF.
- Diagnóstico local não realiza requisições remotas nem promete indexação; URL social inválida ou sem arquivo aparece como pendência.
- Mudar o interruptor de indexação de ativo para desativado exige confirmação antes de salvar. A imagem escolhida na biblioteca atualiza a prévia.
- Banco schema 37 e backup v12 preservados; testes reais em hospedagem ainda necessários.

## Versão 1.0.101 — Cadastro de categorias/fontes e destaques

- Corrigidas as ações AJAX `news_create_category` e `news_create_source` na lista central de rotas administrativas: criação dentro do wizard deixa de retornar HTTP 404. Mantidos login, CSRF, permissão `manage_taxonomy`, SQL preparado e respostas JSON seguras em erros de validação.
- O destaque principal da home exige `featured=1`; notícias publicadas sem marcação não entram automaticamente como destaque. Quando não há nenhuma marcada, a área apresenta chamada institucional neutra, sem promover outra reportagem por engano.
- O plano EXPLAIN e testes automatizados foram atualizados. Não altera registros existentes, schema 37, backup v12 ou outras áreas do portal.

## Versão 1.0.100 — Central de Sitemap e Indexação

- Nova seção **Configurações → Sitemap e Indexação**: resumo de URLs elegíveis, busca, filtros por tipo, páginas de resultados e datas `lastmod` fundamentadas em registros publicados. Cópia, abertura e teste HTTP individual de URL.
- O sitemap público e a lista administrativa usam a mesma fonte de dados, sem rascunhos, agendamentos ou notícias de demonstração. O XML respeita 50.000 URLs e o painel alerta quando o volume ultrapassar esse limite.
- Diagnóstico local de domínio HTTPS, indexação, diretiva robots.txt e correspondência do ads.txt AdSense. Botão separado faz testes HTTP pelo navegador sob demanda, sem criar chamadas para a API Google e sem presumir indexação.
- `robots.txt` anuncia `https://iguatama.online/sitemap.php`. `ads.txt` da hospedagem não é alterado pela atualização. Nenhuma mudança de schema 37 ou de backup v12. Consultar [docs/SITEMAP_INDEXACAO.md](docs/SITEMAP_INDEXACAO.md).

## Versão 1.0.99 — Páginas legais, publicação e datas automáticas

- **Última atualização** das páginas públicas vem da data real de criação da revisão publicada no MariaDB. Salvar rascunho não altera a data pública. Na edição, a revisão ativa e a data são informadas automaticamente, sem campos manuais.
- **Aplicativos:** cartão com Páginas, Copiar e Publicar; Informações em tela própria. Na tela de páginas, Editar, Visualizar/Prévia, Copiar e Publicar dividem uma linha no celular.
- **Publicar tudo:** publicação transacional de apresentação, privacidade e termos. Valida texto, dados de responsável e e-mail antes de gravar qualquer revisão. Reutiliza a revisão publicada quando seu conteúdo não mudou; exige confirmação explícita.
- **Uai Cortes:** rascunhos novos sem marcações PREENCHER ou datas fictícias, mantendo somente informações técnicas fundamentadas. O botão Atualizar modelos originais reconhece rascunhos *intactos* das versões anteriores, sem substituir páginas personalizadas ou publicadas. Os textos exigem revisão do responsável antes de disponibilização pública.
- **Pop-ups administrativos:** estilo compartilhado com altura intrínseca e máximo de 82dvh, centrado em telas móveis e com rolagem somente para conteúdo extenso. Sem mudança de schema (37) ou backup (v12).

## Versão 1.0.98 — Visualizar páginas de aplicativos

- Cartões de **Aplicativos e Páginas Legais** agora oferecem **Ver página** em nova aba somente quando aplicativo e página estão publicados.
- Para rascunhos, **Prévia** abre uma aba administrativa autenticada com a visualização do texto salvo, sem expor a página em `/slug` antes da publicação.
- Botões Editar, Ver página/Prévia e Copiar URL ficam lado a lado no celular. Nenhuma migração, mudança de dados ou publicação automática (schema 37 / backup v12).

## Versão 1.0.97 — Atualizações e modelos legais

- **Pop-ups compactos:** GitHub e Enviar ZIP agora usam altura do conteúdo e ficam centralizados, sem o grande painel vazio no celular.
- **Diagnóstico GitHub:** a consulta retorna orientação categorizada para problemas de cURL, DNS, TLS, tempo limite, respostas HTTP e erros na hospedagem; não revela mensagens brutas. A release v1.0.96 já foi encontrada no repositório público, mas o acesso PHP da hospedagem precisa ser verificado.
- **Diagnóstico ZIP sem instalar:** inspeciona o manifesto, revisões do banco, integridade e pré-requisitos antes de exibir a confirmação. Não exige senha para a simulação; instalar ainda exige CSRF, senha e consentimento.
- **Uai Cortes:** apresentação, política de privacidade e termos pré-preenchidos em novos rascunhos, com SEO. Para registros anteriores, botão **Carregar exemplos do Uai Cortes**, limitado a páginas intactas. Texto jurídico continua sujeito à revisão e ao bloqueio `PREENCHER:`.
- **Importante:** schema 37 e backup lógico v12 continuam inalterados. A atualização do schema 36→37 NÃO é permitida pelo instalador ZIP comum: faça instalação assistida.

## Recursos recentes e limites

- **Aplicativos e Páginas Legais (v1.0.96):** módulo para vários aplicativos com slug permanente, apresentação, Política de Privacidade, Termos, páginas adicionais, editor Markdown seguro, rascunho independente de versão pública, revisões, prévia, restauração e redirecionamentos 301 para slugs antigos. O Uai Cortes é semeado como rascunho, **sem declarações jurídicas fictícias**. Rotas públicas PHP e links para OAuth/YouTube após revisão humana. Schema 37, backup v12. **Exige migração assistida; o atualizador antigo não pode instalar uma mudança de banco.** Consulte [docs/APLICATIVOS_LEGAIS.md](docs/APLICATIVOS_LEGAIS.md).

- **Datas relativas corrigidas (v1.0.95):** o PHP 8.3 do CI falhava quando a regressão simulava uma data inválida em `news_cards.php`. A conversão agora é não-excepcional e rejeita datas malformadas ou impossíveis, exibindo “Data indisponível” sem derrubar o painel. Testes de regressão adicionados; a integração MariaDB precisa ser reexecutada no GitHub Actions. Schema 36 inalterado.

- **Wizard e cartões editoriais (v1.0.94):** o cabeçalho mantém Sair ao lado do título e a importação por URL saiu da interface do novo cadastro. Seleção de capa, galeria, ZIP e anexos sem botões nativos duplicados (mesmos inputs, com proteção de upload e limites preservados). SEO usa quatro ícones e janelas com edição temporária: cancelar descarta alterações, salvar aplica aos campos do wizard sem publicar; diagnóstico oferece correção por etapa e edição SEO local. O painel inicial e a lista de notícias compartilham cartões responsivos, ações com ícone de lixeira e categoria + data relativa no fuso America/São_Paulo. Schema 36 preservado; testar na hospedagem/Android.


- **Pop-ups unificados (v1.0.94):** novo componente visual e controlador compartilhados para janelas de integrações, atualizador, publicidade, avisos e editor; no celular, modais centralizados com margens, altura limitada e rolagem interna, sem ocupar 100% da tela. PageSpeed agora alterna Celular/Computador em abas acessíveis sem consultas automáticas. Sem alteração de banco.
- **Atualizações em janela única (v1.0.92):** botão **Visualizar** consulta GitHub sob demanda e apresenta novidades, senha/confirmação e progresso da instalação em pop-up central. Exibe etapas efetivamente registradas pelo PHP, sem porcentagem artificial. Só apresenta sucesso após resposta confirmada, com **Atualizar página**; erros, timeouts e estado ambíguo requerem conferência do histórico. Link Releases e cartões Fonte oficial/Servidor removidos da tela, mas ferramentas e verificações continuam nas opções avançadas. Sem migração do banco.


- **Wizard aprimorado (v1.0.91):** topo sem ajuda longa; rascunho recuperável mostrado uma vez por aba quando tratado, com opção Ignorar; navegação compacta; barra de edição em uma linha e ferramentas extras em menu; novos artigos sem painel de cartões antigos; botões compactos de capa/biblioteca/limpeza e envio Capa/Fotos/ZIP; cadastro de nova categoria e fonte sem abandonar o editor, respeitando `manage_taxonomy`; status SEO resumido com barra, diagnóstico no diálogo centralizado, e endereço/SEO manuais recolhidos. Ampliação de anexos para formatos comuns, com verificação de MIME/assinatura e atualização de backup/restauração. **Fontes registradas por notícia:** uma fonte principal, sem vínculo múltiplo nesta versão. Schema continua 36. Integração Gemini não ativada.**


- **Wizard de notícias (v1.0.90):** nova tela exclusiva com nove passos (título, descrição, matéria, fotos, créditos, anexos, classificação, SEO e revisão/publicação), prévias de arquivos do celular, galerias múltiplas, ZIP de imagens com inspeção/limites, capa automática se não houver outra, resumo SEO local sem reticências artificiais e escolha final de salvar, publicar ou agendar. A API Gemini ainda **não está conectada**. Autosave mantém apenas campos de texto; fotografias, ZIPs e anexos devem ser enviados ao salvar, com os limites da hospedagem. Schema permanece 36.


- **Central de Integrações em janelas (v1.0.89):** corrige o atributo quebrado das abas; GA4, AdSense, Search Console e PageSpeed abrem em diálogo centralizado no desktop e em tela inteira no celular. Formulários, credenciais, relatórios, sugestões, histórico, verificação por metatag e os botões `?` usam navegação interna com Voltar e Fechar, sem rolagem forçada da página. Guias oficiais explicam onde obter IDs, permissões e como habilitar as APIs; preserva consultas apenas sob demanda e a autorização dos provedores.

- **Atualizações:** botão **Enviar ZIP** abre diálogo central com confirmação e porcentagem real **apenas do upload**. O processamento do servidor é indeterminado. O ZIP v2 sem assinatura exige senha administrativa e manifesto SHA-256, que **não autentica a autoria**. Veja [ATUALIZADOR](docs/ATUALIZADOR.md).
- **Diagnóstico unificado (v1.0.88):** sete indicadores separados de preparação local, última operação manual e categoria genérica de erros para GA4, AdSense, Search Console (relatório e indexação), PageSpeed (celular e PC) e DNS. Histórico de até 12 operações em sessão administrativa, sem tokens ou conteúdo bruto de respostas. Abrir o painel não chama APIs e nunca garante aprovação do Google.
- **AdSense API (v1.0.87):** OAuth2 do proprietário com credenciais privadas e consulta manual de receita estimada/atividade, independente de GA4 (AdSense não aceita service account). Veja [INTEGRACOES](docs/INTEGRACOES.md).
- **Métricas:** Hoje, 24h, 7, 30 e 90 dias; GA4 opcional com consentimento. A Data API usa uma conta de serviço privada e pode consultar eventos apenas quando configurada. Veja [INTEGRACOES](docs/INTEGRACOES.md).
- **GA4 — Audiência:** relatório autorizado e manual dos últimos 28 dias completos, com usuários ativos, sessões, visualizações, páginas populares por título, canais de origem e dispositivos. O resultado da propriedade não necessariamente representa só este site; sem novos dados, não inventa números. Veja [INTEGRACOES](docs/INTEGRACOES.md).
- **Search Console:** DNS TXT e metatag são verificações locais. Os relatórios autorizados exibem cliques, impressões, CTR e principais pesquisas/páginas; **a v1.0.85 permite inspecionar individualmente o estado de indexação de notícias publicadas**, pela API oficial, na aba Páginas ou via atalho do editor. O resultado é do índice conhecido pelo Google, **não** teste ao vivo nem pedido de indexação. Veja [INTEGRACOES](docs/INTEGRACOES.md).
- **PageSpeed Insights (v1.0.83):** análises Lighthouse **separadas para celular e computador**, sob demanda e restritas à URL HTTPS oficial, sem chave obrigatória para uso eventual. Notas, horários, métricas e intervalos de consulta independentes por dispositivo, com cache temporário na sessão. Não são dados reais de visitantes. A Central mantém os atalhos e a cópia de identificadores públicos.
- **Segurança:** histórico e bloqueios administrativos parciais pelo PHP; não substitui logs do servidor ou WAF.
- **Releases automáticas:** envios para `main` via GitHub Manager passam pelos testes MariaDB/PHP/JS. Aprovados, o workflow gera e publica `Atualizacao-vX.Y.Z.zip` em GitHub Releases; uma versão já publicada não é sobrescrita. Veja [TESTES_CI](docs/TESTES_CI.md) e [ATUALIZADOR](docs/ATUALIZADOR.md).
- **CI MariaDB:** corrigido na 1.0.77 o teste de cookie de login persistente, simulando HTTPS e preservando headers. A aplicação continua rejeitando cookies persistentes sob HTTP remoto. Na 1.0.78, o teste eleitoral passou a importar o módulo de migrações. Na 1.0.79, o teste de índices importa Publicidade, Editor e Métricas antes de simular a migração SQL 35→36, com preflight anterior ao DDL.
- **Backup:** a operação **Gerar backup agora** salva **somente o banco**; **Baixar pacote completo ZIP** reúne banco e mídias **referenciadas no banco**. Nenhuma das duas opções é backup integral da hospedagem. Veja [BACKUP](docs/BACKUP.md).

## Instalação e atualização

1. Preparar PHP 8.1+, PDO MySQL, MariaDB/MySQL e HTTPS. Instalar `phpmailer/phpmailer` conforme `composer.lock` quando a hospedagem necessitar do SMTP; não publicar credenciais.
2. Publicar o projeto fora da raiz pública, expondo somente `public/`/equivalente, mantendo `storage/` privado e persistente.
3. **Atualizações de código sem migração de schema** usam `Atualizacao-vX.Y.Z.zip` no painel. A **primeira atualização para 1.0.96 (schema 37)** é uma exceção: requer **instalação assistida do código por SFTP/gerenciador**, nunca o botão de atualização do schema 36. O ZIP `Meu-Site-vX.Y.Z-fonte-completo.zip` serve para GitHub e desenvolvimento. Veja [a migração assistida](docs/MIGRACAO.md).
4. Antes de atualizar, gerar backup externo **do banco e dos arquivos**. Em caso de erro de rede, conferir a versão instalada antes de reenviar.

## Desenvolvimento e verificação

```sh
for f in tests/*.php; do php "$f" || exit 1; done
for f in tests/*.js; do node "$f" || exit 1; done
python3 tools/build_css.py --check
python3 tools/build_news_editor.py --check
python3 tools/audit_project.py
python3 tools/build_update_package.py --output /tmp/Atualizacao-v1.0.103.zip
python3 tools/build_source_package.py --output /tmp/Meu-Site-v1.0.103-fonte-completo.zip
```

Para testes que exigem o MariaDB real, `pdo_mysql`, `ZipArchive` e para a instalação em navegador Android, utilize ambiente compatível. Confira [TESTES_CI](docs/TESTES_CI.md), [documentação atual](docs/INDICE.md) e [auditoria 1.0.77](docs/AUDITORIA_176.md).


## Integração IndexNow — v1.0.105

Na Central de Sitemap e Indexação, o administrador pode gerar uma chave de domínio com arquivo público e enviar manualmente até dez URLs de notícias ou páginas legais que já constem do sitemap. A configuração é registrada fora da pasta pública, a API é chamada apenas por clique, com CSRF, ACL e intervalo entre envios. O Google não participa do IndexNow. A chamada HTTP 200/202 indica recebimento, não indexação. A hospedagem deve permitir criar o arquivo TXT na raiz pública. Nenhuma notificação é disparada ao publicar sem ação administrativa.
