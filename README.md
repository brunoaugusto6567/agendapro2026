# Agenda PRO

Sistema web de gerenciamento de contatos desenvolvido como projeto acadêmico utilizando o framework Laravel.

A aplicação permite organizar informações de contatos de maneira prática, oferecendo recursos de cadastro, consulta, edição e exclusão, além de autenticação de usuários e gerenciamento administrativo.

## Identificação do Projeto

- **Projeto:** Agenda PRO
- **Aluno:** Bruno Augusto de Oliveira Perdomo
- **Número:** 06
- **Ambiente de desenvolvimento:** Linux
- **Execução:** Servidor local

## Funcionalidades

- Cadastro de contatos.
- Visualização da lista de contatos.
- Edição de informações cadastradas.
- Exclusão de contatos.
- Organização de contatos por categorias.
- Adição de fotos e observações aos contatos.
- Sistema de autenticação de usuários.
- Edição das informações do perfil.
- Alteração de senha.
- Área administrativa com gerenciamento de usuários.
- Controle de acesso por permissões.
- Interface responsiva.

## Tecnologias Utilizadas

- **PHP:** Linguagem de programação utilizada no desenvolvimento.
- **Laravel:** Framework utilizado na estruturação da aplicação.
- **MySQL:** Sistema de gerenciamento de banco de dados.
- **HTML5:** Estruturação das páginas.
- **CSS3:** Estilização da interface.
- **JavaScript:** Recursos de interação da aplicação.
- **Tailwind CSS:** Framework CSS utilizado na interface.
- **Blade:** Sistema de templates do Laravel.
- **Git e GitHub:** Controle de versão e armazenamento do código-fonte.

## Requisitos para Instalação

Antes de instalar o projeto, verifique se a máquina possui os seguintes programas:

- Linux com terminal disponível.
- PHP com as extensões exigidas pelo Laravel e pelo projeto.
- Composer.
- Node.js e npm.
- MySQL.
- Git.

As versões necessárias do PHP, Laravel e Node.js devem ser compatíveis com as utilizadas no projeto.

Para verificar as versões instaladas, execute:

```bash
php -v
composer -V
node -v
npm -v
mysql --version
```

O projeto também utiliza dependências específicas do Laravel. Elas serão instaladas durante o processo de configuração.

## Instalação e Execução

### 1. Clonar o repositório

Abra o terminal e execute:

```bash
git clone https://github.com/brunoaugusto6567/agendapro2026.git
```

### 2. Acessar a pasta do projeto

```bash
cd agendapro2026
```

### 3. Instalar as dependências do PHP

Execute:

```bash
composer install
```

Esse comando instala as dependências definidas no arquivo `composer.json`.

### 4. Instalar as dependências do JavaScript

Execute:

```bash
npm install
```

Esse comando instala as dependências necessárias para os recursos visuais da aplicação.

### 5. Configurar o ambiente

Crie o arquivo de configuração local a partir do arquivo de exemplo:

```bash
cp .env.example .env
```

Abra o arquivo `.env` e configure as informações do ambiente.

Exemplo de configuração para MySQL:

```env
APP_NAME="Agenda PRO"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agendapro
DB_USERNAME=SEU_USUARIO
DB_PASSWORD=SUA_SENHA
```

Substitua `SEU_USUARIO` e `SUA_SENHA` pelas credenciais do MySQL da máquina utilizada.

**Importante:** o arquivo `.env` contém configurações locais e informações sensíveis. Ele não deve ser compartilhado publicamente.

### 6. Criar o banco de dados

Acesse o MySQL:

```bash
sudo mysql
```

Crie o banco de dados:

```sql
CREATE DATABASE agendapro
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Crie um usuário para a aplicação:

```sql
CREATE USER 'agendapro_user'@'localhost'
IDENTIFIED BY 'SUA_SENHA';
```

Conceda as permissões necessárias:

```sql
GRANT ALL PRIVILEGES ON agendapro.*
TO 'agendapro_user'@'localhost';

FLUSH PRIVILEGES;
```

Saia do MySQL:

```sql
EXIT;
```

No arquivo `.env`, configure as credenciais correspondentes:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agendapro
DB_USERNAME=agendapro_user
DB_PASSWORD=SUA_SENHA
```

### 7. Gerar a chave da aplicação

Execute:

```bash
php artisan key:generate
```

Esse comando gera a chave de criptografia utilizada pelo Laravel.

### 8. Executar as migrações

Execute:

```bash
php artisan migrate
```

Esse comando cria as tabelas necessárias no banco de dados.

Caso o projeto possua dados iniciais definidos em seeders, eles poderão ser inseridos utilizando:

```bash
php artisan db:seed
```

Execute esse comando somente se os seeders estiverem configurados e forem necessários para a aplicação.

### 9. Criar o link de armazenamento

Execute:

```bash
php artisan storage:link
```

Esse comando cria o link simbólico necessário para disponibilizar os arquivos armazenados pela aplicação.

### 10. Compilar os recursos visuais

Para gerar os arquivos CSS e JavaScript utilizados pela aplicação, execute:

```bash
npm run build
```

Esse comando compila os recursos para utilização no ambiente local.

### 11. Iniciar o servidor Laravel

Execute:

```bash
php artisan serve
```

O servidor será iniciado, normalmente, no endereço:

```text
http://127.0.0.1:8000
```

Acesse esse endereço pelo navegador para utilizar o Agenda PRO.

## Ambiente de Desenvolvimento

Durante o desenvolvimento, também é possível utilizar o modo de desenvolvimento do Vite.

Em um terminal, execute:

```bash
php artisan serve
```

Em outro terminal, execute:

```bash
npm run dev
```

O comando `npm run dev` mantém o ambiente de desenvolvimento dos recursos visuais ativo, permitindo que alterações nos arquivos CSS e JavaScript sejam refletidas durante o desenvolvimento.

Para utilizar a aplicação sem esse ambiente de desenvolvimento ativo, execute previamente:

```bash
npm run build
```

## Solução de Problemas

### Erro de conexão com o banco de dados

Verifique se:

- O MySQL está instalado e em execução.
- O banco de dados `agendapro` foi criado.
- As credenciais no arquivo `.env` estão corretas.
- O usuário configurado possui permissões sobre o banco de dados.

Após modificar o arquivo `.env`, execute:

```bash
php artisan config:clear
```

### Erro de driver do banco de dados

Caso apareça uma mensagem indicando que o PHP não encontrou o driver do banco de dados, verifique se as extensões necessárias estão instaladas.

Para MySQL, a extensão PDO MySQL deve estar disponível.

### Erro de permissões

Caso ocorram problemas de permissão nas pastas de armazenamento ou cache do Laravel, verifique as permissões dos diretórios:

```text
storage
bootstrap/cache
```

O usuário que executa o servidor precisa ter permissão para escrever nesses diretórios.

## Repositório

O código-fonte do projeto está disponível publicamente no GitHub:

**GitHub:** https://github.com/brunoaugusto6567/agendapro2026

## Considerações Finais

O Agenda PRO foi desenvolvido com o objetivo de aplicar conhecimentos de desenvolvimento web, organização de banco de dados, programação com PHP e utilização do framework Laravel.

O projeto também permitiu praticar conceitos de autenticação, controle de permissões, operações de cadastro, edição e exclusão de dados, além da configuração de um ambiente de desenvolvimento Linux.
