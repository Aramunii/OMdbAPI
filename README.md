# OMDb API Laravel

Uma aplicação Laravel que consome dados da API OMDb, armazena em banco de dados MySQL e expõe endpoints para acessar esses dados.

## Funcionalidades

- Consumo da API OMDb para buscar filmes
- Armazenamento dos dados em banco de dados MySQL
- Endpoints RESTful para acessar os dados
- Filtros por título, ano e diretor
- Testes automatizados (unitários e de integração)
- Comando Artisan para buscar filmes

## Requisitos

- PHP 8.0+
- Laravel 8.x
- MySQL 5.7+
- Composer

## Instalação

1. Clone o repositório:
```bash
git clone <repository-url>
cd OMdbAPI
```

2. Instale as dependências:
```bash
composer install
```

3. Configure o arquivo `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=omdb_api
DB_USERNAME=root
DB_PASSWORD=sua_senha_aqui

OMDB_API_KEY=sua_api_key_aqui
OMDB_API_URL=http://www.omdbapi.com/
```

4. Obtenha uma API Key gratuita em: https://www.omdbapi.com/apikey.aspx

5. Execute as migrações:
```bash
php artisan migrate
```

6. Gere a chave da aplicação:
```bash
php artisan key:generate
```

## Uso

### Comando Artisan para buscar filmes

Para buscar filmes da API OMDb e salvá-los no banco de dados:

```bash
php artisan omdb:fetch "Batman"
```

Este comando irá:
- Buscar filmes com o termo "Batman" na API OMDb
- Obter detalhes completos de cada filme
- Salvar/atualizar os dados no banco de dados

### Endpoints da API

#### Listar todos os filmes
```
GET /api/movies
```

#### Filtrar por título
```
GET /api/movies?title=Batman
```

#### Filtrar por ano
```
GET /api/movies?year=2020
```

#### Filtrar por diretor
```
GET /api/movies?director=Christopher Nolan
```

#### Combinar filtros
```
GET /api/movies?title=Batman&year=2005&director=Nolan
```

#### Obter filme específico
```
GET /api/movies/{id}
```

### Exemplos de Resposta

#### Lista de filmes
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "title": "Batman Begins",
            "year": "2005",
            "director": "Christopher Nolan",
            "genre": "Action, Crime, Drama",
            "plot": "When his parents are killed...",
            "imdb_rating": "8.2",
            "poster": "https://m.media-amazon.com/images/..."
        }
    ],
    "pagination": {
        "current_page": 1,
        "last_page": 1,
        "per_page": 20,
        "total": 1
    }
}
```

#### Filme específico
```json
{
    "success": true,
    "data": {
        "id": 1,
        "omdb_id": "tt0372784",
        "title": "Batman Begins",
        "year": "2005",
        "rated": "PG-13",
        "released": "15 Jun 2005",
        "runtime": "140 min",
        "genre": "Action, Crime, Drama",
        "director": "Christopher Nolan",
        "writer": "Bob Kane, David S. Goyer",
        "actors": "Christian Bale, Michael Caine, Ken Watanabe",
        "plot": "When his parents are killed...",
        "language": "English, Urdu, Mandarin",
        "country": "United States, United Kingdom",
        "awards": "Nominated for 1 Oscar. 13 wins & 79 nominations total",
        "poster": "https://m.media-amazon.com/images/...",
        "ratings": [
            {
                "Source": "Internet Movie Database",
                "Value": "8.2/10"
            }
        ],
        "metascore": "70",
        "imdb_rating": "8.2",
        "imdb_votes": "1,447,000",
        "imdb_id": "tt0372784",
        "type": "movie",
        "dvd": "09 Oct 2005",
        "box_office": "$206,852,432",
        "production": "Warner Bros. Pictures",
        "website": "N/A",
        "response": "True"
    }
}
```

## Testes

Execute os testes automatizados:

```bash
php artisan test
```

### Tipos de Testes

#### Testes de Feature (Integração)
- **MovieTest**: Testa endpoints da API, filtros, paginação e validações
- **OmdbIntegrationTest**: Testa o fluxo completo da aplicação (API → Banco → Endpoints)

#### Testes Unitários
- **FetchOmdbMoviesTest**: Testa especificamente o comando Artisan

### Cobertura de Testes

Os testes cobrem:

#### Consumo da API
- ✅ Validação de API Key
- ✅ Busca bem-sucedida de filmes
- ✅ Tratamento de erros da API
- ✅ Tratamento de erros de rede
- ✅ Atualização de filmes existentes
- ✅ Processamento de múltiplos filmes

#### Armazenamento de Dados
- ✅ Persistência de dados no banco
- ✅ Recuperação de dados
- ✅ Cast de campos JSON
- ✅ Validação de campos fillable
- ✅ Factory para dados de teste

#### Exposição dos Dados
- ✅ Listagem de filmes
- ✅ Filtros por título, ano e diretor
- ✅ Combinação de filtros
- ✅ Paginação
- ✅ Busca de filme específico
- ✅ Estrutura JSON consistente
- ✅ Tratamento de erros (404, 405)

#### Testes de Integração
- ✅ Fluxo completo: API → Banco → Endpoints
- ✅ Persistência e recuperação de dados
- ✅ Endpoints com dados reais
- ✅ Tratamento de erros integrado
- ✅ Paginação integrada
- ✅ Consistência da estrutura JSON

### Executar Testes Específicos

```bash
# Executar apenas testes de feature
php artisan test --testsuite=Feature

# Executar apenas testes unitários
php artisan test --testsuite=Unit

# Executar teste específico
php artisan test tests/Feature/MovieTest.php

# Executar com cobertura (se disponível)
php artisan test --coverage
```

## Estrutura do Banco de Dados

### Tabela `movies`

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | bigint | Chave primária |
| omdb_id | string | ID único do OMDb |
| title | string | Título do filme |
| year | string | Ano de lançamento |
| rated | string | Classificação indicativa |
| released | string | Data de lançamento |
| runtime | string | Duração |
| genre | string | Gêneros |
| director | string | Diretor |
| writer | text | Roteiristas |
| actors | text | Atores |
| plot | text | Sinopse |
| language | string | Idioma |
| country | string | País |
| awards | string | Prêmios |
| poster | string | URL do poster |
| ratings | json | Avaliações |
| metascore | string | Metascore |
| imdb_rating | string | Avaliação IMDb |
| imdb_votes | string | Votos IMDb |
| imdb_id | string | ID IMDb |
| type | string | Tipo (movie/series) |
| dvd | string | Data DVD |
| box_office | string | Bilheteria |
| production | string | Produtora |
| website | string | Website |
| response | string | Resposta da API |
| created_at | timestamp | Data de criação |
| updated_at | timestamp | Data de atualização |