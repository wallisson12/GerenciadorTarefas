# TaskyFlow

<p align="center">
  <img width="280" src="https://github.com/user-attachments/assets/699e9c74-88d4-46af-a0b3-3d67dc267a16" alt="Prévia da interface do TaskyFlow" />
</p>

Aplicação web de gerenciamento de tarefas organizada em **cards** e **posts**. O projeto demonstra uma arquitetura MVC em PHP, separação de responsabilidades por camadas, autenticação e autorização por perfil.

> Projeto de portfólio desenvolvido para praticar o desenvolvimento full stack de um projeto **legado sem framework**, realizando a configuração, separação de responsabilidades, autenticação e autorização de forma manual.


## Funcionalidades

- Autenticação de usuários com sessão.
- Gerenciamento de cards e posts: criação, edição e exclusão.
- Organização de posts entre cards, incluindo movimentação pela interface.
- Cadastro e gerenciamento de usuários com permissões para administradores.
- Listagens e interações assíncronas com AJAX.
- Perfil do usuário com estatísticas de atividade.
- Mensagens de feedback e páginas personalizadas para acesso negado (403) e página não encontrada (404).

## Arquitetura e organização

O projeto utiliza um **MVC customizado**, complementado por camadas de serviço, persistência e middlewares, priorizando responsabilidades separadas.

```mermaid
flowchart TD
    Browser["Navegador"] --> Apache["Apache + .htaccess"]
    Apache --> Entry["index.php<br/>Composer Autoload"]
    Entry --> Router["Router"]
    Router --> Middleware["Middleware<br/>(quando necessário)"]
    Middleware -->|Permitida| Controller["Controller"]
    Middleware -->|Negada| Forbidden["ForbiddenController<br/>403"]
    Router -->|Rota inexistente| NotFound["NotFoundController<br/>404"]
    Controller --> Service["Service"]
    Service --> DAO["DAO"]
    DAO --> Database[("MySQL")]
    Controller --> View["View<br/>Templates PHP"]
    Forbidden --> View
    NotFound --> View
    View --> Response["Resposta HTML"]
    Response --> Browser
```

| Camada | Responsabilidade |
|---|---|
| `controllers/` | Receber a requisição, coordenar o fluxo e selecionar a resposta. |
| `Services/` | Aplicar regras de negócio e validações. |
| `Model/` e `DAO/` | Representar os dados e realizar a persistência. |
| `public/view/` | Renderizar as páginas e componentes da interface. |
| `middlewares/` | Verificar autenticação e autorização antes de executar rotas protegidas. |
| `config/` | Configurar o roteamento e o acesso ao banco. |

### Padrões e práticas

- **MVC** para separar apresentação, fluxo da aplicação e dados.
- **Service Layer** para concentrar regras de negócio fora dos controllers.
- **DAO** e **DAOFactory** para organizar o acesso aos dados e a criação dos DAOs.
- **Factories** para construir entidades a partir dos dados recebidos.
- **Singleton** para fornecer a instância compartilhada da conexão com o banco.
- **Composer com PSR-4** para carregar classes por namespace.

## Tecnologias

| Área | Tecnologias |
|---|---|
| Backend | PHP 7.4, Composer |
| Servidor e ambiente | Apache, Docker Compose |
| Banco de dados | MySQL 5.7, PDO |
| Interface | HTML, Tailwind CSS via CDN |
| Interações | JavaScript, jQuery 3.6 e AJAX |

## Estrutura principal

```text
ProjetoMvc/
├── apache-php/       # Imagem e configuração do PHP/Apache
├── src/
│   ├── controllers/
│   ├── DAO/
│   ├── Model/
│   ├── Services/
│   ├── middlewares/
│   ├── config/
│   ├── public/view/
│   └── DataBase/Migrations/
├── composer.json
├── docker-compose.yml
└── index.php
```

## Como executar

Pré-requisitos: Docker e Docker Compose.

Clone o repositório e entre na pasta da aplicação:

```bash
git clone https://github.com/wallisson12/Ambiente-MVC.git
cd Ambiente-MVC/ProjetoMvc
```

Gere o autoloader do Composer e inicie os serviços:

```bash
docker compose --profile tools run --rm composer install
docker compose up -d --build
```

A aplicação fica disponível em [http://localhost:8080](http://localhost:8080). 

Os scripts SQL estão em `src/DataBase/Migrations/`; aplique-os ao banco antes de usar as funcionalidades que dependem das tabelas.

- Criar usuários
- Criar posts
- Criar relacionamento entre posts e cards
- Adicionar usuário aos cards

> **Nota de ambiente:** o container web usa PHP 7.4, uma versão legada. Em um build limpo, os repositórios Debian usados pelo Dockerfile podem não disponibilizar alguns pacotes antigos; nesse caso, será necessário atualizar a imagem base ou as fontes de pacotes.

## Capturas de tela

<p align="center">
  <img width="100%" src="https://github.com/user-attachments/assets/f6acff1b-4e0a-4ff0-ac77-3e69ff0946ba" alt="Captura da interface do TaskyFlow" />
</p>

<p align="center">
  <img width="100%" src="https://github.com/user-attachments/assets/253095f1-7137-4cdd-9c81-3634c7be8008" alt="Captura da interface do TaskyFlow" />
</p>

<p align="center">
  <img width="100%" src="https://github.com/user-attachments/assets/179c0afa-f77c-4e24-b684-b41c60becadd" alt="Captura da interface do TaskyFlow" />
</p>

<p align="center">
  <img width="100%" src="https://github.com/user-attachments/assets/72c3b061-a225-40d4-9c29-fb813eb567e4" alt="Captura da interface do TaskyFlow" />
</p>

<p align="center">
  <img width="100%" src="https://github.com/user-attachments/assets/e7c07b4c-dd97-43a5-bd33-c1915606852d" alt="Captura da interface do TaskyFlow" />
</p>


