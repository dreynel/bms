<?php
 require_once "db.php";
?>
  <h3 class="mb-4">Documents</h3>


  <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#documentModal">
  <i class="bi bi-file-earmark-plus"></i> New Document Request
</button>

  <!-- Nav Pills -->
  <ul class="nav nav-pills mb-3" id="docTabs">
    <li class="nav-item">
      <button class="nav-link active" data-status="All" data-bs-toggle="pill" data-bs-target="#docList">All</button>
    </li>
    <li class="nav-item">
      <button class="nav-link" data-status="Pending" data-bs-toggle="pill" data-bs-target="#docList">Pending</button>
    </li>
    <li class="nav-item">
      <button class="nav-link" data-status="Approved" data-bs-toggle="pill" data-bs-target="#docList">Approved</button>
    </li>
    <li class="nav-item">
      <button class="nav-link" data-status="Rejected" data-bs-toggle="pill" data-bs-target="#docList">Rejected</button>
    </li>
  </ul>

  <div class="row">
    <!-- Left Panel -->
    <div class="col-md-5">
      <div id="docList"></div>
    </div>

    <!-- Right Panel -->
    <div class="col-md-7">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body" id="docDetails">
          <p class="text-muted">Select a document from the list to view details...</p>
        </div>
      </div>
    </div>
  </div>



<!-- Modal -->
<div class="modal fade" id="documentModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="documentForm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">New Document Request</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="action" value="add">
          <div class="mb-3">
            <label>Resident</label>
            <select name="resident_id" class="form-select" required>
              <option value="">-- Select Resident --</option>
              <?php
              $residents = $conn->query("SELECT * FROM residents ORDER BY fullname ASC")->fetchAll(PDO::FETCH_ASSOC);
              foreach ($residents as $r) {
                  echo "<option value='{$r['id']}'>".htmlspecialchars($r['fullname'])."</option>";
              }
              ?>
            </select>
          </div>
          <div class="mb-3">
            <label>Document Type</label>
            <select name="doc_type" class="form-select" required>
              <option value="Barangay Clearance">Barangay Clearance</option>
              <option value="Certificate of Indigency">Certificate of Indigency</option>
              <option value="Barangay Business Clearance">Barangay Business Clearance</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Request</button>
        </div>
      </div>
    </form>
  </div>
</div>


<script>
$(document).ready(function(){

    function loadDocuments(status){
        $.ajax({
            url: "documents_data.php",
            type: "GET",
            data: {status: status},
            success: function(response){
                $("#docList").html(response);

                // bind row click after reload
                $(".doc-row").on("click", function(){
                    $(".doc-row").removeClass("table-active");
                    $(this).addClass("table-active");

                    let id = $(this).data("id");
                    $.get("document_details.php", {id: id}, function(html){
                        $("#docDetails").html(html);
                    });
                });

                // bind delete buttons
                $(".deleteBtn").on("click", function(){
                    let id = $(this).data("id");
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "This document will be deleted!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if(result.isConfirmed){
                            $.post("documents_action.php", {action: "delete", id: id}, function(resp){
                                if(resp.status === "success"){
                                    Swal.fire('Deleted!', resp.message, 'success');
                                    loadDocuments("All");
                                } else {
                                    Swal.fire('Error!', resp.message, 'error');
                                }
                            }, "json");
                        }
                    });
                });
            }
        });
    }

    // Load all documents by default
    loadDocuments("All");

    // Nav pills click
    $("#docTabs button").on("click", function(){
        let status = $(this).data("status");
        loadDocuments(status);
    });

    // Add Document Request form with confirmation
    $("#documentForm").submit(function(e){
        e.preventDefault();

        Swal.fire({
            title: 'Confirm Request',
            text: "Do you want to request this document?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, request it!',
            cancelButtonText: 'Cancel'
        }).then((result)=>{
            if(result.isConfirmed){
                $.post("documents_action.php", $(this).serialize(), function(response){
                    if(response.status === "success"){
                        Swal.fire('Requested!', 'Document has been requested successfully.', 'success');
                        $("#documentModal").modal('hide');
                        loadDocuments("All"); // refresh left panel
                        $("#documentForm")[0].reset();
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                }, "json");
            }
        });
    });

});
</script>