<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OMDb API - Documentação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
        }
        .endpoint-card {
            border-left: 4px solid #667eea;
            transition: all 0.3s ease;
        }
        .endpoint-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .method-get {
            background-color: #28a745;
            color: white;
        }
        .code-block {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 4px;
            padding: 15px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
        }
        .example-response {
            background-color: #2d3748;
            color: #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }
        .stats-card {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
        }
    </style>
</head>
<body>
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4">
                        <i class="fas fa-film me-3"></i>
                        OMDb API Documentation
                    </h1>
                    <p class="lead mb-4">
                        API completa para consulta de filmes com dados da OMDb. 
                        Consuma dados de filmes, busque por diferentes critérios e obtenha informações detalhadas.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#endpoints" class="btn btn-light btn-lg">
                            <i class="fas fa-code me-2"></i>Ver Endpoints
                        </a>
                        <a href="http://127.0.0.1:8000/api/movies" target="_blank" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-external-link-alt me-2"></i>Testar API
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="endpoints" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">
                <i class="fas fa-code me-3"></i>
                Endpoints da API
            </h2>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card endpoint-card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-list me-2"></i>Listar Filmes
                            </h5>
                            <span class="badge method-get">GET</span>
                        </div>
                        <div class="card-body">
                            <h6 class="text-muted">Endpoint</h6>
                            <div class="code-block mb-3">GET /api/movies</div>
                            
                            <h6 class="text-muted">Parâmetros</h6>
                            <ul class="list-unstyled">
                                <li><code>title</code> - Filtrar por título</li>
                                <li><code>year</code> - Filtrar por ano</li>
                                <li><code>director</code> - Filtrar por diretor</li>
                                <li><code>per_page</code> - Itens por página</li>
                            </ul>
                            
                            <h6 class="text-muted">Exemplo</h6>
                            <div class="code-block">
                                GET /api/movies?title=Batman&year=2005
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card endpoint-card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>Filme por ID
                            </h5>
                            <span class="badge method-get">GET</span>
                        </div>
                        <div class="card-body">
                            <h6 class="text-muted">Endpoint</h6>
                            <div class="code-block mb-3">GET /api/movies/{id}</div>
                            
                            <h6 class="text-muted">Exemplo</h6>
                            <div class="code-block">
                                GET /api/movies/1
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">
                <i class="fas fa-lightbulb me-3"></i>
                Exemplos de Uso
            </h2>
            
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-code me-2"></i>
                                Exemplos Práticos
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <h6>1. Buscar filmes do Batman</h6>
                                <div class="code-block">
                                    GET /api/movies?title=Batman
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <h6>2. Filmes de 2005</h6>
                                <div class="code-block">
                                    GET /api/movies?year=2005
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <h6>3. Filmes do Christopher Nolan</h6>
                                <div class="code-block">
                                    GET /api/movies?director=Nolan
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <footer class="bg-dark text-light py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>
                        <i class="fas fa-film me-2"></i>
                        OMDb API
                    </h5>
                    <p class="mb-0">API completa para consulta de filmes com dados da OMDb.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h6>Links Úteis</h6>
                    <ul class="list-unstyled">
                        <li><a href="http://127.0.0.1:8000/api/movies" target="_blank" class="text-light">Testar API</a></li>
                        <li><a href="https://www.omdbapi.com/" target="_blank" class="text-light">OMDb API Original</a></li>
                        <li><a href="https://github.com/laravel/laravel" target="_blank" class="text-light">Laravel Framework</a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-3">
            <div class="text-center">
                <small>&copy; 2025 OMDb API - Desenvolvido com Laravel</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 