<?php
// API Configuration for MaatriSetu
// IMPORTANT: Keep this file secure and never commit API keys to version control

// Google Places API Configuration
// Set these environment variables or update with your actual API keys
define('GOOGLE_PLACES_API_KEY', $_ENV['GOOGLE_PLACES_API_KEY'] ?? 'AIzaSyAXuzShHLHC1U3quVWfz7k4zcurua9ffAY');
define('GOOGLE_GEOCODING_API_KEY', $_ENV['GOOGLE_GEOCODING_API_KEY'] ?? 'AIzaSyCTGHrEW2mnno-dKbd1coxD2FDjB4FtWOU');

// API Endpoints
define('GOOGLE_PLACES_NEARBY_URL', 'https://maps.googleapis.com/maps/api/place/nearbysearch/json');
define('GOOGLE_GEOCODING_URL', 'https://maps.googleapis.com/maps/api/geocode/json');
define('OVERPASS_API_URL', 'https://overpass-api.de/api/interpreter');

// Search Configuration
define('DEFAULT_SEARCH_RADIUS', 5000); // 5km in meters
define('MAX_RESULTS', 6); // Limit to 5-6 hospitals for better user experience
// Gemini AI API Configuration
// Set GEMINI_API_KEY environment variable or update with your actual API key
define('GEMINI_API_KEY', $_ENV['GEMINI_API_KEY'] ?? 'AIzaSyC_nuHUQCoi7WbM6Q9kh6Iqwmqe463X2XI');
define('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1/models/gemini-2.0-flash:generateContent'); 
// Hospital/Healthcare facility types for Google Places
$healthcare_types = [
    'hospital',
    'health',
    'clinic',
    'pharmacy',
    'physiotherapist',
    'doctor'
];

// OpenStreetMap healthcare amenities
$osm_healthcare_amenities = [
    'hospital',
    'clinic',
    'doctors',
    'pharmacy',
    'health_post',
    'nursing_home'
];