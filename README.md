# Projeto API

Este projeto é uma API desenvolvida utilizando o framework Slim, que permite a criação de rotas e manipulação de requisições HTTP de forma simples e eficiente.

## Descrição do Projeto

A API tem como objetivo fornecer dados dinâmicos com base em parâmetros de usuário. As principais rotas implementadas são:

- **`/produtos`**: Esta rota retorna uma lista de produtos. Os dados podem ser filtrados com base em parâmetros fornecidos pelo usuário, como categoria, preço, etc.
- **`/hello`**: Esta rota retorna uma mensagem de saudação personalizada. O usuário pode passar seu nome como parâmetro para receber uma mensagem personalizada.

## Tecnologias Utilizadas

- **PHP**: Linguagem de programação utilizada para desenvolver a API.
- **Slim Framework**: Framework leve para construção de APIs e aplicações web em PHP.
- **Composer**: Gerenciador de dependências para PHP, utilizado para instalar e gerenciar bibliotecas.

## Instalação

1. Clone o repositório:
   ```bash
   git clone https://github.com/OwTz/PHP-SLIM
   ```
2. Navegue até o diretório do projeto:
   ```bash
   cd aula2
   ```
3. Instale as dependências:
   ```bash
   composer install
   ```

## Uso

Para iniciar a API, utilize o servidor embutido do PHP:
```bash
php -S localhost:8000 -t public
```

Acesse as rotas através do navegador ou de ferramentas como Postman:
- **`http://localhost:8000/produtos`**
- **`http://localhost:8000/hello?name=SeuNome`**

## Contribuição

Contribuições são bem-vindas! Sinta-se à vontade para abrir issues ou pull requests.

## Licença

Este projeto está licenciado sob a MIT License. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

