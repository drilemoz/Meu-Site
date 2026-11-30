## 1.0.168 — Aparência pública (2026-11-30)

- Temas claro, escuro e automático, preferência local do visitante e rodapé compacto. Administração e schema 39 preservados.
- Homologação visual e MariaDB pendentes.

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

Formulário público sem SMTP, caixa de entrada privada, fotos e moderação com criação de rascunho. Schema 38, backup lógico v13 (leitura v1–v12 preservada). [Documentação do módulo](NOTICIAS_RECEBIDAS_155.md).

# Documentação atual do Meu Site (1.0.162)

- [Experiência editorial 1.0.154](EXPERIENCIA_EDITORIAL_154.md) — ações, assinatura, categoria Economia e atalho para o topo.

- [URLs amigáveis e Nginx 1.0.151](SEO_URLS.md) — regras de reescrita para Nginx; sem elas as notícias retornam 404.
- [Leitura de notícias 1.0.150](LEITURA_NOTICIAS_150.md) — metadados, tipografia móvel e matérias relacionadas.
- [Correção da busca 1.0.149](CORRECAO_BUSCA_149.md) — notícias/editorias nas sugestões com URLs amigáveis e legadas.
- [Experiência pública 1.0.148](EXPERIENCIA_PUBLICA_148.md) — compartilhar matérias, navegação por teclado e carregamento de imagens.
- [Busca compacta 1.0.147](BUSCA_UI_147.md) — sugestões adaptadas ao teclado móvel, ícones por tipo e rolagem interna.
- [Home: ônibus compacto 1.0.146](HOME_ONIBUS_COMPACTO_146.md) — um horário, interface enxuta, preservando o quadro completo.
- [Home: busca e ônibus 1.0.145](HOME_BUSCA_ONIBUS_145.md) — troca dos filtros da página inicial por saídas programadas e sugestões automáticas.
- [Editor mobile 1.0.143](EDITOR_UI_143.md) — botões Gemini visíveis, seleção de imagens e publicação compacta.

Use os arquivos abaixo como guias principais. Os relatórios `VALIDACAO_*`, `RELATORIO_ARQUIVOS_LINHAS_*` e instruções de atualizadores antigos foram retirados do ZIP; seu histórico permanece nas versões anteriores do repositório, se disponíveis.

- [Instalação e publicação](DEPLOY.md), [criação do banco pelo instalador](CRIACAO_BANCO_INSTALADOR.md), [migração](MIGRACAO.md) e [Termux](INSTALACAO_TERMUX.md)
- [Gerenciador de Arquivos](GERENCIADOR_ARQUIVOS.md) — submenu Ferramentas, limites, privilégios e segurança
- [Sitemap e Indexação](SITEMAP_INDEXACAO.md) — central, XML, robots.txt, ads.txt e verificações sob demanda
- [Aplicativos e Páginas Legais](APLICATIVOS_LEGAIS.md) — rotas públicas, rascunhos, revisões, OAuth e instalação assistida
- [Correção do teste integrado do atualizador 1.0.118](CORRECAO_CI_118.md), [Teste integrado do atualizador 1.0.117](INTEGRACAO_ATUALIZADOR_117.md) e [Proteção contra alterações externas no rollback 1.0.116](ROLLBACK_EXTERNO_116.md), [Falhas e rollback do atualizador 1.0.115](RECUPERACAO_FALHAS_115.md), [Segurança da recuperação e testes 1.0.114](SEGURANCA_RECUPERACAO_114.md) e [Backup: banco ou banco + mídias](BACKUP.md)
- [Atualização do código e recuperação](ATUALIZADOR.md)
- [Integrações Google e verificações locais](INTEGRACOES.md)
- [Refatoração do controlador de notícias 1.0.113](REFATORACAO_113.md), [Refatoração das integrações 1.0.112](REFATORACAO_112.md), [Refatoração interna 1.0.111](REFATORACAO_111.md), [Auditoria da versão](AUDITORIA_176.md) e [testes/CI](TESTES_CI.md)
- [Publicidade](PUBLICIDADE.md), [métricas](METRICAS.md), [Segurança](SEGURANCA.md), [Central de Saúde](SAUDE_SISTEMA.md)
- [Arquitetura do admin](ARQUITETURA_ADMIN.md), [CSS](CSS_MODULOS.md), [editor JavaScript](EDITOR_JS_MODULOS.md), [mídias](MIDIAS.md)
- [Editor](EDITOR_2_0.md), [notícias e fontes](NOTICIAS_E_FONTES.md), [SEO](SEO_CENTRAL.md), [ônibus](ONIBUS.md) e [eleições](ELEICOES.md)

As documentações funcionais remanescentes podem registrar as versões em que cada recurso nasceu; isso não significa que a versão do código atual seja aquela. Em caso de divergência, validar a implementação e os testes atuais.

- Ferramentas: Informações do Servidor (v1.0.127). Dados consultados em `app/server_info.php`, visual em `app/admin_views/routes/server_info.php`; sem acesso a segredos.

- [Instalador seguro 1.0.132](INSTALADOR_SEGURO_132.md) — chave inicial, TLS remoto e tratamento de falhas parciais.

- [Galeria pública de fotos 1.0.134](GALERIA_PUBLICA_134.md) — visualização das fotos nas matérias, teclado, deslizar e acessibilidade.
- [Instalador passo a passo 1.0.133](INSTALADOR_WIZARD_133.md) — requisitos, modo, banco, confirmação e senhas.

- [Correção CI MariaDB local 1.0.135](CI_MARIADB_LOCAL_135.md) — falha de origem Docker, namespace de rede, validação e limitações.

- [Correção do painel administrativo 1.0.137](CORRECAO_PAINEL_137.md) — falha de inclusão, menu e fallback seguro em diagnósticos.

- [Instalador automático de VPS 1.0.142](INSTALADOR_VPS_142.md) — um comando no SSH, verificações, pool FPM exclusivo e restrições de migração.
- [Deploy seguro AWS EC2 1.0.138](AWS_EC2_DEPLOY.md) — conta dedicada, timer systemd, Nginx, PHP-FPM, rollback e IndexNow.

- [Diagnóstico de erros e melhorias editoriais 1.0.141](DIAGNOSTICO_ERROS_141.md) — mídias, Gemini, SEO, publicação, privacidade e testes.
