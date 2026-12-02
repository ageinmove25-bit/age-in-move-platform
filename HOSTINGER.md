# Passar a Age in Move para a Hostinger

Com a Hostinger, a app passa a ter **contas** (email e palavra-passe) e os dados ficam **guardados na base de dados MySQL do alojamento, cifrados**. Pode usar a mesma conta no computador e no telemóvel: o que regista num aparelho aparece no outro.

Sem servidor (GitHub Pages, ou o `index.html` aberto no computador), a app continua a funcionar como até aqui, com os dados só no browser. A app deteta sozinha em que situação está.

> Os nomes dos menus do hPanel podem variar um pouco. Entre parênteses está o nome em inglês, que ajuda a encontrá-los.

---

## O que é preciso

- Um plano de alojamento da Hostinger com **PHP** e **MySQL** (por exemplo Premium ou Business).
- O domínio **ageinmove.pt** associado a esse alojamento.
- Ao criar o site, escolha um **centro de dados na União Europeia** (por exemplo França, Países Baixos ou Lituânia). São dados de saúde e assim não saem da UE.

## 1. Criar a base de dados

1. hPanel → **Bases de dados → Gestão** (*Databases → Management*).
2. Crie uma base de dados nova, com utilizador e palavra-passe. A Hostinger acrescenta um prefixo do tipo `u123456789_`.
3. Guarde os três valores (nome da base de dados, utilizador e palavra-passe). São precisos no passo 5.

## 2. Versão do PHP

hPanel → **Avançado → Configuração PHP** (*Advanced → PHP Configuration*). Escolha **PHP 8.2** ou mais recente (o mínimo é 8.1).

## 3. Certificado HTTPS

hPanel → **Segurança → SSL** (*Security → SSL*). Instale o certificado gratuito para `ageinmove.pt` e confirme que `https://ageinmove.pt` abre com o cadeado.

A app só funciona com contas em **https**. O ficheiro `.htaccess` passa tudo para https e para o endereço sem "www".

## 4. Enviar os ficheiros

Os ficheiros vão para a pasta `public_html` do domínio. Escolha uma das opções.

**Opção A — Git (recomendado: as atualizações ficam a um clique)**

1. hPanel → **Avançado → Git** (*Advanced → Git*).
2. Repositório: `https://github.com/ageinmove25-bit/age-in-move-platform.git`, ramo `main`, pasta de destino vazia (instala em `public_html`). A pasta `public_html` tem de estar vazia: apague antes a página de boas-vindas da Hostinger, se existir.
3. Se o repositório for privado, adicione no GitHub a chave SSH que o hPanel mostra (repositório → *Settings → Deploy keys*) e use o endereço SSH (`git@github.com:ageinmove25-bit/age-in-move-platform.git`).
4. Opcional: ative a implementação automática. O hPanel dá um endereço de *webhook*, que se cola em GitHub → *Settings → Webhooks*. Assim, cada atualização do ramo `main` chega ao site sozinha.

**Opção B — Gestor de ficheiros**

1. No GitHub: **Code → Download ZIP**.
2. hPanel → **Ficheiros → Gestor de ficheiros** (*Files → File Manager*) → `public_html`.
3. Carregue o ZIP, extraia-o e mova o conteúdo da pasta extraída para dentro de `public_html`. O `index.html` tem de ficar diretamente em `public_html`.
4. Confirme que estão lá também os ficheiros que começam por ponto (`.htaccess`, `api/.htaccess`). No Gestor de ficheiros, ative "mostrar ficheiros ocultos" se não os vir.

A documentação (`.md`), os scripts, os ficheiros `.sql` e a pasta `.git` ficam bloqueados pelo `.htaccess` e nunca são servidos.

## 5. Instalar (ligar a app à base de dados)

Faça este passo **logo a seguir ao passo 4**: enquanto o instalador não corre, a página dele fica aberta a quem lá chegar.

1. Abra **https://ageinmove.pt/api/instalar.php**.
2. Verifique a lista de requisitos (tudo a verde).
3. Preencha:
   - **Servidor (host):** `localhost` (por segurança, só é aceite a base de dados do próprio alojamento);
   - nome da base de dados, utilizador e palavra-passe do passo 1;
   - **Código de convite:** sem ele ninguém consegue criar conta. Pode manter o sugerido ou escolher outro (mínimo 6 caracteres);
   - **Email remetente**, para os emails de "esqueci-me da palavra-passe" (ver passo 6);
   - **Endereço da app:** `https://ageinmove.pt/`.
4. Carregue em **Instalar**. O instalador:
   - cria as tabelas;
   - gera a **chave de cifra** dos dados;
   - grava a configuração no ficheiro `aim-config.php`, **fora** da pasta `public_html` (por exemplo `/home/u123456789/domains/ageinmove.pt/aim-config.php`), onde não pode ser descarregado.
5. **Copie para um gestor de palavras-passe a chave de cifra e o código de convite** que aparecem no fim.

   Sem a chave, os dados da base de dados não podem ser lidos, nem mesmo a partir de uma cópia de segurança.
6. Depois de instalado, o instalador bloqueia-se e não volta a fazer alterações.

## 6. Email para repor palavras-passe

1. hPanel → **Emails → Contas de email** (*Emails → Email Accounts*): crie a caixa que indicou no instalador (por exemplo `no-reply@ageinmove.pt`).
2. Teste: na app, **Entrar → Esqueci-me da palavra-passe**. O email traz um link válido durante 1 hora, que só serve uma vez.
3. Se o email não chegar, procure no spam. Confirme também em hPanel → Emails que os registos SPF e DKIM do domínio estão ativos.

## 7. Criar a sua conta

1. Abra **https://ageinmove.pt → Entrar na Plataforma → Criar conta**.
2. Indique o nome, o email, uma palavra-passe (mínimo 8 caracteres) e o código de convite.
3. Para cada colega que deva ter conta, dê-lhe o código de convite. Cada conta tem os seus próprios clientes; as contas não veem os dados umas das outras.

## 8. Trazer os dados da versão atual

Os dados que já existem estão guardados **no browser** de cada aparelho.

**Se usava a app em https://ageinmove.pt:** ao entrar na conta nesse mesmo browser, a app encontra os dados e pergunta se os quer **enviar para a conta**.

**Se usava a app noutro endereço (por exemplo `ageinmove25-bit.github.io`):**
1. No endereço antigo: **Definições → Dados & Backup → Exportar backup**. Fica um ficheiro `.json`.
2. Em https://ageinmove.pt, depois de entrar: **Definições → Dados & Backup → Importar backup**.

Importar um backup **substitui** os dados da conta.

**No iPhone:** apague o ícone antigo do ecrã principal e instale de novo a partir de https://ageinmove.pt (Safari → Partilhar → Adicionar ao ecrã principal).

## Como funciona no dia a dia

- **Sincronização:** o que regista fica logo guardado no aparelho e é enviado para a conta segundos depois.
  - O indicador no topo mostra "Guardado", "A guardar", "Sem ligação" ou "N por enviar".
  - Clicar no indicador sincroniza na hora.
- **Sem internet:** a app abre e trabalha com a cópia do aparelho e envia tudo quando a ligação volta.
  - Na **primeira vez** em cada aparelho é preciso internet, para descarregar os dados.
- **Dois aparelhos ao mesmo tempo:** cada registo (cliente, sessão, avaliação…) é sincronizado em separado.
  - Se o mesmo registo for alterado em dois aparelhos quase ao mesmo tempo, fica a última alteração.
- **PIN:** é de cada aparelho e não vai para a conta. Se esquecer o PIN, termine a sessão e entre de novo com o email e a palavra-passe; os dados voltam a aparecer.
- **Terminar sessão** apaga a cópia dos dados nesse aparelho. Os dados continuam na conta.
- **Definições → Conta:**
  - alterar a palavra-passe (as sessões nos outros aparelhos terminam);
  - terminar a sessão em todos os aparelhos (por exemplo, se perder o telemóvel);
  - apagar a conta e todos os dados dela.

## Cópias de segurança

São precisas **duas coisas** para recuperar os dados:

1. **A base de dados:** a Hostinger faz cópias automáticas (semanais ou diárias, conforme o plano) em hPanel → **Ficheiros → Cópias de segurança** (*Backups*). Pode também exportá-la em **Bases de dados → phpMyAdmin → Exportar**.
2. **A chave de cifra** (`data_key` no ficheiro `aim-config.php`, guardada no passo 5). Sem ela, a cópia da base de dados não se consegue ler.

Recomendação extra: de vez em quando, **Definições → Dados & Backup → Exportar backup**. É um ficheiro `.json` legível, guarde-o num local cifrado.

## Atualizar a app

- **Git:** hPanel → Avançado → Git → **Implementar** (*Deploy*), ou automático com o *webhook*.
- **Gestor de ficheiros:** carregue os ficheiros novos por cima dos antigos.
- A configuração (`aim-config.php`, fora de `public_html`) não é tocada pelas atualizações. **Nunca a apague nem a substitua.**

## Resolver problemas

| O que aparece | O que fazer |
|---|---|
| "Falta ligar a base de dados" | Faça o passo 5 (instalador). |
| "Sem ligação" no indicador | Verifique a internet. Os dados ficam no aparelho e são enviados depois. |
| "O servidor está com problemas" / erro 500 | Confirme a versão do PHP (passo 2). Os erros ficam em hPanel → Avançado → Registos de erros (*Error logs*). |
| "Demasiadas tentativas" | Espere 15 minutos (proteção contra adivinhação de palavras-passe). |
| O email de reposição não chega | Ver passo 6 e a pasta de spam. |
| Fechar a criação de contas | No ficheiro `aim-config.php`, ponha `'invite_code' => ''`. Para mudar o código, escreva outro. |

## Segurança e RGPD

- **Palavras-passe:** guardadas com bcrypt. Nem a Hostinger nem a Age in Move as conseguem ver.
- **Dados cifrados:** cada registo é cifrado com AES-256-GCM antes de ir para a base de dados. Quem tiver só a base de dados não lê nada sem a chave.
- **Sessões:** cookie seguro (HttpOnly, SameSite=Strict, só por https), válido 30 dias e renovado com o uso.
- **Proteções:**
  - limite de tentativas de entrada;
  - código de convite para criar contas;
  - proteção contra pedidos de outros sites (CSRF).
- **Registo de acessos:** entradas, saídas e alterações de palavra-passe ficam registadas para auditoria, com o IP anonimizado.
- **Responsabilidades:** o profissional (ou a instituição) é o **responsável pelo tratamento** dos dados dos clientes. A Hostinger é **subcontratante**: confirme nos termos da Hostinger o acordo de tratamento de dados (*DPA*).
- **A rever:** publique uma política de privacidade e avalie se é preciso um encarregado de proteção de dados (DPO).
- **Boas práticas:**
  - palavra-passe forte e só sua;
  - PIN nos aparelhos que usa;
  - não partilhar contas;
  - backups `.json` guardados de forma cifrada.
