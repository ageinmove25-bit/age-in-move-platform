# Age in Move — Plataforma Clínica

> **"idade em movimento"** · @age_in_move

Plataforma clínica integrada de **exercício físico** e **estimulação cognitiva** para terapeutas que trabalham com populações geriátricas.

## Funcionalidades

- 🧠 **6 módulos cognitivos** — Memória, Linguagem, Executivas, Espacial, Visuo-Espacial, Praxias
- 🏃 **5 módulos físicos** — Equilíbrio, Força, Mobilidade, Aeróbico, Coordenação
- 📊 **Dashboard em cartões** — plano do dia, avisos, ausências, consultas, grupos de hoje e aniversários
- ☀️ **Hoje / registo diário** — clientes por local em fotografia, registo rápido com participação e observações
- 🔔 **Avisos** — ocorrências, alertas e comunicações com "tomar conhecimento"
- 🔒 **PIN de entrada** com bloqueio automático
- 🔎 **Pesquisa rápida** (Ctrl/⌘ K) — clientes, exercícios, páginas e ações; no iPhone, barra de navegação em baixo
- 🗂 **Plano Individual** — áreas de intervenção, objetivos, revisão e PDF
- ❤️ **Ficha do cliente** — sinais vitais, medicação, alergias, zonas de dor, ausências e contactos com a família
- 🩺 **Escalas validadas** — MMSE (ajustado à escolaridade), MoCA, GDS-15, Barthel, TUG, Berg, Tinetti, SPPB, levantar-sentar 30 s, Zarit, Katz, Lawton & Brody, Morse — preenchidas item a item com total, interpretação e PDF da escala; escalas próprias com "Criar escala"
- 📈 **Gráficos de evolução** das escalas por cliente
- 📝 **Registo de sessão** — exercícios do plano, sinais vitais, Borg, adesão, nota SOAP, ocorrências, faltas
- 🏁 **Alta** — estados do processo, nota de alta em PDF com comparação inicial/final, reabertura
- 📄 **Relatórios em PDF** — relatório clínico, relatório de sessão, nota de alta e ficha para casa
- 👪 **Área da família** — link cifrado com PIN para a família ver a evolução, os exercícios de casa e as próximas sessões
- 📖 **Biblioteca** — 7 ebooks "Fatores Psicomotores" (42 atividades, que podem entrar no plano do cliente) e 6 PowerPoints para sessões de grupo
- 🫂 **Grupos** — sessões em grupo pequeno com limite de participantes, presenças por pessoa e agendamento no calendário
- ⏱️ **Teste grátis "Idade em Movimento"** — público, sem login (link direto `…/#teste`): força, equilíbrio, marcha e memória comparados com a idade
- 🧭 **Percursos por condição** — Pós-AVC, Parkinson, DCL/demência ligeira, quedas e depressão: escalas, objetivos e plano inicial sugeridos
- ⚡ **Programa intensivo** — bloco de semanas com sessões frequentes, avaliação inicial e reavaliação final comparadas
- 🌐 **Páginas por condição** em `condicoes/` para o site público (editar `condicoes/conteudos.js` e correr `node scripts/gerar-paginas-condicoes.js`)
- 🔐 **Contas e sincronização** (com servidor, ex.: Hostinger) — entrar com email e palavra-passe, dados cifrados na base de dados, os mesmos dados no computador e no telemóvel, funciona sem internet
- 💾 **Sem servidor**, dados guardados no browser, com exportação/importação de backup
- 👥 **Gestão de clientes** — historial, avaliações, sessões, cuidadores
- 📅 **Calendário clínico** com agendamento de sessões
- 💬 **Fórum profissional** para partilha clínica
- 📥 **PDFs profissionais** com branding Age in Move — 3 variantes por exercício (Simples / Standard / Criativa)
- 💶 **Preçário** — Básico (€0), Profissional (€29/mês), Clínica (€79/mês)

## Materiais (ebooks e PowerPoints)

A pasta [`materiais/`](materiais/README.md) tem 7 ebooks em PDF (coleção *Fatores Psicomotores*) e 6 PowerPoints temáticos para sessões de grupo.

## Como usar

A app funciona de duas maneiras. Deteta sozinha em qual está.

| | **Com servidor** (Hostinger) | **Sem servidor** (GitHub Pages ou `index.html` no computador) |
|---|---|---|
| Entrada | Conta com email e palavra-passe (criação de conta com código de convite) | Entrada de demonstração |
| Onde ficam os dados | Na base de dados MySQL, **cifrados** (AES-256-GCM), com uma cópia em cada aparelho para trabalhar sem internet | Só no browser (localStorage) |
| Vários aparelhos | Sim: a mesma conta no computador e no telemóvel, sincronizados | Não (passar com backup) |

Instalação no alojamento, passo a passo: **[HOSTINGER.md](HOSTINGER.md)**.

### Endereço

A app está em **https://ageinmove.pt** (o ageinmove.com redireciona para lá). Domínios: ver [DOMINIO.md](DOMINIO.md).

### Instalar no iPhone

1. No iPhone, abrir no **Safari**: https://ageinmove.pt
2. Tocar no botão **Partilhar** (quadrado com seta para cima)
3. Escolher **Adicionar ao ecrã principal** → **Adicionar**

A app fica com o ícone Age in Move, abre em ecrã inteiro e funciona sem internet depois da primeira abertura.

### Onde ficam os dados

**Com servidor:**
- Tudo o que regista fica guardado no aparelho (IndexedDB) e é enviado para a conta segundos depois. O indicador no topo mostra o estado ("Guardado", "Sem ligação", "N por enviar").
- Cada registo (cliente, sessão, avaliação…) é sincronizado em separado. Se o mesmo registo for alterado em dois aparelhos ao mesmo tempo, fica a última alteração.
- O PIN é de cada aparelho. Terminar a sessão apaga a cópia desse aparelho; os dados continuam na conta.

**Sem servidor:**
- Tudo fica guardado **automaticamente no browser**, neste computador (localStorage). Nada é enviado para servidores.
- Limpar o histórico/dados do browser **apaga** os registos. Exporte um backup regularmente em **Definições → Dados & Backup**.
- O ficheiro de backup (`.json`) também serve para passar os dados para outro computador, ou para a conta no servidor.

## Estrutura

```
age-in-move-platform/
├── index.html          # Aplicação completa (React numa só página)
├── manifest.webmanifest # Instalação como app (ecrã principal)
├── sw.js               # Funcionamento offline
├── .htaccess           # Alojamento Apache/LiteSpeed: HTTPS, cabeçalhos de segurança, ficheiros internos bloqueados
├── api/                # Servidor em PHP + MySQL (contas, sincronização cifrada, instalador)
│   ├── estado.php      #   há servidor? há sessão?
│   ├── conta.php       #   criar conta, entrar, sair, palavra-passe, apagar conta
│   ├── sync.php        #   sincronização dos registos entre aparelhos
│   ├── instalar.php    #   instalador (corre uma vez)
│   ├── schema.sql      #   tabelas
│   └── lib/base.php    #   cifra, sessões, limites de tentativas, auditoria
├── vendor/             # React, Babel e jsPDF servidos pelo próprio site (sem CDN)
├── fonts/              # Letras Plus Jakarta Sans e Fraunces (sem Google Fonts)
├── icons/              # Ícones da app
├── materiais/          # Ebooks e PowerPoints
├── condicoes/          # Páginas públicas por condição
├── HOSTINGER.md        # Guia de instalação no alojamento
├── DOMINIO.md          # Domínios ageinmove.pt / ageinmove.com
├── README.md           # Esta documentação
├── CHANGELOG.md        # Histórico de alterações
└── backup.bat          # Script de backup local (Windows)
```

## Tecnologias

- React 18.3.1 (versão de produção, servido pelo próprio site)
- Babel Standalone 7.24.7 (JSX no browser)
- jsPDF 2.5 (geração de PDF real)
- PHP 8.1+ e MySQL/MariaDB (servidor opcional: contas e sincronização)
- IndexedDB (cópia local dos dados da conta, para funcionar sem internet)
- CSS puro (sem frameworks)
- HTML5 Canvas (logótipo Age in Move)

## Branding

- **Marca:** Age in Move
- **Slogan:** idade em movimento
- **Handle:** @age_in_move
- **Cores:** Azul-noite (#16224F) · Azul (#4361EE) · Violeta (#6D4CE0) · Rosa-lilás (#E58BD3)
- **Logótipo:** círculo azul-violeta com anel rosa-lilás e figura branca de braços no ar

## Conformidade RGPD

Os dados dos clientes são dados de saúde (categoria especial). Sem servidor, a versão pública traz dados de demonstração. Com servidor, cada profissional tem a sua conta e os dados ficam cifrados.

## Segurança (produção, com servidor)

- [x] Autenticação real: contas com palavra-passe (bcrypt), sessões por cookie seguro, código de convite
- [x] Base de dados cifrada: cada registo cifrado com AES-256-GCM, chave fora da pasta pública
- [x] HTTPS obrigatório (`.htaccess`) e cabeçalhos de segurança; Content-Security-Policy sem recursos externos
- [x] Registo de acessos (audit log) com IP anonimizado
- [x] Limite de tentativas de entrada; proteção CSRF
- [x] Apagar a conta apaga todos os dados (direito ao apagamento)
- [ ] Backup diário automatizado: ativar nas cópias de segurança da Hostinger e guardar a chave de cifra
- [ ] DPA (Data Processing Agreement) com o fornecedor de alojamento
- [ ] Política de privacidade publicada
- [ ] Nomeação de DPO (se aplicável)

---

*Age in Move © 2026 · idade em movimento · @age_in_move*
