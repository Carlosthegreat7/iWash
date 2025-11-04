          <div class="x_content">
            <!-- Add navigation bar for time periods -->
            <div class="mb-3">
              <ul class="nav nav-pills" id="recordsFilter">
                <li class="nav-item">
                  <a class="nav-link active" data-period="daily" href="#">Daily</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" data-period="weekly" href="#">Weekly</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" data-period="monthly" href="#">Monthly</a>
                </li>
              </ul>
            </div>

            <div class="card-box bg-white table-responsive pb-2"> 

<script>
$(document).ready(function() {
  // Add this new code for period filtering
  function filterRecords(period) {
    let today = new Date();
    let rows = $('#datatable tbody tr');
    
    rows.each(function() {
      let dateCell = $(this).find('td:eq(8)'); // Index of CREATED AT column
      let bookingDate = new Date(dateCell.text());
      
      let show = false;
      switch(period) {
        case 'daily':
          show = bookingDate.toDateString() === today.toDateString();
          break;
        case 'weekly':
          let weekAgo = new Date(today);
          weekAgo.setDate(today.getDate() - 7);
          show = bookingDate >= weekAgo && bookingDate <= today;
          break;
        case 'monthly':
          show = bookingDate.getMonth() === today.getMonth() && 
                 bookingDate.getFullYear() === today.getFullYear();
          break;
      }
      
      $(this).toggle(show);
    });
  }

  // Handle navigation clicks
  $('#recordsFilter .nav-link').click(function(e) {
    e.preventDefault();
    $('#recordsFilter .nav-link').removeClass('active');
    $(this).addClass('active');
    
    filterRecords($(this).data('period'));
  });

  // Initialize with daily view
  filterRecords('daily');

  // Existing code...
  $('#datatable').on('click', '.cancel-booking', function() {
    // ... existing cancel booking code ...
  });

  // ... rest of your existing code ...
});
</script>

<style>
  .nav-pills .nav-link {
    color: #666;
    background-color: #f8f9fa;
    margin-right: 5px;
  }
  
  .nav-pills .nav-link.active {
    background-color: #007bff;
    color: white;
  }
</style> 