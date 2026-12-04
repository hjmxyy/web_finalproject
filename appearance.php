<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appearance</title>

    <!-- Bootstrap 5 CSS (same CDN as the course notes) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Small tweaks for this page -->
    <link rel="stylesheet" href="css/appearance.css?v=20261202c">
</head>
<body class="bg-dark d-flex justify-content-center align-items-center min-vh-100">

    <div class="card panel shadow" style="width: 280px;">
        <div class="card-body">

            <!-- Title bar -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Appearance</h5>
                <button class="btn btn-sm btn-secondary">hide</button>
            </div>

            <!-- Text -->
            <div class="mb-4">
                <div class="text-secondary small border-bottom pb-1 mb-2">Text</div>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="text" id="textSmall" value="small" checked>
                    <label class="form-check-label" for="textSmall">Small</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="text" id="textStandard" value="standard">
                    <label class="form-check-label" for="textStandard">Standard</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="text" id="textLarge" value="large">
                    <label class="form-check-label" for="textLarge">Large</label>
                </div>
            </div>

            <!-- Width -->
            <div class="mb-4">
                <div class="text-secondary small border-bottom pb-1 mb-2">Width</div>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="width" id="widthStandard" value="standard" checked>
                    <label class="form-check-label" for="widthStandard">Standard</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="width" id="widthWide" value="wide">
                    <label class="form-check-label" for="widthWide">Wide</label>
                </div>
            </div>

            <!-- Color -->
            <div>
                <div class="text-secondary small border-bottom pb-1 mb-2">Color</div>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="color" id="colorAuto" value="auto" checked>
                    <label class="form-check-label" for="colorAuto">Automatic</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="color" id="colorLight" value="light">
                    <label class="form-check-label" for="colorLight">Light</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="color" id="colorDark" value="dark">
                    <label class="form-check-label" for="colorDark">Dark</label>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
