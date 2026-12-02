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
- 💾 **Dados guardados no browser** com exportação/importação de backup
- 👥 **Gestão de clientes** — historial, avaliações, sessões, cuidadores
- 📅 **Calendário clínico** com agendamento de sessões
- 💬 **Fórum profissional** para partilha clínica
- 📥 **PDFs profissionais** com branding Age in Move — 3 variantes por exercício (Simples / Standard / Criativa)
- 💶 **Preçário** — Básico (€0), Profissional (€29/mês), Clínica (€79/mês)

## Materiais (ebooks e PowerPoints)

A pasta [`materiais/`](materiais/README.md) tem 7 ebooks em PDF (coleção *Fatores Psicomotores*) e 6 PowerPoints temáticos para sessões de grupo.

## Como usar

Abrir `index.html` diretamente no browser (Chrome/Edge recomendado).

Não requer instalação, servidor ou base de dados.

### Endereço

A app está em **https://ageinmove.pt** (o ageinmove.com redireciona para lá). Configuração do domínio e mudança de endereço: ver [DOMINIO.md](DOMINIO.md).

### Instalar no iPhone

1. No iPhone, abrir no **Safari**: https://ageinmove.pt
2. Tocar no botão **Partilhar** (quadrado com seta para cima)
3. Escolher **Adicionar ao ecrã principal** → **Adicionar**

A app fica com o ícone Age in Move, abre em ecrã inteiro e funciona sem internet depois da primeira abertura.
Os dados da app instalada ficam separados dos do Safari: use **Definições → Dados & Backup** para os passar de um lado para o outro.

### Onde ficam os dados

Tudo o que é registado (clientes, sessões, avaliações, calendário, fórum, perfil) fica guardado **automaticamente no browser**, neste computador (localStorage). Nada é enviado para servidores.

- Limpar o histórico/dados do browser **apaga** os registos — exporte um backup regularmente em **Definições → Dados & Backup**.
- O ficheiro de backup (`.json`) também serve para passar os dados para outro computador ou browser.
- Para começar com dados reais: **Definições → Dados & Backup → Apagar todos os dados**.

## Estrutura

```
age-in-move-platform/
├── index.html          # Aplicação completa (self-contained)
├── manifest.webmanifest # Instalação como app (ecrã principal)
├── sw.js               # Funcionamento offline
├── icons/              # Ícones da app
├── README.md           # Esta documentação
├── CHANGELOG.md        # Histórico de alterações
└── backup.bat          # Script de backup local (Windows)
```

## Tecnologias

- React 18.3.1 (CDN, versão de produção)
- Babel Standalone 7.24.7 (JSX no browser)
- jsPDF 2.5 (geração de PDF real)
- CSS puro (sem frameworks)
- HTML5 Canvas (logótipo Age in Move)

## Branding

- **Marca:** Age in Move
- **Slogan:** idade em movimento
- **Handle:** @age_in_move
- **Cores:** Azul-noite (#16224F) · Azul (#4361EE) · Violeta (#6D4CE0) · Rosa-lilás (#E58BD3)
- **Logótipo:** círculo azul-violeta com anel rosa-lilás e figura branca de braços no ar

## Conformidade RGPD

Esta versão contém apenas dados de demonstração.
Para uso clínico real, ver secção **Segurança** abaixo.

## Segurança (produção)

- [ ] Autenticação real (OAuth2 / JWT)
- [ ] Base de dados encriptada (não localStorage)
- [ ] HTTPS obrigatório
- [ ] Registo de acessos (audit log)
- [ ] Backup diário automatizado
- [ ] DPA (Data Processing Agreement) com fornecedor de hosting
- [ ] Política de privacidade publicada
- [ ] Nomeação de DPO (se aplicável)

---

*Age in Move © 2026 · idade em movimento · @age_in_move*
