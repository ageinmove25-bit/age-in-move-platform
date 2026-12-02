# Domínios ageinmove.pt e ageinmove.com

Endereço principal: **https://ageinmove.pt**. O **ageinmove.com** redireciona para ele.
A app fica alojada na **Hostinger**; os passos completos estão em [HOSTINGER.md](HOSTINGER.md).

> Os nomes dos menus do hPanel podem variar um pouco; entre parênteses está o nome em inglês.

## 1. ageinmove.pt → alojamento da Hostinger

- **Domínio registado na Hostinger:** hPanel → **Sites → Adicionar site** (*Websites → Add website*) e escolha `ageinmove.pt`. Se o site já existir, confirme em **Domínios** que o domínio está associado ao alojamento.
- **Se o domínio aponta hoje para o GitHub Pages:**
  - Os registos atuais são os A `185.199.108.153` a `185.199.111.153` e o CNAME `www` → `ageinmove25-bit.github.io`.
  - Apague-os em hPanel → **Domínios → DNS** (*DNS Zone*).
  - Use os registos ou os *nameservers* que a Hostinger indica para o alojamento.
- **No GitHub:** em **Settings → Pages**, retire o domínio personalizado, se lá estiver.
  - O GitHub Pages pode continuar no endereço `ageinmove25-bit.github.io`, como demonstração sem contas.
- **Email:** os registos MX não se mexem, a não ser que passe também o email para a Hostinger.

As alterações de DNS podem demorar algumas horas a chegar a todo o lado.

## 2. HTTPS

hPanel → **Segurança → SSL** (*Security → SSL*): instale o certificado gratuito para `ageinmove.pt` e `www.ageinmove.pt`.

O `.htaccess` da app passa tudo para https e para o endereço sem "www".

## 3. ageinmove.com → ageinmove.pt

- **Se o .com está na Hostinger:** hPanel → **Domínios** → `ageinmove.com` → **Redirecionar** (*Redirects*).
  - Crie um redirecionamento permanente (301) para `https://ageinmove.pt`.
  - Inclua também `www.ageinmove.com`.
- **Se o .com está noutro registo:** crie lá um redirecionamento permanente (*URL forwarding*) para `https://ageinmove.pt`.

## 4. Google

1. Em **Google Search Console**, adicione a propriedade de domínio `ageinmove.pt` (verificação por registo TXT no DNS).
2. Em **Sitemaps**, submeta `https://ageinmove.pt/sitemap.xml`.

## Dados de quem já usa a app

Na versão sem servidor, os dados ficam no browser e são guardados **por endereço**. Ver o passo 8 de [HOSTINGER.md](HOSTINGER.md):

- **No mesmo endereço (ageinmove.pt):** ao entrar na conta, a app oferece-se para enviar esses dados para a conta.
- **Noutro endereço:** use **Exportar backup** no endereço antigo e **Importar backup** no novo.

## Depois

- A app passa a estar em https://ageinmove.pt.
- O teste grátis fica em https://ageinmove.pt/#teste e as páginas por condição em https://ageinmove.pt/condicoes/.
- Os links da família criados a partir daqui usam ageinmove.pt.
