<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crop Disease Identification</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.0.0/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body style="font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #9fa4ed, #e8f5e9);">
    <div>
        <?php include "../backend/head.php"; ?>
    </div>

    <header
        style="background: linear-gradient(90deg, #38b6ff, #2ecc71); box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); text-align: center; padding: 24px; color: white;">
        <div style="position: absolute; top: 20px; right: 20px;">
        </div>
        <h1 style="font-weight: 700; color: #ffffff; font-size: 1.875rem;">Crop Disease Identification</h1>
        <p style="font-size: 1.125rem;">Upload a crop image to detect diseases and get solutions</p>
    </header>
    <div class="text-right p-4">
        <label for="language" class="text-white font-bold">Select Language:</label>
        <select id="language" class="p-2 rounded border border-gray-300 text-gray-700">
            <option value="en">English</option>
            <option value="hi">हिन्दी (Hindi)</option>
            <option value="mr">मराठी (Marathi)</option>
        </select>
    </div>

    <section
        style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; max-width: 1200px; margin: 30px auto; padding: 20px;">
        <!-- Input Section -->
        <form id="uploadForm" enctype="multipart/form-data"
            style="background: #ffffff; border-radius: 16px; padding: 30px; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1); transition: transform 0.3s;">
            <h2 id="heading" style="font-size: 1.5rem; color: #2c3e50; margin-bottom: 15px; font-weight: 700;">Upload
                Crop Image</h2>
            <div style="margin-bottom: 16px;">
                <label for="cropImage"
                    style="font-weight: 600; color: #2c3e50; margin-bottom: 8px; display: block;">Select Image:</label>
                <input type="file" id="cropImage" name="cropImage" accept="image/*" required
                    style="border: 2px solid #dce775; padding: 12px; border-radius: 8px; background: #fafafa; transition: border-color 0.3s; width: 100%;">
                <img id="imagePreview" src="" alt="Image Preview"
                    style="margin-top: 16px; max-width: 100%; border-radius: 8px; display: none;">
            </div>
            <button type="button" id="detectButton"
                style="background-color: #38b6ff; color: white; padding: 8px 16px; border-radius: 8px; font-weight: bold; transition: background-color 0.3s;">Upload
                and Detect</button>
        </form>

        <!-- Output Section -->
        <div id="resultSection"
            style="background: #ffffff; border-radius: 16px; padding: 30px; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1); transition: transform 0.3s; display: none;">
            <h2 style="font-size: 1.8rem; font-weight: bold; color: #388e3c; margin-bottom: 15px;">Prediction Results
            </h2>
            <div
                style="text-align: left; border-left: 4px solid #388e3c; padding: 15px 20px; background: #f4f9f4; border-radius: 8px; margin: 20px 0;">
                <p id="diseaseResult" style="color: #6a1b9a; font-weight: 500; margin: 5px 0;"><strong>Disease:</strong>
                    Loading...</p>
                <p id="symptomsResult" style="color: #6a1b9a; font-weight: 500; margin: 5px 0;">
                    <strong>Symptoms:</strong> Loading...
                </p>
                <p id="solutionResult" style="color: #6a1b9a; font-weight: 500; margin: 5px 0;">
                    <strong>Solution:</strong> Loading...
                </p>
                <p id="pesticideResult" style="color: #6a1b9a; font-weight: 500; margin: 5px 0;">
                    <strong>Pesticide:</strong> Loading...
                </p>
            </div>
            <a id="pdfLink" href="#" style="font-size: 1rem; color: #3498db; font-weight: 600;">Download Report</a>
        </div>
        <div
            style="background: #ffffff; border-radius: 16px; padding: 30px; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);">
            <h2 id="stepsTitle" style="font-size: 1.5rem; color: #2c3e50; margin-bottom: 15px; font-weight: 700;">How to
                Use This Page</h2>
            <p id="step1" style="color: #2c3e50; margin-bottom: 10px;">
                <strong id="step1Title">Step 1:</strong> Select an image of the crop you want to analyze by clicking on
                the "Select
                Image" button.
            </p>
            <p id="step2" style="color: #2c3e50; margin-bottom: 10px;">
                <strong id="step2Title">Step 2:</strong> Click on the "Upload and Detect" button to upload the image and
                get the disease
                prediction.
            </p>
            <p id="step3" style="color: #2c3e50; margin-bottom: 10px;">
                <strong id="step3Title">Step 3:</strong> View the results, including the disease name, symptoms,
                solution, and
                recommended pesticide.
            </p>
            <p id="step4" style="color: #2c3e50; margin-bottom: 10px;">
                <strong id="step4Title">Step 4:</strong> Download the detailed report by clicking on the "Download
                Report" link.
            </p>
        </div>

    </section>

    <div style="height: auto;">
        <?php include "../footer.php"; ?>
    </div>
</body>
<script>
    function updateTranslations(lang) {
        $.getJSON("languages.json", function (data) {
            const translations = data[lang];

            // Updating translations for other sections (e.g., header, prediction results, etc.)
            $("form h2").text(translations.title);
            $("header p").text(translations.subtitle);
            $("h2:contains('Upload Crop Image')").text(translations.upload);
            $("label[for='cropImage']").text(translations.select_image);
            $("#detectButton").text(translations.upload_detect);
            $("h2:contains('Prediction Results')").text(translations.prediction_results);
            $("#diseaseResult").html(`<strong>${translations.disease}</strong>`);
            $("#symptomsResult").html(`<strong>${translations.symptoms}</strong>`);
            $("#solutionResult").html(`<strong>${translations.solution}</strong>`);
            $("#pesticideResult").html(`<strong>${translations.pesticide}</strong>`);
            $("#pdfLink").text(translations.download_report);

            // Call the separate function for translating the steps
            translateSteps(translations);
        });
    }

    // Separate function to handle translation of the Steps section
    function translateSteps(translations) {
        $("#stepsTitle").text(translations.steps_title);
        $("#step1Title").text(translations.step1_title);
        $("#step1").html(`<strong>${translations.step1_title}:</strong> ${translations.step1_text}`);
        $("#step2Title").text(translations.step2_title);
        $("#step2").html(`<strong>${translations.step2_title}:</strong> ${translations.step2_text}`);
        $("#step3Title").text(translations.step3_title);
        $("#step3").html(`<strong>${translations.step3_title}:</strong> ${translations.step3_text}`);
        $("#step4Title").text(translations.step4_title);
        $("#step4").html(`<strong>${translations.step4_title}:</strong> ${translations.step4_text}`);
    }


    $(document).ready(function () {
        const storedLang = localStorage.getItem("selectedLanguage") || "en";
        $("#language").val(storedLang);
        updateTranslations(storedLang);

        $("#language").on("change", function () {
            const selectedLang = $(this).val();
            localStorage.setItem("selectedLanguage", selectedLang);
            updateTranslations(selectedLang);
        });

        $('#cropImage').on('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onloadend = () => {
                    $('#imagePreview').attr('src', reader.result).show();
                };
                reader.readAsDataURL(file);
            }
        });

        $('#detectButton').on('click', function () {
            const fileInput = $('#cropImage')[0].files[0];
            if (!fileInput) {
                alert('Please select an image to upload.');
                return;
            }

            const formData = new FormData();
            formData.append('cropImage', fileInput);

            $.ajax({
                url: 'http://127.0.0.1:5000/predict_disease',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    if (response.error) {
                        alert(`Error: ${response.error}`);
                        return;
                    }

                    $('#resultSection').show();
                    $('#diseaseResult').text(`Disease: ${response.disease}`);
                    $('#symptomsResult').text(`Symptoms: ${response.symptoms}`);
                    $('#solutionResult').text(`Solution: ${response.solution}`);
                    $('#pesticideResult').text(`Pesticide: ${response.pesticide}`);
                    $('#pdfLink').attr('href', `http://127.0.0.1:5000/static/reports/${response.pdf_filename}`).text('Download Report');
                },
                error: function (xhr, status, error) {
                    console.error(`Error ${xhr.status}: ${xhr.responseText || error}`);
                    alert('An error occurred while processing your request. Please try again.');
                }
            });
        });
    });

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
</script>

</html>