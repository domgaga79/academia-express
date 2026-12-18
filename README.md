# Academia Express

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

## Instalação

1. Crie um banco de dados MySQL/MariaDB.
2. Importe o arquivo:

```sql
database/academia_express.sql
```

3. Edite o arquivo:

```php
app/config.php
```

Ajuste:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'nome_do_banco');
define('DB_USER', 'usuario_do_banco');
define('DB_PASS', 'senha_do_banco');
```

4. Envie as pastas `app`, `database` e `public` para o servidor.
5. Aponte o domínio/subdomínio para a pasta `public`.

Caso use subpasta, ajuste:

```php
define('APP_BASE_PATH', '/academia/public');
```

6. Acesse:

```text
/public/login.php
```

## Acesso inicial

E-mail:

```text
admin@academiaexpress.com
```

Senha:

```text
123456
```

Troque a senha depois do primeiro acesso em **Usuários**.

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
