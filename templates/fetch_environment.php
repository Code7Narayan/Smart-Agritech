<?php
header('Content-Type: application/json');

$apiKey = "2502830735e96d3b5f7a439d78a4f866";

// Read city name from GET request
$city = $_GET['city'] ?? '';

if (empty($city)) {
    echo json_encode(['error' => 'City name is required']);
    exit;
}

// Load CSV file (Ensure the file exists in the correct path)
$csvFile = __DIR__ . "/../Crop_and_fertilizer_with_usage.csv";
if (!file_exists($csvFile)) {
    echo json_encode(['error' => 'CSV file not found']);
    exit;
}

// Open CSV file and search for the city
$handle = fopen($csvFile, "r");
if ($handle === false) {
    echo json_encode(['error' => 'Failed to open CSV file']);
    exit;
}

$data = [];
$header = fgetcsv($handle); // Read the header row

while (($row = fgetcsv($handle)) !== false) {
    if (strcasecmp(trim($row[0]), trim($city)) === 0) { // Assuming City is in the first column
        $data = array_combine(array_map('trim', $header), array_map('trim', $row));
        break;
    }
}
fclose($handle);

if (empty($data)) {
    echo json_encode(['error' => 'City not found in CSV']);
    exit;
}

// Fetch temperature from OpenWeatherMap API
$weatherUrl = "https://api.openweathermap.org/data/2.5/weather?q=" . urlencode($city) . "&units=metric&appid=" . $apiKey;
$weatherResponse = file_get_contents($weatherUrl);

if ($weatherResponse === false) {
    echo json_encode(['error' => 'Failed to fetch weather data']);
    exit;
}

$weatherData = json_decode($weatherResponse, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['error' => 'Invalid weather data received']);
    exit;
}

$data['temperature'] = $weatherData['main']['temp'] ?? 'N/A';

echo json_encode($data);
?>