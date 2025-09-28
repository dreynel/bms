 <h3 class="mb-4">Document Approval</h3>

  <!-- Pending Documents Table -->
  <div id="approvalTable"></div>

<script>
$(document).ready(function(){
    function loadPendingDocs(){
        $.ajax({
            url: "approval_list.php",
            type: "GET",
            success: function(response){
                $("#approvalTable").html(response);
            }
        });
    }

    // Load on page load
    loadPendingDocs();

    // Approve/Reject action with confirmation
    $(document).on("click", ".approve-btn, .reject-btn", function(){
        let id = $(this).data("id");
        let action = $(this).hasClass("approve-btn") ? "Approved" : "Rejected";
        let actionText = action === "Approved" ? "approve" : "reject";

        Swal.fire({
            title: `Are you sure?`,
            text: `You are about to ${actionText} this document.`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: action === "Approved" ? "#28a745" : "#dc3545",
            cancelButtonColor: "#3085d6",
            confirmButtonText: `Yes, ${actionText} it!`,
            cancelButtonText: "Cancel"
        }).then((result)=>{
            if(result.isConfirmed){
                $.ajax({
                    url: "approval_action.php",
                    type: "POST",
                    data: { id: id, action: action },
                    dataType: "json",
                    success: function(response){
                        if(response.status === "success"){
                            Swal.fire("Success", response.message, "success");
                            loadPendingDocs();
                        } else {
                            Swal.fire("Error", response.message, "error");
                        }
                    },
                    error: function(){
                        Swal.fire("Error", "Error processing request.", "error");
                    }
                });
            }
        });
    });
});
</script>