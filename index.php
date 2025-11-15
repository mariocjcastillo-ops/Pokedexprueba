<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokédex - Your Ultimate Pokémon Guide</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container mt-5">
        <header class="text-center mb-5">
            <h1 class="display-4">Pokédex</h1>
            <p class="lead">Your ultimate guide to Pokémon</p>
        </header>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="input-group mb-4">
                    <input type="text" id="searchInput" class="form-control" placeholder="Enter Pokémon name or number..." aria-label="Search Pokémon">
                    <button class="btn btn-primary" type="button" id="searchBtn">Search</button>
                </div>
            </div>
        </div>

        <div class="text-center mb-4">
            <button class="btn btn-outline-secondary me-2" id="prevPage">Previous</button>
            <span id="pageInfo" class="mx-3">Page <span id="currentPage">1</span> of <span id="totalPages">-</span></span>
            <button class="btn btn-outline-secondary ms-2" id="nextPage">Next</button>
        </div>

        <div id="pokedexContainer" class="row">
            <!-- Pokémon cards will be loaded here -->
        </div>

        <div class="text-center mt-4">
            <div class="spinner-border text-primary" role="status" id="loadingSpinner" style="display: none;">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
</body>
</html>