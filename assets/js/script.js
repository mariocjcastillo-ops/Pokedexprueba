$(document).ready(function() {
    // Configuration
    const POKEMON_PER_PAGE = 20;
    let currentPage = 1;
    let totalPokemon = 0;
    let currentSearch = null;

    // Initialize the application
    loadPokemonList(currentPage);

    // Event listeners
    $('#searchBtn').on('click', function() {
        const searchTerm = $('#searchInput').val().trim();
        if (searchTerm) {
            searchPokemon(searchTerm);
        }
    });

    $('#searchInput').on('keypress', function(e) {
        if (e.which === 13) { // Enter key
            const searchTerm = $(this).val().trim();
            if (searchTerm) {
                searchPokemon(searchTerm);
            }
        }
    });

    $('#prevPage').on('click', function() {
        if (currentPage > 1) {
            currentPage--;
            if (currentSearch) {
                searchPokemon(currentSearch, currentPage);
            } else {
                loadPokemonList(currentPage);
            }
        }
    });

    $('#nextPage').on('click', function() {
        const maxPage = Math.ceil(totalPokemon / POKEMON_PER_PAGE);
        if (currentPage < maxPage) {
            currentPage++;
            if (currentSearch) {
                searchPokemon(currentSearch, currentPage);
            } else {
                loadPokemonList(currentPage);
            }
        }
    });

    // Functions
    function showLoading() {
        $('#loadingSpinner').show();
    }

    function hideLoading() {
        $('#loadingSpinner').hide();
    }

    function displayPokemonList(pokemonList) {
        const container = $('#pokedexContainer');
        container.empty();

        if (pokemonList.length === 0) {
            container.html('<div class="col-12"><p class="text-center">No Pokémon found</p></div>');
            return;
        }

        pokemonList.forEach(pokemon => {
            const card = `
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 pokemon-card">
                        <img src="${pokemon.image}" class="card-img-top" alt="${pokemon.name}" onerror="this.src='https://via.placeholder.com/200x200?text=No+Image'">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">#${pokemon.id} ${pokemon.name}</h5>
                            <button class="btn btn-outline-primary view-details mt-auto" data-id="${pokemon.id}">View Details</button>
                        </div>
                    </div>
                </div>
            `;
            container.append(card);
        });

        // Add event listeners to the new buttons
        $('.view-details').on('click', function() {
            const pokemonId = $(this).data('id');
            showPokemonDetails(pokemonId);
        });
    }

    function loadPokemonList(page) {
        showLoading();
        
        const offset = (page - 1) * POKEMON_PER_PAGE;
        
        $.ajax({
            url: 'api.php',
            method: 'GET',
            data: {
                action: 'getPokemonList',
                limit: POKEMON_PER_PAGE,
                offset: offset
            },
            success: function(response) {
                if (response.error) {
                    console.error('Error:', response.error);
                    return;
                }
                
                displayPokemonList(response.results);
                totalPokemon = response.count;
                currentSearch = null;
                
                // Update pagination info
                $('#currentPage').text(page);
                $('#totalPages').text(Math.ceil(totalPokemon / POKEMON_PER_PAGE));
                
                hideLoading();
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                hideLoading();
            }
        });
    }

    function searchPokemon(name, page = 1) {
        showLoading();
        
        currentSearch = name;
        currentPage = page;
        
        $.ajax({
            url: 'api.php',
            method: 'GET',
            data: {
                action: 'getPokemon',
                identifier: name
            },
            success: function(response) {
                hideLoading();
                
                if (response.error) {
                    alert('Pokemon not found: ' + response.error);
                    return;
                }
                
                // Display the single Pokémon
                displayPokemonList([{
                    id: response.id,
                    name: response.name,
                    image: response.image
                }]);
                
                $('#currentPage').text('1');
                $('#totalPages').text('1');
            },
            error: function(xhr, status, error) {
                hideLoading();
                console.error('AJAX Error:', error);
                alert('Error searching for Pokémon');
            }
        });
    }

    function showPokemonDetails(id) {
        showLoading();
        
        $.ajax({
            url: 'api.php',
            method: 'GET',
            data: {
                action: 'getPokemon',
                identifier: id
            },
            success: function(response) {
                hideLoading();
                
                if (response.error) {
                    alert('Error: ' + response.error);
                    return;
                }
                
                // Create modal with details
                const modalHtml = `
                    <div class="modal fade" id="pokemonModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-4">#${response.id} ${response.name}</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6 text-center">
                                            <img src="${response.image}" class="img-fluid" alt="${response.name}" style="max-height: 300px;">
                                        </div>
                                        <div class="col-md-6">
                                            <h5>Details</h5>
                                            <ul class="list-unstyled">
                                                <li><strong>Height:</strong> ${response.height} m</li>
                                                <li><strong>Weight:</strong> ${response.weight} kg</li>
                                                <li><strong>Types:</strong> ${response.types.join(', ')}</li>
                                                <li><strong>Abilities:</strong> ${response.abilities.join(', ')}</li>
                                            </ul>
                                            
                                            <h5>Stats</h5>
                                            <ul class="list-unstyled">
                                                <li><strong>HP:</strong> ${response.stats.hp}</li>
                                                <li><strong>Attack:</strong> ${response.stats.attack}</li>
                                                <li><strong>Defense:</strong> ${response.stats.defense}</li>
                                                <li><strong>Sp. Atk:</strong> ${response.stats['special-attack']}</li>
                                                <li><strong>Sp. Def:</strong> ${response.stats['special-defense']}</li>
                                                <li><strong>Speed:</strong> ${response.stats.speed}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                // Remove any existing modal and append new one
                $('#pokemonModal').remove();
                $('body').append(modalHtml);
                
                // Show the modal
                const modal = new bootstrap.Modal(document.getElementById('pokemonModal'));
                modal.show();
                
                // Remove modal from DOM when hidden
                $('#pokemonModal').on('hidden.bs.modal', function () {
                    $(this).remove();
                });
            },
            error: function(xhr, status, error) {
                hideLoading();
                console.error('AJAX Error:', error);
                alert('Error loading Pokémon details');
            }
        });
    }
});