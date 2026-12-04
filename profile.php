<?php
$activePage = 'profile';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Profile</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body class="w3-light-grey">

    <?php
    if (is_file(__DIR__ . '/sidebar.php')) {
        include __DIR__ . '/sidebar.php';
    }
    ?>

    <main id="pageContent" class="w3-container w3-padding-large" style="margin-left:250px">
        <div class="w3-content">
            <h2 class="w3-text-dark-grey">Register Profile</h2>
            <p class="w3-text-grey">Enter profile, address, contact and tax information.</p>
        </div>
        <div id="profileApp" class="w3-content"></div>
    </main>

    <script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>

    <script src="vue/components/FormButton.js"></script>
    <script src="vue/components/FormCard.js"></script>
    <script src="vue/components/FormCheckbox.js"></script>
    <script src="vue/components/FormGroup.js"></script>
    <script src="vue/components/FormInput.js"></script>
    <script src="vue/components/FormLabel.js"></script>
    <script src="vue/components/FormRadio.js"></script>
    <script src="vue/components/FormSection.js"></script>
    <script src="vue/components/FormSelect.js"></script>
    <script src="vue/components/FormSwitch.js"></script>
    <script src="vue/components/FormTextarea.js"></script>

    <script src="js/profile.js"></script>
    <script src="vue/profile-app.js"></script>

    <script src="js/sidebar.js"></script>
</body>
</html>