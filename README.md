# Academia Express

[![PHP 8.4 — sintaxe](https://github.com/domgaga79/academia-express/actions/workflows/php-lint.yml/badge.svg)](https://github.com/domgaga79/academia-express/actions/workflows/php-lint.yml)

**Site do projeto:** [academia.bacuridigital.com](https://academia.bacuridigital.com) · [Catálogo Bacuri Digital](https://github.com/domgaga79/bacuri-sistemas)

> **Escopo deste repositório:** importação inicial parcial do código-fonte. A estrutura SQL foi extraída sem dados de produção; credenciais, dados pessoais e dependências adicionais não acompanham a publicação. A instalação completa ainda precisa ser validada.

Versão 1.0.2 - pacote com chamada de ícones corrigida para raiz pública e subpastas.

Sistema web completo inicial para controle de academia, estúdio, box, centro de treinamento ou personal trainer.

## Tecnologia

- PHP 8+
- MariaDB/MySQL
- PDO
- Bootstrap 5.3
- JavaScript puro
- PWA básico
- Layout responsivo/mobile-first

## Módulos incluídos

- Login e controle de usuários
- Dashboard com indicadores
- Cadastro de alunos
- Planos da academia
- Matrículas
- Mensalidades e pagamentos
- Check-in de alunos
- Professores/equipe
- Biblioteca de exercícios
- Fichas de treino
- Avaliações físicas
- Aulas coletivas e inscrições
- Produtos e estoque
- Vendas rápidas
- Abertura e fechamento de caixa
- Recibo de venda
- Impressão de fechamento de caixa
- Relatórios básicos
- Configurações da empresa
- Área pública do aluno por token/QR Code
- Logs de ações

## Instalação no ambiente de teste

[Guia detalhado de instalação e homologação](docs/INSTALACAO.md) (banco vazio, configuração local, administrador fictício e checklist).

1. Prepare um ambiente PHP e MySQL/MariaDB compatível com os requisitos do projeto.
2. Crie um banco vazio exclusivamente para teste e revise [database/schema.sql](database/schema.sql) antes de importá-lo. O arquivo contém estrutura selecionada; ajustes e dados iniciais podem ser necessários.
3. Copie `app/config.example.php` para `app/config.php` e configure as credenciais localmente. Não comite o arquivo de configuração real.
4. Configure a raiz pública conforme a estrutura da aplicação e valide autenticação, permissões e os módulos antes de qualquer implantação.
5. Crie os usuários iniciais por um procedimento administrativo seguro; não reutilize credenciais de demonstração.

## Acesso inicial

A importação não inclui contas pré-configuradas nem dados iniciais de produção. Crie usuários autorizados no ambiente de teste e defina senhas próprias.

## Observações importantes

- O sistema foi estruturado para uma empresa inicial, mas todas as principais tabelas já possuem `empresa_id`, permitindo evolução para multitenant/SaaS.
- A área pública do aluno usa token único e não exige login.
- O QR Code da área do aluno usa um serviço externo de geração de QR por URL. Se preferir, pode ser substituído por biblioteca local.
- Os arquivos foram criados sem framework para facilitar instalação em hospedagem compartilhada.

## Próximos incrementos recomendados

- Integração com WhatsApp API oficial
- Contrato PDF da matrícula
- Anamnese completa
- Assinatura digital
- Controle de comissão de professores
- Controle de catraca/biometria/RFID
- Importação/exportação CSV
- Multiempresa com painel de assinaturas
- API para aplicativo mobile

## Ícones, favicon e imagem de compartilhamento

Esta versão já inclui os arquivos visuais do sistema em `public/assets/img/`:

- `favicon.svg`
- `favicon.ico`
- `icon-96.png`
- `icon-180.png`
- `icon-192.png`
- `icon-512.png`
- `logo-academia-express.svg`
- `og-academia-express.png` para WhatsApp/Open Graph

O `manifest.json`, a tela de login, o layout interno e a área pública do aluno já apontam para esses arquivos.

## Validação automatizada

O GitHub Actions verifica a sintaxe dos arquivos PHP versionados com PHP 8.4. Essa checagem não executa a aplicação, não acessa banco de dados e não realiza deploy. A instalação e os fluxos de negócio precisam de homologação separada.

O [workflow de schema MariaDB](https://github.com/domgaga79/academia-express/actions/workflows/schema-check.yml) verifica a importação das 20 tabelas em banco descartável, sem dados reais, além da ausência de contas iniciais. Consulte o status da execução antes de considerar a estrutura validada.

O [workflow de autenticação HTTP](https://github.com/domgaga79/academia-express/actions/workflows/auth-check.yml) usa PHP e MariaDB descartáveis com contas fictícias para testar login, CSRF, bloqueio de usuário inativo, renovação da sessão, painel e logout. Não realiza deploy nem substitui a homologação dos módulos.

## Acesso fácil à demonstração

No ambiente de teste isolado, defina a variável `BACURI_DEMO=1` para exibir e preencher automaticamente o acesso de exemplo. O usuário deve existir no banco de demonstração; essa opção não cria contas nem muda senhas. Os dados de exemplo não devem ser usados em produção. Sem a variável, os campos ficam vazios.

O workflow de autenticação permite gerar novas capturas pela opção **Run workflow**, usando um banco descartável e uma conta fictícia.

## Telas do sistema

Capturas reais geradas em homologação isolada, com registros inteiramente fictícios. O login de demonstração é preenchido automaticamente somente quando o modo de teste está habilitado. As imagens utilizam os arquivos CSS e JavaScript originais recuperados do sistema.

### Painel principal

![Painel principal — academia-express](docs/screenshots/dashboard.jpg?v=20261223-51342238730)

### Cadastro de alunos

![Cadastro de alunos — academia-express](docs/screenshots/alunos.jpg?v=20261223-51342238730)

### Planos de academia

![Planos de academia — academia-express](docs/screenshots/planos.jpg?v=20261223-51342238730)

### Gestão de mensalidades

![Gestão de mensalidades — academia-express](docs/screenshots/mensalidades.jpg?v=20261223-51342238730)

### Treinos e acompanhamento

![Treinos e acompanhamento — academia-express](docs/screenshots/treinos.jpg?v=20261223-51342238730)

### Relatórios gerenciais

![Relatórios gerenciais — academia-express](docs/screenshots/relatorios.jpg?v=20261223-51342238730)

### Acesso de demonstração

![Acesso de demonstração — academia-express](docs/screenshots/login.jpg?v=20261223-51342238730)

[Execução que gerou as capturas](https://github.com/domgaga79/academia-express/actions/runs/51342238730).

[Execução das telas operacionais](https://github.com/domgaga79/academia-express/actions/runs/50483930768).


<!-- BACURI-COPYRIGHT-BEGIN -->

## Direitos autorais e licenciamento

**Copyright (c) 2026 Bacuri Digital - Iuri Abreu Garcia.**

Todos os direitos reservados sobre o codigo
proprietario de titularidade de seus autores.

O uso comercial do codigo proprietario depende
de autorizacao expressa ou licenciamento.

Consulte [Direitos autorais](COPYRIGHT.md).

Licencas de terceiros e direitos anteriormente
concedidos permanecem respeitados.

**Contratacao e demonstracoes:**
https://bacuridigital.com

<!-- BACURI-COPYRIGHT-END -->
