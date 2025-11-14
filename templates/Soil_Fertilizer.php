<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Crop Health Identification</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.0.0/dist/tailwind.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Include Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body style="font-family: 'Roboto', sans-serif; background: linear-gradient(135deg, #9fa4ed, #e8f5e9);">
  <div>
    <?php include "../backend/head.php"; ?>
  </div>

  <header class="py-6 text-center"
    style="background: linear-gradient(90deg, #38b6ff, #2ecc71); box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);">
    <h1 class="text-4xl" style="color: #ffffff; font-weight: bold;">Crop & Fertilizer Prediction Tool</h1>
  </header>

  <div class="text-right p-4">
    <label for="language" class="text-white font-bold">Select Language:</label>
    <select id="language" class="p-2 rounded border border-gray-300">
      <option value="en">English</option>
      <option value="hi">हिन्दी (Hindi)</option>
      <option value="mr">मराठी (Marathi)</option>
    </select>
  </div>

  <section class="py-12">
    <div class="container"
      style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; max-width: 1200px; margin: 0 auto; padding: 20px;">
      <!-- Input Section -->
      <div class="input-section"
        style="background-color: #f33e5684; border: 2px solid #d1fad8; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);">
        <h2 class="text-2xl font-bold mb-6" style="color: #8c0505;">Enter Crop Data</h2>
        <form id="cropForm">
          <div class="mb-5">
            <label for="city" style="color: #131312; font-weight: bold;">City Name:</label>
            <input type="text" id="city" name="city"
              class="w-full mt-1 p-2 rounded-md border border-green-500 focus:ring-2 focus:ring-green-400 focus:outline-none"
              required>
          </div>
          <div class="mb-5">
            <label for="nitrogen" style="color: #131312; font-weight: bold;">Nitrogen (kg/ha):</label>
            <input type="number" id="nitrogen" name="nitrogen"
              class="w-full mt-1 p-2 rounded-md border border-green-500 focus:ring-2 focus:ring-green-400 focus:outline-none"
              required>
          </div>
          <div class="mb-5">
            <label for="phosphorus" style="color: #131312; font-weight: bold;">Phosphorus (kg/ha):</label>
            <input type="number" id="phosphorus" name="phosphorus"
              class="w-full mt-1 p-2 rounded-md border border-green-500 focus:ring-2 focus:ring-green-400 focus:outline-none"
              required>
          </div>
          <div class="mb-5">
            <label for="potassium" style="color: #131312; font-weight: bold;">Potassium (kg/ha):</label>
            <input type="number" id="potassium" name="potassium"
              class="w-full mt-1 p-2 rounded-md border border-green-500 focus:ring-2 focus:ring-green-400 focus:outline-none"
              required>
          </div>
          <div class="mb-5">
            <label for="ph" style="color: #131312; font-weight: bold;">pH Level:</label>
            <input type="number" step="0.01" id="ph" name="ph"
              class="w-full mt-1 p-2 rounded-md border border-green-500 focus:ring-2 focus:ring-green-400 focus:outline-none"
              required>
          </div>
          <div class="mb-5">
            <label for="rainfall" style="color: #131312; font-weight: bold;">Rainfall (mm):</label>
            <input type="number" id="rainfall" name="rainfall"
              class="w-full mt-1 p-2 rounded-md border border-green-500 focus:ring-2 focus:ring-green-400 focus:outline-none"
              required>
          </div>
          <div class="mb-5">
            <label for="temperature" style="color: #131312; font-weight: bold;">Temperature (°C):</label>
            <input type="number" step="0.1" id="temperature" name="temperature"
              class="w-full mt-1 p-2 rounded-md border border-green-500 focus:ring-2 focus:ring-green-400 focus:outline-none"
              disabled>
          </div>
          <!-- Removed Humidity Field -->
          <button type="button" id="predictButton"
            class="bg-gradient-to-r from-green-400 to-blue-500 text-white px-6 py-2 rounded-md shadow-lg hover:from-green-600 hover:to-blue-700">
            Predict
          </button>
        </form>
      </div>

      <!-- Output Section -->
<!-- Output Section -->
<div class="output-section hidden" id="result"
  style="background-color:rgba(201, 219, 202, 0.74); border: 2px solid #d1fad8; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);">

  <div class="result-container"
    style="display: flex; flex-direction: column; align-items: center; justify-content: center;">

    <!-- Heading: Prediction Results -->
    <div class="result-title" style="color:rgba(201, 219, 202, 0.74); font-size: 0rem; font-weight: bold; margin-bottom: 0px;">
    Prediction Results
    </div>

    <!-- Top Prediction and Other Predictions -->
    <div id="cropResult" style="width: 100%; text-align: center; margin-bottom: 20px;">
      <!-- Top 3 crops will be dynamically inserted here -->
    </div>

    <!-- Crop Image -->
    <img id="cropImage" alt="Crop Image" class="rounded"
      style="height: 250px; width: 300px; margin-bottom: 20px; border: 5px solid #10b981; border-radius: 8px;">

    <img id="cropImage1" alt="Crop Image" class="rounded"
      style="height: 200px; width: 250px; margin-bottom: 20px; border: 5px solid #10b981; border-radius: 8px;">

    <img id="cropImage2" alt="Crop Image" class="rounded"
      style="height: 150px; width: 200px; margin-bottom: 20px; border: 5px solid #10b981; border-radius: 8px;">

    <!-- Fertilizer and Usage -->
    <div style="width: 100%; text-align: center; margin-bottom: 20px;">
      <p class="text-lg font-semibold" style="color: #131312; margin-bottom: 10px;">
        <span>Fertilizer:</span> <span id="fertilizerResult"></span>
      </p>
      <p class="text-lg font-semibold" style="color: #131312;">
        <span>Fertilizer Usage:</span> <span id="usageResult"></span>
      </p>
    </div>

    <!-- Organic Alternatives Section -->
    <div class="organic-section" style="width: 100%; max-width: 600px; margin-bottom: 20px;">
      <h3 class="text-xl font-bold mb-4" style="color: #07681f;">Organic Alternatives</h3>
      <ul id="organicAlternatives" class="list-disc pl-5">
        <!-- Organic alternatives will be dynamically inserted here -->
      </ul>
    </div>

    <!-- Visualization Section -->
    <div style="width: 100%; max-width: 500px; margin-bottom: 20px;">
      <canvas id="nutrientChart"></canvas>
    </div>
    <div style="width: 100%; max-width: 300px; margin-bottom: 20px;">
      <canvas id="fertilizerUsageChart"></canvas>
    </div>

    <!-- Download Report Button -->
    <a id="pdfLink" class="download-btn" target="_blank"
      style="background-color: #10b981; color: white; border: 1px solid #047857; padding: 10px 20px; font-size: 1rem; text-align: center; border-radius: 5px; transition: background-color 0.3s;">
      Download Report
    </a>
  </div>
</div>
    </div>
  </section>
  <section>
    <div class="max-w-md mx-auto bg-white rounded-xl shadow-md overflow-hidden md:max-w-2xl my-6">
      <div class="p-6">
        <h2 class="text-xl font-bold text-center text-green-700 mb-4">How to Use This Tool</h2>
        <p class="text-gray-700 mb-2"><strong>Step 1:</strong> Enter your city name to fetch environmental data.</p>
        <p class="text-gray-700 mb-2"><strong>Step 2:</strong> Fill in the required crop data (Nitrogen, Phosphorus,
          Potassium, pH, and Rainfall).</p>
        <p class="text-gray-700 mb-2"><strong>Step 3:</strong> Click the "Predict" button to generate recommendations.
        </p>
        <p class="text-gray-700 mb-2"><strong>Step 4:</strong> View the predicted crop, recommended fertilizer, and
          organic alternatives.</p>
        <p class="text-gray-700"><strong>Step 5:</strong> Download the report for future reference.</p>
      </div>
    </div>
  </section>

  <script>
    // Fetch weather and crop data when city is entered
    $('#city').on('blur', function () {
      const city = $('#city').val();
      if (city) {
        // Fetch weather data
        $.ajax({
          url: 'fetch_environment.php',
          type: 'GET',
          dataType: 'json',
          data: { city: city },
          success: function (response) {
            if (response.cod === 200) {
              $('#temperature').val(response.main.temp);
            } else {
              // alert('Error fetching weather data: ' + response.message);
            }
          },
          error: function (xhr, status, error) {
            // alert('An error occurred while fetching weather data: ' + error);
          }
        });

        // Fetch crop data from Flask backend
        $.ajax({
          url: 'http://127.0.0.1:5000/fetch_crop_data',
          type: 'GET',
          dataType: 'json',
          data: { city: city },
          success: function (response) {
            if (response.error) {
              // alert(response.error);
            } else {
              $('#nitrogen').val(response.nitrogen);
              $('#phosphorus').val(response.phosphorus);
              $('#potassium').val(response.potassium);
              $('#ph').val(response.ph);
              $('#rainfall').val(response.rainfall);
              $('#temperature').val(response.temperature);
            }
          },
          error: function (xhr, status, error) {
            // alert('An error occurred while fetching crop data: ' + error);
          }
        });
      }
    });

    // Predict button click handler
    $('#predictButton').on('click', function () {
      const city = $('#city').val();
      const formData = {
        city: city,
        nitrogen: $('#nitrogen').val(),
        phosphorus: $('#phosphorus').val(),
        potassium: $('#potassium').val(),
        ph: $('#ph').val(),
        rainfall: $('#rainfall').val(),
        temperature: $('#temperature').val()
      };

      $.ajax({
        url: 'http://127.0.0.1:5000/predict_fertilizer',
        type: 'POST',
        dataType: 'json',
        data: formData,
        success: function (response) {
          $('#result').removeClass('hidden');

          // Display top 3 crops
          const top3Crops = response.top_3_crops;
          const top3Probs = response.top_3_probs;
          let cropResultsHtml = `
            <div style="text-align: center; margin-bottom: 20px;">
              <p class="text-xl font-bold" style="color: #07681f; margin-bottom: 10px;">
                <span>Top Prediction:</span> ${top3Crops[0]} (${(top3Probs[0] * 100).toFixed(2)}%)
              </p>
              <p class="text-lg" style="color: #131312;">
                <span>Other Predictions:</span> ${top3Crops[1]} (${(top3Probs[1] * 100).toFixed(2)}%), ${top3Crops[2]} (${(top3Probs[2] * 100).toFixed(2)}%)
              </p>
            </div>
          `;
          $('#cropResult').html(cropResultsHtml);

          // Display fertilizer and usage
          $('#fertilizerResult').text(response.fertilizer);
          $('#usageResult').text(response.fertilizer_usage);

          // Update Organic Alternatives
          updateOrganicAlternatives(response.fertilizer);

          // Update Visualizations
          updateCharts(formData, parseFloat(response.fertilizer_usage));

          // Update PDF link
          $('#pdfLink').attr('href', `http://127.0.0.1:5000/static/pdf_reports/${response.pdf_filename}`);

          // Update Crop Image
          const cropImage = top3Crops[0].toLowerCase().replace(/ /g, '_') + '.jpg';
          $('#cropImage').attr('src', `http://127.0.0.1:5000/static/crop_images/${cropImage}`);
          const cropImage1 = top3Crops[1].toLowerCase().replace(/ /g, '_') + '.jpg';
          $('#cropImage1').attr('src', `http://127.0.0.1:5000/static/crop_images/${cropImage1}`);
          const cropImage2 = top3Crops[2].toLowerCase().replace(/ /g, '_') + '.jpg';
          $('#cropImage2').attr('src', `http://127.0.0.1:5000/static/crop_images/${cropImage2}`);
        },
        error: function (xhr, status, error) {
          alert('An error occurred: ' + error);
        }
      });
    });

    // Function to update organic alternatives
    function updateOrganicAlternatives(fertilizer) {
      const organicAlternatives = {
        'Urea': {
          alternatives: ['Compost', 'Manure', 'Vermicompost', 'Neem Cake', 'Fish Emulsion'],
          description: {
            en: 'These provide a slow release of nitrogen and improve soil health.',
            hi: 'ये नाइट्रोजन का धीमी गति से रिलीज प्रदान करते हैं और मिट्टी के स्वास्थ्य में सुधार करते हैं।',
            mr: 'हे नायट्रोजनची हळूहळू सोडण्याची क्षमता प्रदान करतात आणि मातीच्या आरोग्यात सुधारणा करतात.'
          }
        },
        'DAP': {
          alternatives: ['Bone Meal', 'Rock Phosphate', 'Fish Meal'],
          description: {
            en: 'These are rich in phosphorus and help in root development.',
            hi: 'ये फास्फोरस से भरपूर होते हैं और जड़ विकास में मदद करते हैं।',
            mr: 'हे फॉस्फरसने समृद्ध आहेत आणि मुळांच्या विकासात मदत करतात.'
          }
        },
        'MOP': {
          alternatives: ['Wood Ash', 'Banana Peel Compost', 'Kelp Meal'],
          description: {
            en: 'These provide potassium naturally and enhance plant growth.',
            hi: 'ये प्राकृतिक रूप से पोटेशियम प्रदान करते हैं और पौधों के विकास को बढ़ाते हैं।',
            mr: 'हे नैसर्गिकरित्या पोटॅशियम प्रदान करतात आणि वनस्पतींच्या वाढीस चालना देतात.'
          }
        },
        'SSP': {
          alternatives: ['Bone Meal', 'Rock Phosphate', 'Gypsum'],
          description: {
            en: 'These improve phosphorus availability for plants.',
            hi: 'ये पौधों के लिए फास्फोरस की उपलब्धता में सुधार करते हैं।',
            mr: 'हे वनस्पतींसाठी फॉस्फरसची उपलब्धता सुधारतात.'
          }
        },
        'Magnesium Sulphate': {
          alternatives: ['Dolomite Lime', 'Kelp Meal', 'Green Sand'],
          description: {
            en: 'These provide magnesium for chlorophyll production.',
            hi: 'ये क्लोरोफिल उत्पादन के लिए मैग्नीशियम प्रदान करते हैं।',
            mr: 'हे क्लोरोफिल उत्पादनासाठी मॅग्नेशियम प्रदान करतात.'
          }
        },
        'Chelated Micronutrients': {
          alternatives: ['Seaweed Extract', 'Humic Acid', 'Compost Tea'],
          description: {
            en: 'These enhance soil microbial activity and micronutrient availability.',
            hi: 'ये मिट्टी की सूक्ष्मजीव गतिविधि और सूक्ष्म पोषक तत्वों की उपलब्धता को बढ़ाते हैं।',
            mr: 'हे मातीतील सूक्ष्मजीवांची क्रियाशीलता आणि सूक्ष्म पोषक तत्वांची उपलब्धता वाढवतात.'
          }
        }
      };

      const selectedLang = $("#language").val();
      const alternatives = organicAlternatives[fertilizer] || {
        alternatives: ['No organic alternatives available'],
        description: {
          en: 'No description available.',
          hi: 'कोई विवरण उपलब्ध नहीं है।',
          mr: 'वर्णन उपलब्ध नाही.'
        }
      };

      const organicList = $('#organicAlternatives');
      organicList.empty();

      // Add alternatives
      alternatives.alternatives.forEach(alt => {
        organicList.append(`<li>${alt}</li>`);
      });

      // Add description
      organicList.append(`<li><strong>Description:</strong> ${alternatives.description[selectedLang]}</li>`);
    }

    // Function to update charts
    function updateCharts(formData, fertilizerUsage) {
      // Nutrient Levels Chart (Bar Chart)
      const nutrientCtx = document.getElementById('nutrientChart').getContext('2d');
      new Chart(nutrientCtx, {
        type: 'bar',
        data: {
          labels: ['Nitrogen', 'Phosphorus', 'Potassium'],
          datasets: [{
            label: 'Nutrient Levels (kg/ha)',
            data: [formData.nitrogen, formData.phosphorus, formData.potassium],
            backgroundColor: ['#38b6ff', '#2ecc71', '#ff6384'],
            borderColor: ['#38b6ff', '#2ecc71', '#ff6384'],
            borderWidth: 3
          }]
        },
        options: {
          scales: {
            y: {
              beginAtZero: true
            }
          }
        }
      });

      // Fertilizer Usage Chart (Pie Chart)
      const fertilizerCtx = document.getElementById('fertilizerUsageChart').getContext('2d');
      // new Chart(fertilizerCtx, {
      //   type: 'pie',
      //   data: {
      //     labels: ['Fertilizer Usage', 'Remaining'],
      //     datasets: [{
      //       label: 'Fertilizer Usage (kg/ha)',
      //       data: [fertilizerUsage, 100 - fertilizerUsage], // Assuming 100 is the max usage
      //       backgroundColor: ['#ffcc00', '#cccccc'],
      //       borderWidth: 1
      //     }]
      //   }
      // });
    }

    $(document).ready(function () {
      const storedLang = localStorage.getItem("selectedLanguage") || "en"; // Default to 'en' if not found
      $("#language").val(storedLang);
      updateTranslations(storedLang);

      // Handle language change event
      $("#language").on("change", function () {
        const selectedLang = $(this).val();
        localStorage.setItem("selectedLanguage", selectedLang);
        updateTranslations(selectedLang); // Update translations on language switch
      });
    });

    // Translation logic
    function updateTranslations(language) {
      const translations = {
        en: {
          'cropData': 'Enter Crop Data',
          'city': 'City Name',
          'nitrogen': 'Nitrogen (kg/ha)',
          'phosphorus': 'Phosphorus (kg/ha)',
          'potassium': 'Potassium (kg/ha)',
          'ph': 'pH Level',
          'rainfall': 'Rainfall (mm)',
          'temperature': 'Temperature (°C)',
          'predictButton': 'Predict',
          'resultTitle': 'Prediction Results',
          'crop': 'Crop',
          'fertilizer': 'Fertilizer',
          'fertilizerUsage': 'Fertilizer Usage',
          'organicAlternatives': 'Organic Alternatives'
        },
        hi: {
          'cropData': 'क्रॉप डेटा दर्ज करें',
          'city': 'शहर का नाम',
          'nitrogen': 'नाइट्रोजन (किग्रा/हेक्टेयर)',
          'phosphorus': 'फास्फोरस (किग्रा/हेक्टेयर)',
          'potassium': 'पोटेशियम (किग्रा/हेक्टेयर)',
          'ph': 'पीएच स्तर',
          'rainfall': 'वर्षा (मिमी)',
          'temperature': 'तापमान (°C)',
          'predictButton': 'भविष्यवाणी करें',
          'resultTitle': 'भविष्यवाणी परिणाम',
          'crop': 'फसल',
          'fertilizer': 'उर्वरक',
          'fertilizerUsage': 'उर्वरक उपयोग',
          'organicAlternatives': 'जैविक विकल्प'
        },
        mr: {
          'cropData': 'पिक डेटा भरा',
          'city': 'शहराचे नाव',
          'nitrogen': 'नायट्रोजन (किग्रा/हेक्टेयर)',
          'phosphorus': 'फॉस्फरस (किग्रा/हेक्टेयर)',
          'potassium': 'पोटॅशियम (किग्रा/हेक्टेयर)',
          'ph': 'पीएच पातळी',
          'rainfall': 'पाऊस (मिमी)',
          'temperature': 'तापमान (°C)',
          'predictButton': 'भविष्यवाणी करा',
          'resultTitle': 'भविष्यवाणी परिणाम',
          'crop': 'पीक',
          'fertilizer': 'खत',
          'fertilizerUsage': 'खत वापर',
          'organicAlternatives': 'सेंद्रिय पर्याय'
        }
      };

      const langData = translations[language];
      $('label[for="cropData"]').text(langData.cropData);
      $('label[for="city"]').text(langData.city);
      $('label[for="nitrogen"]').text(langData.nitrogen);
      $('label[for="phosphorus"]').text(langData.phosphorus);
      $('label[for="potassium"]').text(langData.potassium);
      $('label[for="ph"]').text(langData.ph);
      $('label[for="rainfall"]').text(langData.rainfall);
      $('label[for="temperature"]').text(langData.temperature);
      $('#predictButton').text(langData.predictButton);
      $('.result-title').text(langData.resultTitle);
      $('#cropResult').prev().text(langData.crop);
      $('#fertilizerResult').prev().text(langData.fertilizer);
      $('#usageResult').prev().text(langData.fertilizerUsage);
      $('.organic-section h3').text(langData.organicAlternatives);
    }
  </script>
  <script>
    $(document).ready(function () {
      $('#city').on('blur', function () {
        const city = $('#city').val().trim();
        if (city) {
          $.ajax({
            url: 'fetch_environment.php', // Ensure this points to your PHP file
            method: 'GET',
            data: { city: city },
            dataType: 'json',
            success: function (response) {
              if (!response.error) {
                const data = response;
                $('#nitrogen').val(data.Nitrogen);
                $('#phosphorus').val(data.Phosphorus);
                $('#potassium').val(data.Potassium);
                $('#ph').val(data.pH);
                $('#rainfall').val(data.Rainfall);
                $('#temperature').val(data.temperature); // Fill temperature from API
              } else {
                alert(response.error);
              }
            },
            error: function () {
              alert('Error fetching data. Please try again.');
            }
          });
        }
      });
    });
  </script>

</body>

</html>