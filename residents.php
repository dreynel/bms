<div class="container-fluid">
  <h2 class="mb-4">Residents</h2>

  <!-- Add Resident Button -->
  <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#residentModal" id="addResidentBtn">
    <i class="bi bi-person-plus"></i> Add Resident
  </button>

  <!-- Residents Table -->
  <div class="card shadow-sm border-0">
    <div class="card-body">
      <table class="table table-striped align-middle" id="residentsTable">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Full Name</th>
            <th>Address</th>
            <th>Birthdate</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="residentsData">
          <?php
          include "db.php"; 
          $stmt = $conn->query("SELECT * FROM residents ORDER BY id DESC");
          $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
          $i = 1;
          foreach ($rows as $row) {
            echo "<tr>
              <td>".$i++."</td>
              <td>".htmlspecialchars($row['fullname'])."</td>
              <td>".htmlspecialchars($row['address'])."</td>
              <td>".htmlspecialchars($row['birthdate'])."</td>
              <td>
                <button class='btn btn-sm btn-warning editBtn' data-id='{$row['id']}'>Edit</button>
                <button class='btn btn-sm btn-danger deleteBtn' data-id='{$row['id']}'>Delete</button>
              </td>
            </tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal for Add/Edit -->
<div class="modal fade" id="residentModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="residentForm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Resident</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="action" id="action" value="add">
          <input type="hidden" name="id" id="residentId">

          <div class="mb-3">
            <label>Full Name</label>
            <input type="text" class="form-control" name="fullname" id="fullname" required>
          </div>
          <div class="mb-3">
            <label>Address</label>
            <input type="text" class="form-control" name="address" id="address" required>
          </div>
          <div class="mb-3">
            <label>Birthdate</label>
            <input type="date" class="form-control" name="birthdate" id="birthdate" required>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-success" type="submit">Save</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- jQuery + SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
  // Reset modal for Add
  $("#addResidentBtn").click(function() {
    $("#residentForm")[0].reset();
    $("#residentModal .modal-title").text("Add Resident");
    $("#action").val("add");
    $("#residentId").val("");
  });

  // Submit form with AJAX
  $("#residentForm").submit(function(e) {
    e.preventDefault();
    $.post("residents_action.php", $(this).serialize(), function(resp) {
      if(resp === "success") {
        $("#residentModal").modal("hide");
        Swal.fire("Success", "Resident saved successfully!", "success")
          .then(() => location.reload());
      } else {
        Swal.fire("Error", resp, "error");
      }
    });
  });

  // Edit Resident
  $(document).on("click", ".editBtn", function() {
    let id = $(this).data("id");
    $.getJSON("residents_action.php", {action: "get", id: id}, function(data) {
      $("#residentModal .modal-title").text("Edit Resident");
      $("#action").val("update");
      $("#residentId").val(data.id);
      $("#fullname").val(data.fullname);
      $("#address").val(data.address);
      $("#birthdate").val(data.birthdate);
      $("#residentModal").modal("show");
    });
  });

  // Delete Resident
  $(document).on("click", ".deleteBtn", function() {
    let id = $(this).data("id");
    Swal.fire({
      title: "Are you sure?",
      text: "This resident will be permanently deleted.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      cancelButtonColor: "#3085d6",
      confirmButtonText: "Yes, delete it!"
    }).then((result) => {
      if (result.isConfirmed) {
        $.post("residents_action.php", {action: "delete", id: id}, function(resp) {
          if(resp === "success") {
            Swal.fire("Deleted!", "Resident has been deleted.", "success")
              .then(() => location.reload());
          } else {
            Swal.fire("Error", resp, "error");
          }
        });
      }
    });
  });
});
</script>
