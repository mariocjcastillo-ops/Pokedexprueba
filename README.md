# Pokédex Application

## Overview
This is a PHP-based Pokédex application that allows users to search and view information about Pokémon. The application uses Bootstrap 5 for styling, jQuery for client-side interactions, and a custom HTTP client (replacing Guzzle) to fetch data from the PokéAPI.

## Features
- Search for Pokémon by name or ID
- Browse Pokémon with pagination
- View detailed information about each Pokémon
- Responsive design that works on all devices

## Technologies Used
- PHP (backend)
- HTML5, CSS3 (frontend)
- Bootstrap 5 (styling framework)
- jQuery (client-side interactions)
- PokéAPI (external data source)

## How to Run the Application

### Prerequisites
- PHP 7.4 or higher
- Composer (optional, if using original Guzzle implementation)

### Steps
1. Download and install PHP from https://www.php.net/downloads
2. If you want to use Guzzle instead of the simplified HTTP client, install Composer from https://getcomposer.org/
3. Navigate to the project directory in your terminal
4. If using Composer, run: `composer install`
5. Start the built-in PHP server: `php -S localhost:8000`
6. Open your browser and go to: http://localhost:8000

### Alternative Setup (if PHP is not available)
If you don't have PHP installed locally:
1. You can use XAMPP which includes Apache, MySQL, and PHP
2. Install XAMPP from https://www.apachefriends.org/
3. Copy the project files to the `htdocs` directory in your XAMPP installation
4. Start Apache through the XAMPP Control Panel
5. Access the application via http://localhost/your-folder-name

## Project Structure
```
Pokedexs/
├── api.php                 # API endpoint to fetch Pokémon data
├── index.php               # Main application page
├── composer.json           # Composer dependencies (if using)
├── src/
│   └── PokemonAPI.php      # PHP class to interact with PokéAPI
├── assets/
│   ├── css/
│   │   └── style.css       # Custom CSS styles
│   └── js/
│       └── script.js       # Client-side JavaScript
└── vendor/                 # Composer dependencies (if using)
    └── autoload.php        # Autoloader
```

## Files Description

### index.php
Main HTML file containing the application interface with Bootstrap layout and jQuery integration.

### api.php
Backend API endpoint that handles requests from the frontend and communicates with the PokéAPI.

### src/PokemonAPI.php
PHP class implementing methods to fetch Pokémon data from the PokéAPI using a simple HTTP client.

### assets/css/style.css
Custom CSS styles to enhance the appearance of the application beyond Bootstrap defaults.

### assets/js/script.js
Client-side JavaScript using jQuery to handle user interactions, search functionality, and displaying data.

## Custom HTTP Client
Since the project was modified to not rely on Composer/Guzzle, a simple HTTP client was implemented using PHP's `file_get_contents()` to fetch data from the PokéAPI. This eliminates the need for external dependencies while maintaining the same functionality.

## API Endpoints
- `GET /api.php?action=getPokemon&identifier={name|id}` - Get a specific Pokémon by name or ID
- `GET /api.php?action=getPokemonList&limit={limit}&offset={offset}` - Get a list of Pokémon with pagination

## Supported Pokémon Types
The CSS includes color coding for all Pokémon types:
- Normal, Fire, Water, Electric, Grass, Ice, Fighting, Poison, Ground, Flying, Psychic, Bug, Rock, Ghost, Dragon, Dark, Steel, Fairy

## Troubleshooting
- If you get "file_get_contents()" errors, make sure your PHP installation allows URL opening (allow_url_fopen setting)
- If the application loads but Pokémon data doesn't appear, check your internet connection and the PokéAPI service status
- If using XAMPP, make sure Apache is running and port 80 is available

Enjoy using your Pokédex to explore the world of Pokémon!