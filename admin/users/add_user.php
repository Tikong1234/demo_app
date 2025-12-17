<!DOCTYPE html>
<html>
<head>
  <title>jQM Form</title>

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="../../css/themes/default/jquery.mobile-1.4.5.min.css"/>
  <script src="../../js/jquery.js"></script>
  <script src="../../js/jquery.mobile-1.4.5.min.js"></script>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
<div data-role="page">
  <div data-role="header" data-position="fixed">
    <a href="manage_users.php" target="_self"
       class="ui-btn ui-corner-all ui-icon-back ui-btn-icon-left">Back</a>
    <h1>jQM Form Controls</h1>
  </div>

  <div role="main" class="ui-content">
    <h2>Form Element</h2>

    <!-- IMPORTANT: data-ajax="false" -->
    <form method="post" action="insert.php" data-ajax="false">

      <label>Last Name:</label>
      <input type="text" name="lastname" required>

      <label>First Name:</label>
      <input type="text" name="firstname" required>

      <label>Middle Name:</label>
      <input type="text" name="middlename" required>

      <label>Occupation:</label>
      <textarea name="occupation"></textarea>

      <label>Birthdate:</label>
      <input type="date" name="birthdate" required>

      <fieldset data-role="controlgroup">
  <legend>Gender</legend>

  <input type="radio" name="gender" id="gender-male" value="Male" required>
  <label for="gender-male">Male</label>

  <input type="radio" name="gender" id="gender-female" value="Female">
  <label for="gender-female">Female</label>
</fieldset>

<fieldset data-role="controlgroup">
  <legend>Favorite Colors</legend>

  <input type="checkbox" name="fav_color[]" id="color-red" value="Red">
  <label for="color-red">Red</label>

  <input type="checkbox" name="fav_color[]" id="color-green" value="Green">
  <label for="color-green">Green</label>

  <input type="checkbox" name="fav_color[]" id="color-blue" value="Blue">
  <label for="color-blue">Blue</label>
</fieldset>


      <input type="submit" value="Submit">

    </form>
  </div>

  <div data-role="footer" data-position="fixed">
    <h1>[Marfa]</h1>
  </div>
</div>
</body>
</html>
