<!DOCTYPE html>
<html>
<head>
  <title>jQuery Mobile Table</title>

  <!-- FIXED viewport -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="../../css/themes/default/jquery.mobile-1.4.5.min.css"/>
  <script src="../../js/jquery.js"></script>
  <script src="../../js/jquery.mobile-1.4.5.min.js"></script>
</head>

<body>

<div data-role="page" id="home">

  <!-- SIDEBAR / PANEL -->
  <?php include "../../includes/sidebar.php"; ?>

  <!-- HEADER -->
  <div data-role="header" data-position="fixed">
    <!-- MENU BUTTON -->
    <a href="#sidebar"
       class="ui-btn ui-btn-left ui-icon-bars ui-btn-icon-notext">
      Menu
    </a>

    <h1>jQM Table</h1>
  </div>

  <!-- CONTENT -->
  <div role="main" class="ui-content">
    <h2>Table Reflow</h2>

    <a href="add_user.php"
       data-ajax="false"
       class="ui-btn ui-corner-all ui-icon-plus ui-btn-icon-left">
      Add User
    </a>

    <!-- RESPONSIVE TABLE -->
   <table data-role="table"
       data-mode="reflow"
       class="ui-responsive table-stroke">

  <thead>
    <tr>
      <th>No</th>
      <th>Full Name</th>
      <th>Gender</th>
      <th>Occupation</th>
      <th>Action</th>
    </tr>
  </thead>

  <tbody>
    <?php
    include "../../includes/connect.php";
    $sql = "SELECT * FROM users";
    $result = mysqli_query($conn, $sql);
    $count = 1;

    while ($row = mysqli_fetch_assoc($result)):
    ?>
    <tr>
      <td><?php echo $count++; ?></td>

      <td>
        <?php
          echo htmlspecialchars(
            $row['lastname'] . ', ' .
            $row['firstname'] . ' ' .
            $row['middlename']
          );
        ?>
      </td>

      <td><?php echo htmlspecialchars($row['gender']); ?></td>
      <td><?php echo htmlspecialchars($row['occupation']); ?></td>

      <!-- ACTION BUTTONS -->
      <td>

        <!-- UPDATE -->
        <a href="update_user.php?id=<?php echo $row['user_id']; ?>"
           data-ajax="false"
           class="ui-btn ui-mini ui-corner-all ui-icon-edit ui-btn-icon-left">
          Update
        </a>

        <!-- DELETE -->
        <a href="#"
		class="ui-btn ui-mini ui-corner-all ui-icon-delete ui-btn-icon-left ui-btn-b"
		onclick="confirmDelete(<?php echo $row['user_id']; ?>)">
		Delete
		</a>


      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

  </div>

  <!-- FOOTER -->
  <div data-role="footer" data-position="fixed">
    <h4>Mobile Application Development</h4>
  </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmDelete(userId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This record will be permanently deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'delete_user.php?id=' + userId;
        }
    });
}
</script>

</body>
</html>
