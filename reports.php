<div class="container-fluid p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-file-earmark-text"></i> Reports</h4>
  </div>

  <!-- Filter Options -->
  <div class="card mb-3 shadow-sm">
    <div class="card-body">
      <div class="row g-2 align-items-end">
        <div class="col-md-2">
          <label class="form-label">Quick Filter</label>
          <select id="filterType" class="form-select">
            <option value="">All</option>
            <option value="daily">Today</option>
            <option value="monthly">Monthly</option>
            <option value="yearly">Yearly</option>
            <option value="range">Date Range</option>
          </select>
        </div>

        <!-- Monthly -->
        <div class="col-md-2 monthly-filter d-none">
          <label class="form-label">Month</label>
          <select id="monthSelect" class="form-select">
            <option value="">Select Month</option>
            <?php for($m=1;$m<=12;$m++): ?>
              <option value="<?= $m ?>"><?= date("F", mktime(0,0,0,$m,1)) ?></option>
            <?php endfor; ?>
          </select>
        </div>
        <div class="col-md-2 monthly-filter d-none">
          <label class="form-label">Year</label>
          <input type="number" id="monthYear" class="form-control" value="<?= date('Y') ?>">
        </div>

        <!-- Yearly -->
        <div class="col-md-2 yearly-filter d-none">
          <label class="form-label">Year</label>
          <input type="number" id="yearSelect" class="form-control" value="<?= date('Y') ?>">
        </div>

        <!-- Date Range -->
        <div class="col-md-2 range-filter d-none">
          <label class="form-label">Start Date</label>
          <input type="date" id="startDate" class="form-control">
        </div>
        <div class="col-md-2 range-filter d-none">
          <label class="form-label">End Date</label>
          <input type="date" id="endDate" class="form-control">
        </div>

        <div class="col-md-2">
          <button id="applyFilter" class="btn btn-primary w-100">
            <i class="bi bi-funnel"></i> Apply
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Table Container -->
  <div id="reportsTable"></div>
</div>

<script>
$(document).ready(function(){

  // Function to load table
  function loadReports(params = ""){
    $("#reportsTable").load("reports_table.php" + params);
  }

  // Initial load
  loadReports();

  // Show/hide filter inputs
  $("#filterType").change(function(){
    $(".monthly-filter, .yearly-filter, .range-filter").addClass("d-none");
    if($(this).val() === "monthly") $(".monthly-filter").removeClass("d-none");
    if($(this).val() === "yearly") $(".yearly-filter").removeClass("d-none");
    if($(this).val() === "range") $(".range-filter").removeClass("d-none");
  });

  // Apply filter
  $("#applyFilter").click(function(){
    let filter = $("#filterType").val();
    let params = "?filter=" + filter;

    if(filter === "monthly"){
      let month = $("#monthSelect").val();
      let year = $("#monthYear").val();
      if(month && year) params += "&month=" + month + "&year=" + year;
      else { alert("Select month and year."); return; }
    }
    else if(filter === "yearly"){
      let year = $("#yearSelect").val();
      if(year) params += "&year=" + year;
      else { alert("Enter a year."); return; }
    }
    else if(filter === "range"){
      let start = $("#startDate").val();
      let end = $("#endDate").val();
      if(start && end) params += "&start=" + start + "&end=" + end;
      else { alert("Select both start and end date."); return; }
    }

    loadReports(params);
  });

  // Delegate approve action since table reloads
  $(document).on("click", ".approve-doc", function(){
    let id = $(this).data("id");
    if(confirm("Approve this document?")){
      $.post("reports_action.php", { action: "approve", id: id }, function(response){
        if(response.status === "success"){
          loadReports(); // reload table only
        } else {
          alert(response.message);
        }
      }, "json");
    }
  });

});
</script>
