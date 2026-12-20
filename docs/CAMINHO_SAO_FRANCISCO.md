# Caminho do São Francisco — módulo opcional

O portal histórico v1.0.0 permanece íntegro no ZIP privado `storage/caminho-do-sao-francisco.zip`. O pacote não inclui os originais do arquivo histórico v0.9.1. Não há autorização de publicação confirmada. A versão integrada oferece somente visualização administrativa, inclusive para CSS, JavaScript e imagens, sem URL pública, sitemap ou indexação.

## Administração

Em **Páginas → Projetos e páginas especiais**, abra o acervo (ou o atalho para nascentes e hidrografia), desative para preservar os arquivos ou confirme EXCLUIR para apagar somente o ZIP local. As notícias, mídias normais e páginas legais não são afetadas. Para tornar o acervo publicável no futuro, faça a revisão de conteúdo e direitos e desenvolva a publicação autorizada separadamente.

## Instalação e remoção

A partir de 1.0.194, o ZIP fonte para o GitHub Manager contém somente o código e nunca inclui o acervo privado. A cópia histórica é instalada separadamente em storage, fora do DocumentRoot (que deve apontar para public/). ZipArchive é necessário. Nunca extraia o acervo em public/. Garanta que o usuário PHP possa ler o ZIP e remover arquivos em storage. Se o acervo já foi desativado, reative no painel.

Atualizações convencionais de código não copiam storage. Para um site já instalado, copie em acesso privado ao servidor somente o arquivo original Caminho-do-Sao-Francisco-v1.0.0-portal-limpo.zip, renomeando-o para storage/caminho-do-sao-francisco.zip. Alternativamente, use o botão de instalação no painel se upload_max_filesize e post_max_size comportarem os 60 MB. A instalação valida o SHA-256 exato e não aceita outros arquivos. Não é necessário aumentar permissões do código nem expor uploads públicos.

A exclusão apaga apenas a cópia em storage e desativa o módulo; o painel permite reinstalação. Guarde o ZIP original em local seguro. Backups comuns / pacotes de migração e atualizações do portal não transportam esse acervo privado. O build_source_package.py sempre produz o fonte exclusivamente do portal (as funções de integração permanecem, mas o arquivo histórico fica ausente). O argumento --without-csf permanece aceito por compatibilidade. O .gitignore exclui a cópia privada para evitar publicação acidental no repositório.

Nenhuma mudança no schema 39. Recurso de acesso privado, sem publicação de imagens. A publicação futura necessita autorização dos titulares e revisão editorial.


## Galeria integrada (1.0.192)

Em Páginas → Projetos e páginas especiais → Gerenciar galeria, consulte as 116 fotografias em páginas de 12 registros, filtre por tema ou autorização e pesquise legendas, créditos, localidades e IDs. A ficha permite registrar complementos de legenda e crédito, situação da autorização e observações com referência documental. Os dados históricos, arquivos e evidências originais são somente leitura e não são substituídos. As revisões são guardadas na tabela de configurações, sem alteração de schema. A exclusão do módulo elimina essas revisões juntamente com o ZIP local; a desativação não elimina nada. A galeria não disponibiliza imagens ao público, inclusive quando existe um registro documental de autorização. O portal histórico original permanece acessível aos administradores.


## Backup e recuperação (1.0.193)

Antes de excluir, abra Páginas → Projetos e páginas especiais → Backup e recuperação do projeto. Baixe o ZIP original (60 MB, conferido pelo manifesto) e o JSON de revisões (até 2 MiB). Guarde ambos de forma privada: o JSON pode conter observações e referências de autorização não públicas. Essas exportações continuam disponíveis com o acervo desativado, mas somente para administradores autenticados. O JSON pertence à edição exata identificada pelo SHA-256.

Para recuperar após excluir, reinstale o ZIP original utilizando o painel ou storage, conforme limites de upload. Depois importe o JSON em Backup e recuperação. A importação é transacional, valida todos os registros e adiciona apenas revisões inexistentes. Repetir a importação não cria duplicatas nem sobrescreve revisões já salvas. Não altera a visibilidade nem publica imagens. A exportação do ZIP usa fluxo de arquivo e não extrai o acervo nem duplica arquivos no servidor.


## Envio ao GitHub Manager (1.0.194)

Use somente Meu-Site-v1.0.194-source.zip no GitHub Manager. Não envie o ZIP histórico ao GitHub, nem tente dividir o acervo em blobs: o arquivo é material privado e não pertence ao repositório. O erro HTTP 422 relatado em 1.0.193 aconteceu antes do commit, na API de upload de blobs, ao tentar enviar o ZIP de 60 MB. A versão de código corrigida não contém esse arquivo. Depois de atualizar o portal, se o acervo ainda não estiver presente, instale o ZIP original em Páginas ou copie-o por acesso privado ao servidor para storage/caminho-do-sao-francisco.zip. Instalações existentes mantêm seu arquivo privado; não é necessário reinstalar se já estiver disponível. Não copie o acervo para public/ ou public/uploads/.
