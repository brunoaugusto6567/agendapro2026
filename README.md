# Agenda PRO

Sistema web de gerenciamento de contatos desenvolvido como projeto acadêmico, utilizando o framework Laravel. A aplicação permite organizar informações de contatos de maneira prática, com recursos de cadastro, edição, consulta e exclusão.

O projeto foi desenvolvido e executado em ambiente Linux, utilizando um servidor local (localhost) para o desenvolvimento e os testes da aplicação.

## Identificação do Projeto

- **Projeto:** Agenda PRO
- **Aluno:** Bruno Augusto de Oliveira Perdomo
- **Número:** 06
- **Ambiente de desenvolvimento:** Linux
- **Execução:** Servidor local (localhost)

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

- **PHP:** Linguagem de programação utilizada no desenvolvimento do sistema.
- **Laravel:** Framework utilizado na estruturação da aplicação.
- **MySQL:** Sistema de gerenciamento de banco de dados.
- **HTML5:** Estruturação das páginas.
- **CSS3:** Estilização da interface.
- **JavaScript:** Recursos de interação da aplicação.
- **Tailwind CSS:** Framework CSS utilizado na interface.
- **Blade:** Sistema de templates do Laravel.
- **Git e GitHub:** Controle de versão e armazenamento do código-fonte.

## Ambiente de Desenvolvimento

O projeto foi desenvolvido em um ambiente Linux, utilizando ferramentas locais para configurar e executar a aplicação.

A aplicação é executada por meio do servidor de desenvolvimento do Laravel, acessível pelo endereço:

`http://127.0.0.1:8000`

O acesso é restrito ao ambiente local configurado para o desenvolvimento. O sistema não está hospedado em um servidor público.

## Instalação e Execução

Para executar o projeto em outro ambiente Linux, siga as etapas abaixo.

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

### 4. Instalar as dependências do JavaScript

```bash
npm install
```

### 5. Configurar o ambiente

```bash
cp .env.example .env
```

Configure no arquivo `.env` as informações de conexão com o banco de dados utilizado.

### 6. Gerar a chave da aplicação

```bash
php artisan key:generate
```

### 7. Executar as migrações

```bash
php artisan migrate
```

### 8. Criar o link de armazenamento

```bash
php artisan storage:link
```

### 9. Iniciar o servidor local

```bash
php artisan serve
```

### 10. Iniciar o ambiente de desenvolvimento dos recursos visuais

Em outro terminal, execute:

```bash
npm run dev
```

Após iniciar o servidor, acesse:

`http://127.0.0.1:8000`

## Repositório

O código-fonte do projeto está disponível publicamente no GitHub:

**GitHub:** https://github.com/brunoaugusto6567/agendapro2026

## Considerações Finais

O Agenda PRO foi desenvolvido com o objetivo de aplicar conhecimentos de desenvolvimento web, organização de banco de dados, programação com PHP e utilização do framework Laravel.

O projeto também permitiu praticar conceitos de autenticação, controle de permissões, operações de cadastro, edição e exclusão de dados, além da configuração de um ambiente de desenvolvimento Linux.