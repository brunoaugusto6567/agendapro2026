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
- Ativação de contas pelo administrador.
- Interface responsiva.

## Controle de Acesso e Ativação de Contas

O Agenda PRO possui um sistema de controle de acesso que permite aos usuários realizarem seu próprio cadastro na plataforma.

Entretanto, após o cadastro, a conta permanece aguardando a aprovação do administrador. Enquanto não for ativada, o usuário não consegue acessar as funcionalidades do sistema.

O administrador possui acesso à área administrativa, onde pode visualizar os usuários cadastrados e ativar suas contas.

Somente após essa ativação o usuário terá permissão para acessar o sistema normalmente.

### Credenciais do Administrador

Para acessar a área administrativa e testar as funcionalidades do sistema, utilize as seguintes credenciais do ambiente de demonstração:

- **E-mail:** admin@admin.com
- **Senha:** admin123

**Observação:** essas credenciais são disponibilizadas para fins acadêmicos e demonstração do projeto. A senha deve ser alterada caso o sistema seja utilizado em um ambiente real.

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

## Instalação e Execução

### 1. Clonar o repositório

```bash
git clone https://github.com/brunoaugusto6567/agendapro2026.git
```

### 2. Acessar a pasta do projeto

```bash
cd agendapro2026
```

### 3. Instalar as dependências do PHP

```bash
composer install
```

Esse comando instala as dependências definidas no arquivo `composer.json`.

### 4. Instalar as dependências do JavaScript

```bash
npm install
```

Esse comando instala as dependências necessárias para os recursos visuais da aplicação.

### 5. Configurar o ambiente

Crie o arquivo de configuração local:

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
CREATE DATABASE agendapro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Crie um usuário para a aplicação:

```sql
CREATE USER 'agendapro_user'@'localhost' IDENTIFIED BY 'SUA_SENHA';
```

Conceda as permissões necessárias:

```sql
GRANT ALL PRIVILEGES ON agendapro.* TO 'agendapro_user'@'localhost';
FLUSH PRIVILEGES;
```

Saia do MySQL:

```sql
EXIT;
```

No arquivo `.env`, configure as credenciais correspondentes.

### 7. Importar o banco de dados

O projeto disponibiliza um arquivo SQL dentro da pasta `database`, contendo a estrutura e os dados exportados do banco de dados MySQL.

Para importar o banco, execute:

```bash
mysql -u agendapro_user -p agendapro < database/agendapro.sql
```

Digite a senha do usuário MySQL quando solicitado.

Esse procedimento importa as tabelas e os dados disponibilizados no arquivo SQL.

**Importante:** como o arquivo SQL já contém a estrutura do banco, não execute as migrações novamente sem verificar primeiro o estado delas.

### 8. Gerar a chave da aplicação

```bash
php artisan key:generate
```

Esse comando gera a chave de criptografia utilizada pelo Laravel.

### 9. Executar as migrações

Caso existam migrações pendentes, verifique seu estado:

```bash
php artisan migrate:status
```

Execute as migrações necessárias somente se elas ainda não estiverem aplicadas ao banco importado.

### 10. Criar o link de armazenamento

```bash
php artisan storage:link
```

Esse comando cria o link simbólico necessário para disponibilizar os arquivos armazenados pela aplicação.

### 11. Compilar os recursos visuais

```bash
npm run build
```

Esse comando compila os recursos CSS e JavaScript para utilização no ambiente local.

### 12. Iniciar o servidor Laravel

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
