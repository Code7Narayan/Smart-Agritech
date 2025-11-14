<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Weather Data</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      margin: 50px;
    }
    #result {
      white-space: pre-wrap;
      background: #f4f4f4;
      padding: 15px;
      border-radius: 5px;
      text-align: left;
      display: inline-block;
      max-width: 500px;
    }
  </style>
</head>
<body>
  <h2>Weather Data</h2>

  <!-- City Selection -->
  <label for="city">Enter City:</label>
  <input type="text" id="city" placeholder="e.g., Mumbai">
  <button onclick="getEnvironmentalData()">Get Weather</button>

  <!-- Weather Data Display -->
  <pre id="result">Weather data will appear here...</pre>

  <script>
    async function getEnvironmentalData() {
      const city = document.getElementById("city").value || "London"; // Default to London
      const url = 'fetch_environment.php?city=' + encodeURIComponent(city); // Corrected URL construction

      try {
        const response = await fetch(url); // Fetch weather data
        const data = await response.json();

        console.log(data); // Debug in console

        if (data.cod !== 200) {
          document.getElementById("result").innerText = "Error: " + (data.message || "Invalid City");
          return;
        }

        // Format the weather information
        const output = 
`City: ${data.name}
Temperature: ${data.main.temp}°C
Humidity: ${data.main.humidity}%
Weather: ${data.weather[0].description}
Wind Speed: ${data.wind.speed} m/s`;
        document.getElementById("result").innerText = output;
      } catch (error) {
        console.error("Error fetching data:", error);
        document.getElementById("result").innerText = "Failed to fetch data.";
      }
    }
  </script>
</body>
</html>
