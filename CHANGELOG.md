# Changelog — Age in Move Platform

## [2.4.0] — 2026-12-02

### Pronta para a Hostinger: contas e dados na base de dados
- **Servidor em PHP + MySQL** (pasta `api/`), para alojamento partilhado como o da Hostinger.
  - **Contas** com email e palavra-passe; criar conta exige o código de convite.
  - "Esqueci-me da palavra-passe" por email, com um link de 1 hora que só serve uma vez.
- **Os mesmos dados no computador e no telemóvel**: tudo o que regista é sincronizado com a conta segundos depois.
  - Cada registo (cliente, sessão, avaliação…) segue em separado.
  - Indicador no topo: "Guardado", "A guardar", "Sem ligação" ou "N por enviar".
- **Funciona sem internet**: a app abre com a cópia do aparelho e envia tudo quando a ligação volta.
  - A cópia fica em IndexedDB, que cabe muito mais do que o armazenamento antigo do browser.
- **Dados cifrados na base de dados** (AES-256-GCM). A chave fica fora da pasta pública; sem ela, nem uma cópia da base de dados se consegue ler.
- **Instalador** (`api/instalar.php`):
  - cria as tabelas e gera a chave;
  - só aceita a base de dados do próprio alojamento;
  - bloqueia-se depois de usado.
- **Passagem dos dados atuais**:
  - no mesmo endereço, a app encontra os dados guardados no browser e oferece-se para os enviar para a conta;
  - noutro endereço, Exportar backup → Importar backup.
- **Definições → Conta**: alterar a palavra-passe, terminar a sessão em todos os aparelhos, apagar a conta e todos os dados.
- **Segurança e privacidade**:
  - terminar a sessão apaga a cópia dos dados nesse aparelho;
  - se a sessão terminar noutro lado (palavra-passe alterada, "terminar em todos os aparelhos"), a cópia é apagada quando o aparelho se liga à internet;
  - se houver alterações por enviar, a app pede a palavra-passe sem mostrar os dados.
- **PIN de cada aparelho**: não vai para a conta. Esquecer o PIN já não obriga a apagar dados: termina-se a sessão e entra-se de novo.
- **Vários separadores**: sair num fecha a conta nos outros.
- Com servidor, os ids dos registos novos são únicos entre aparelhos (dois aparelhos sem rede não criam o mesmo cliente).

### Alojamento
- React, Babel, jsPDF e as letras passam a ser servidos pelo próprio site (pastas `vendor/` e `fonts/`): sem CDN nem Google Fonts.
- Content-Security-Policy sem recursos externos.
- `.htaccess`:
  - HTTPS obrigatório e endereço sem "www";
  - cabeçalhos de segurança;
  - cache certa para a app e as bibliotecas;
  - documentação, scripts, `.sql`, `.git` e configuração nunca são servidos.
- Service worker: as bibliotecas e as letras funcionam sem internet; os pedidos à conta nunca ficam em cache.
- Guia passo a passo: **HOSTINGER.md**. DOMINIO.md atualizado para a Hostinger.

### Correções
- Guardar as preferências clínicas apagava o PIN.

## [2.3.0] — 2026-11-28

### Design premium
- Nova tipografia: **Plus Jakarta Sans** na app e **Fraunces** em itálico no slogan
- Menu lateral em degradé azul-noite com item ativo em degradé azul-violeta e **ícones de linha** desenhados para a marca (em vez de emojis)
- Barra de topo translúcida, cartões com sombras suaves em camadas e elevação ao passar o rato
- Botões, campos, listas, separadores (sublinhado em degradé), etiquetas e tabelas redesenhados
- Modais com fundo desfocado e entrada suave; no telemóvel abrem como folha de baixo para cima
- Página de entrada e ecrã do PIN com fundos em degradé e vidro fosco
- Respeita a opção do sistema "reduzir movimento"
- **Painel de boas-vindas** no Dashboard em azul-noite com aurora, saudação com o nome em itálico e 4 indicadores (clientes, sessões, plano de hoje, avisos)
- **Cabeçalho com capa** na ficha do cliente: fotografia grande, diagnóstico e local
- **Entrada em dois painéis**: mensagem da marca à esquerda e formulário à direita
- Ícones de linha em pastilhas com degradé nos cartões, contadores e sinais vitais; números tabulares

### Acabamento ao pormenor e dinâmica
- **Pesquisa rápida** (Ctrl/⌘ K ou a tecla /): clientes, módulos, exercícios, páginas e ações num só sítio, navegável com o teclado
- **Menu da conta** no avatar (Definições, pesquisa, bloquear, sair)
- **No iPhone:** barra de navegação em baixo (Início, Hoje, Clientes, Avisos, Mais) e lista de clientes em cartões
- **Confirmações** discretas sempre que se guarda (sessão, avaliação, sinais vitais, plano, comunicação…)
- **Números que contam até ao valor**, entrada das páginas em cascata, barras que crescem e anel de progresso do plano de hoje
- **Gráfico de evolução** com curva suave, área em degradé e linha que se desenha; último registo destacado
- **Ecrã de arranque** com a marca em vez da página em branco enquanto a app carrega
- **PIN** com relógio e data, vibração ao tocar e abanar quando o PIN está errado
- **Interruptores** nas Definições e caixas de seleção desenhadas
- **Estados vazios** desenhados (sem clientes, sem avaliações, sem plano, avisos todos vistos…)
- **Sem emojis na interface:** ícones de linha próprios em botões, módulos, percursos, avisos, página pública e preçário
- Contador de atividades por fazer no "Hoje" do menu

## [2.2.0] — 2026-11-28

Dinâmicas inspiradas no dia a dia de um software de gestão de lares, adaptadas ao trabalho de um profissional de movimento e estimulação cognitiva.

### Registo diário
- **PIN de entrada** (4 algarismos) com bloqueio automático e botão 🔒; "Esqueci-me do PIN" só repõe apagando os dados do aparelho
- **Ecrã "Hoje"**: clientes em fotografia, separados por local (domicílio, clínica, cada lar), com anel de cor (por fazer, tudo feito, alerta por ver, nada previsto)
- **Registo rápido**: os exercícios do plano previstos para o dia; fez / não fez (com motivo), participação em 1–3 corações, observação e atividades "não planeadas"
- **Avisos**: ocorrências, alertas e comunicações com "Tomar conhecimento" / "Lido"; contador no menu e no sino; o painel "Precisa de atenção" mostra só o que está por ver
- Fotografia e local de acompanhamento na ficha do cliente

### Ficha do cliente
- Contadores e resumo do mês no topo da Visão Geral
- **Sinais vitais** em mosaicos (tensão e pulso, dor, glicemia, peso com IMC, saturação, temperatura) com histórico e gráfico
- **Saúde**: medicação em lista, patologias, alergias, restrições alimentares, próxima consulta e **zonas de dor num esquema do corpo**
- **Ausências** (internamento, férias…) suspendem alertas e tarefas do dia; **contactos com a família** com gráfico semanal
- **Ficha do cliente em PDF**

### Plano Individual
- Plano por período (3 a 12 meses) com **áreas de intervenção**: diagnóstico, objetivos com estado, intervenções e avaliação
- Proposta gerada a partir das avaliações, da ficha de saúde, do plano de exercícios e dos grupos
- Rascunho, ativo, revisão e terminado, com histórico e PDF com assinaturas
- Página **Planos individuais**: ativos, a rever, rascunhos e clientes sem plano; alerta quando a revisão se aproxima
- O separador "Plano" do perfil passa a chamar-se "Exercícios"

### Gestão
- **Painel em cartões**: plano do dia (ontem/hoje), avisos por ver, ausências e contactos, consultas dos próximos 7 dias, grupos de hoje e aniversários
- Página **Escalas** com o catálogo e o número de clientes avaliados; novas escalas **Katz**, **Lawton & Brody** e **Morse**; **"Criar escala"** para escalas próprias
- **Calendário** com consultas médicas do cliente, contactos/visitas da família e ausências, e filtros por tipo

## [2.1.0] — 2026-11-20

### Clientes
- "Pacientes" passa a **"Clientes"** em toda a app e nos PDFs
- Na lista de clientes, clicar no nome (ou em qualquer ponto da linha) abre o perfil, como o botão "Ver"

### Escalas completas, item a item
- Carregar no nome da escala abre a escala completa: cada item com as opções e a pontuação, total calculado e interpretação imediata
- 10 escalas: MMSE e MoCA (por domínio, com o ponto extra de escolaridade), GDS-15 (15 perguntas), Barthel (10 AVD), Berg (14 tarefas), Tinetti (equilíbrio + marcha), SPPB (com cálculo pelos tempos), TUG e levantar 30 s (com cronómetro), Zarit (22 perguntas)
- No perfil → Avaliações: "Avaliar com escala completa" guarda o registo diretamente no perfil
- Em "+ Avaliação" e na ficha de novo cliente, o total preenchido por itens passa para a avaliação
- Os itens ficam guardados: no histórico, 📋 reabre e edita a escala e 📄 gera o PDF da escala com cada item, subtotais, total e interpretação

## [2.0.1] — 2026-11-19

### Domínio próprio
- Preparação para o endereço **https://ageinmove.pt** (ageinmove.com redireciona para lá); o domínio liga-se em Settings → Pages depois de configurar o DNS
- Links da família, páginas por condição, `sitemap.xml` e `robots.txt` com o novo endereço
- Guia passo a passo em `DOMINIO.md` (DNS, redirecionamento do .com, GitHub Pages, Google Search Console e mudança dos dados)

## [2.0.0] — 2026-11-19

### Percursos por condição
- 5 percursos-modelo: **Pós-AVC, Doença de Parkinson, DCL e demência ligeira, Fragilidade e risco de queda, Depressão geriátrica**
- Cada percurso tem escalas recomendadas (com o porquê), intervalo de reavaliação, objetivos-tipo, plano inicial com exercícios dos módulos e atividades dos ebooks, cuidados e sinais de alerta
- Sugerido pelo diagnóstico (e pelo risco de queda) ao criar o paciente, onde pode ser aplicado logo; no perfil, cartão do percurso com escalas por avaliar ou a reavaliar e botão 🧭 Percurso
- Novo separador **Percursos** na Biblioteca
- Conteúdo-modelo para revisão clínica

### Programa intensivo
- Botão ⚡ **Programa intensivo** no plano do paciente: semanas (1–12), dias da semana (2–6 sessões por semana), hora e objetivo; cria as sessões no calendário e a reavaliação final
- Cartão de progresso no perfil: semana atual, sessões realizadas, assiduidade e comparação entre a avaliação inicial e a final
- Alertas no dashboard quando falta a avaliação inicial ou a reavaliação final; histórico de programas no separador Processo; percurso e programa no relatório clínico

### Páginas públicas por condição
- 5 páginas em `condicoes/` (Parkinson, pós-AVC, défice cognitivo e demência ligeira, quedas, depressão) e um índice, com meta-descrição, Open Graph, perguntas frequentes em dados estruturados e ligação ao teste grátis
- Secção **"Condições que acompanhamos"** na landing page
- `sitemap.xml` e `robots.txt`; conteúdos editáveis em `condicoes/conteudos.js` e páginas geradas com `node scripts/gerar-paginas-condicoes.js`

## [1.9.0] — 2026-11-19

### Teste grátis "Idade em Movimento"
- Teste público, sem login, a partir da landing page (botão "Fazer o teste grátis" e destaque no topo) ou diretamente pelo link `…/#teste`
- Triagem de segurança antes dos testes físicos; com sinais de alerta, os testes físicos são saltados
- 5 palavras para memorizar e evocar no fim; levantar e sentar em 30 s (cronómetro e contador +1); equilíbrio num pé (melhor de 2 tentativas, máximo 30 s); marcha de 4 m (opcional); quedas e medo de cair
- Resultado: **idade em movimento** estimada pela comparação com valores de referência por idade e sexo (Rikli & Jones; Springer et al.; Bohannon & Andrews), avaliação de cada teste face à idade, sinais de alerta e PDF do resultado
- Avisa sempre que é indicativo e não substitui avaliação profissional; os resultados ficam só no aparelho

### Sessões de grupo
- Nova secção **Grupos**: grupos físicos, cognitivos ou mistos, com **limite de participantes** (2–12, 6 por omissão), dia e hora, material (PowerPoint) e notas
- **Registar sessão de grupo** com presenças, desempenho, ocorrências e observações por pessoa; cada participante fica com a sessão ou a falta no seu historial (assiduidade e alertas incluídos)
- **Agendar** o grupo no calendário (séries semanais); no calendário, novo tipo "Sessão de grupo" com registo a partir do evento
- O perfil do paciente mostra os grupos e assinala as sessões de grupo; os grupos entram no backup

## [1.8.0] — 2026-11-19

### Área da família
- Botão **👪 Família** no perfil do paciente: cria um link para a família ver o acompanhamento no telemóvel
- A família vê, em linguagem simples: a mensagem do terapeuta, a evolução das escalas escolhidas (com gráfico e "melhorou / estável / baixou"), os exercícios para casa com dias para marcar, as próximas sessões e o contacto do terapeuta
- **Privacidade:** o resumo vai cifrado dentro do link (AES-GCM, chave derivada do PIN com PBKDF2) e só abre com o PIN; não fica em nenhum servidor. Mostra só o primeiro nome, sem contactos, diagnóstico nem notas clínicas; humor (GDS) e Zarit ficam de fora por omissão
- As partilhas ficam registadas no separador Processo

### Biblioteca de materiais
- Nova secção **Biblioteca** no menu: os 7 ebooks da coleção "Fatores Psicomotores" com as 42 atividades (objetivo, funções cognitivas, materiais, passos, como facilitar e dificultar, dica) e o PDF de cada volume
- **Pesquisa** de atividades por nome, função cognitiva ou material
- Os 6 PowerPoints temáticos para descarregar
- **Atividades dos ebooks no plano do paciente**, com versões Standard, Mais fácil e Mais exigente; entram no registo de sessão, na ficha para casa e na página da família
- Novo script `materiais/ebooks/exportar-para-app.js` copia o conteúdo de `dados.js` para a app depois de o editar

## [1.7.0] — 2026-11-19

### Alta e estados do processo
- Estados do paciente: **Ativo, Suspenso, Alta, Transferido, Falecido**, com data e histórico do processo
- **Dar alta**: motivo, objetivos atingidos, resumo da evolução, recomendações, encaminhamento e plano de manutenção em casa; compara automaticamente a avaliação inicial com a final e junta a assiduidade
- **Nota de alta em PDF** e **reabrir processo**; pacientes com alta ficam no separador "Alta / arquivo" em vez de serem apagados
- Novo separador **Processo** no perfil do paciente

### Sessão completa
- Estado da sessão: **realizada, falta ou cancelada** (com motivo); assiduidade calculada
- Marcar os **exercícios do plano** feitos, com séries, repetições/tempo e carga
- **Sinais vitais** antes e depois (TA, FC, SpO₂), com aviso de valores a vigiar, e **esforço percebido (Borg CR10)**
- **Adesão ao plano de casa**, **nota clínica SOAP** e **ocorrências** (queda, quase-queda, dor, tonturas…)
- Editar sessões; **relatório de sessão em PDF**
- O número de sessões passa a ser calculado a partir dos registos realizados

### Avaliação
- Novas escalas: **TUG, Berg, Tinetti (POMA), SPPB, levantar-sentar 30 s** e **Zarit** (versão portuguesa 22–110)
- **MMSE ajustado à escolaridade** (cortes de Guerreiro et al., 1994)
- Editar e eliminar avaliações, com recálculo dos valores atuais e do risco
- Risco clínico passa a incluir risco de queda (TUG, Berg, Tinetti, SPPB, quedas no último ano) e mostra os motivos

### Dados do paciente
- **Editar todos os dados** do paciente
- Novos campos: escolaridade, nº de utente do SNS, medicação, antecedentes, quedas nos últimos 12 meses, contacto de emergência e **consentimento informado (RGPD)**, obrigatório ao criar o processo

### Calendário
- Sessões **recorrentes** (semanal, quinzenal, 2x por semana) durante N semanas
- No evento: **Registar sessão**, **Marcar falta** ou **Cancelada**; o evento fica marcado ✓/✗
- Eliminar só um evento ou o resto da série

### Acompanhamento
- Painel **"Precisa de atenção"** no dashboard, agrupado por paciente: declínio entre avaliações, reavaliação em atraso, sem sessões nem agendamento, faltas seguidas, quedas nas sessões, sobrecarga do cuidador e consentimento em falta
- Definições → **Clínico e alertas** controla estes alertas; retiradas as opções que não tinham efeito

### PDFs
- Todos os PDFs passam a ter **acentos portugueses**; corrigida a gralha "Esfoco" (agora "Esforço")
- Relatório clínico atualizado com as novas escalas, assiduidade, ocorrências e alta

## [1.6.0] — 2026-11-18

### Plano de exercícios por paciente
- Novo separador **Plano** no perfil do paciente: atribuir exercícios de qualquer módulo, com versão (Standard / Simples / Criativa), frequência e dose
- Pré-visualização do texto que vai aparecer na ficha
- **Ficha para casa (PDF)**: letra grande para o paciente e o cuidador, instruções da versão escolhida, material, grelha semanal Seg–Dom para marcar, conselhos de segurança e contacto do terapeuta

### Relatório clínico do paciente (PDF)
- Botão **📄 Relatório** no perfil: identificação, gráficos de evolução das escalas com pontos de corte, histórico de avaliações, resumo e lista de sessões, plano em curso, objetivos, notas clínicas, assinatura e aviso de confidencialidade
- No telemóvel, os PDFs abrem a folha **Partilhar** (Guardar em Ficheiros, WhatsApp, Mail…); no computador são descarregados
- Cabeçalho e rodapé de todos os PDFs passam a vir de funções comuns

## [1.5.0] — 2026-11-18

### Instalar no iPhone / Android (app web)
- Ícone Age in Move para o ecrã principal e abertura em ecrã inteiro, sem barras do Safari
- Funciona sem internet depois da primeira abertura (service worker `sw.js`)
- Respeita o notch e a barra inferior do iPhone
- Novos ficheiros: `manifest.webmanifest`, `sw.js`, `icons/`

## [1.4.0] — 2026-11-18

### Versão para telemóvel
- Menu lateral passa a abrir com o botão ☰ no topo e fecha com ✕, ao tocar fora ou ao escolher uma página
- Todas as páginas cabem no ecrã do telemóvel (sem deslocamento lateral da página)
- Cartões e colunas passam a uma coluna; estatísticas do dashboard em grelha 2×2
- Tabelas deslizam lateralmente dentro do seu cartão
- Separadores deslizam lateralmente; janelas (nova sessão, avaliação, evento) abrem a partir de baixo
- Calendário compacto, com lista "Eventos do mês" por baixo para tocar e ver detalhes
- Gráfico de evolução redimensionado para ser legível em ecrã pequeno
- Landing page, preçário e login adaptados; campos com letra de 16px para o iPhone não fazer zoom

## [1.3.0] — 2026-11-17

### Identidade visual azul-noite (alinhada com o Instagram @age_in_move)
- **Novo logótipo**: círculo azul-violeta, anel rosa-lilás aberto e figura branca de braços no ar — em todas as vistas e nos PDFs
- Interface passa do laranja para **azul-noite / azul-violeta**: landing, login, menu lateral, botões, separadores, calendário e gráficos
- "Despertar a Mente." em degradé azul → lilás → rosa; "idade em movimento" em rosa-lilás
- PDFs com cabeçalho e rodapé azul Age in Move

## [1.2.1] — 2026-11-17

### Logótipo
- Logótipo passa ao degradé azul-violeta (substituído na 1.3.0 pelo logótipo do Instagram)

## [1.2.0] — 2026-11-17

### Marca Age in Move
- "GeroCare Pro" substituído por **Age in Move · idade em movimento** em toda a interface, nas fichas HTML e nos PDFs
- Paleta laranja (#FF6200 / #EE2800) nos botões, menus, separadores, calendário e landing page
- Logótipo Age in Move na landing page, no rodapé e no ecrã de login
- Emails de exemplo passam para `@exemplo.pt` (removido o domínio gerocarepro.pt)

### Gráficos de evolução
- Novo cartão **Evolução das Escalas** no separador Avaliações do paciente (MMSE, MoCA, GDS-15, Barthel)
- Linhas de referência clínica (pontos de corte), variação desde a primeira avaliação e detalhe ao passar o rato

### Limpeza e desempenho
- React passa para as versões de produção (mais rápidas) e todas as bibliotecas ficam com versão fixa (React 18.3.1, Babel 7.24.7, jsPDF 2.5.1)
- Ecrã "A carregar…" com a marca enquanto a aplicação arranca
- Removido o ficheiro duplicado `índex base.html` (continua disponível no histórico do Git)

## [1.1.0] — 2026-11-17

### Persistência de dados
- Todos os dados passam a ficar guardados no browser (localStorage, prefixo `aim_v1_`): pacientes, sessões, avaliações, eventos do calendário, fórum, perfil e preferências
- **Novo paciente** grava de facto: valida os campos obrigatórios, calcula a idade a partir da data de nascimento e o risco a partir de MMSE/GDS/Barthel, e regista a avaliação inicial
- **Perfil do paciente**: registar sessões (data, módulo, exercícios, duração, desempenho, notas) e avaliações (MMSE, MoCA, GDS-15, Barthel); editar notas clínicas; eliminar sessões ou o paciente
- **Calendário**: abre no mês atual, eventos com hora e paciente associado, clicar num evento para ver os detalhes ou eliminá-lo
- **Dashboard**: números reais (pacientes, sessões do mês, alertas), próximos eventos e pacientes em risco calculados a partir dos dados
- **Definições → Dados & Backup**: exportar e importar backup em JSON, repor os dados de demonstração, apagar todos os dados
- Perfil profissional e preferências clínicas/notificações passam a ser guardados

## Materiais — 2026-11-17

### Ebooks e PowerPoints
- 7 ebooks em PDF — Coleção "Fatores Psicomotores" (Tonicidade, Equilibração, Lateralização, Noção do Corpo, Estruturação Espácio-Temporal, Praxia Global, Praxia Fina), 6 atividades cognitivo-motoras cada, com ficha de registo
- 6 PowerPoints temáticos para sessões de grupo (Santos Populares, Viagem por Portugal, Na Cozinha da Avó, As Quatro Estações, Música e Memórias, Natal em Família), com respostas nas notas do orador
- Geradores editáveis (`materiais/ebooks/dados.js`, `materiais/powerpoints/temas.js`)

## [1.0.0] — 2026-06-06

### Lançamento inicial

#### Módulos Cognitivos (6 módulos · 40 exercícios)
- Memória e Atenção (8 exercícios)
- Linguagem e Comunicação (6 exercícios)
- Funções Executivas (7 exercícios)
- Orientação Espacial (5 exercícios)
- Habilidades Visuo-Espaciais (6 exercícios)
- Praxias e Motricidade (8 exercícios)

#### Módulos Físicos (5 módulos · 35 exercícios)
- Equilíbrio e Prevenção de Quedas (8 exercícios)
- Força e Prevenção da Sarcopenia (8 exercícios)
- Mobilidade e Flexibilidade (7 exercícios)
- Exercício Aeróbico Adaptado (6 exercícios)
- Coordenação e Dupla Tarefa (6 exercícios)

#### Funcionalidades
- Dashboard com sessões do dia e alertas de risco
- Gestão de 5 pacientes de demonstração
- Calendário clínico com eventos
- Fórum clínico (5 tópicos)
- PDF real (jsPDF) com branding Age in Move
  - 3 variantes por exercício (Simples / Standard / Criativa)
  - Plano de progressão 8 semanas
  - Referências científicas
- Preçário (Básico €0 / Profissional €29 / Clínica €79)
- Landing page com slogan "Mover o Corpo. Despertar a Mente. Cuidar com Propósito."

#### Branding
- Logótipo Age in Move gerado via Canvas (blob orgânico + figura dançante + coração)
- Slogan: "idade em movimento" · @age_in_move
- Integrado em cabeçalho/rodapé de todos os PDFs
