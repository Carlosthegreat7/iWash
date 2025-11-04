<?php require_once 'sidebar.php'; ?>
<title><?= $system_info['system_name'] ?> | Transactions</title>

<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3>Transactions</h3>
      </div>
    </div>

    <div class="clearfix"></div>

    <!-- Status Summary Cards -->
    <div class="row">
      <div class="animated flipInY col-lg-2 col-md-2 col-sm-6">
        <div class="tile-stats p-3">
          <div class="icon"><i class="fa fa-clock-o"></i></div>
          <div class="count" id="pending_count">0</div>
          <h3>Pending</h3>
        </div>
      </div>
      <div class="animated flipInY col-lg-2 col-md-2 col-sm-6">
        <div class="tile-stats p-3">
          <div class="icon"><i class="fa fa-check"></i></div>
          <div class="count" id="confirmed_count">0</div>
          <h3>Confirmed</h3>
        </div>
      </div>
      <div class="animated flipInY col-lg-2 col-md-2 col-sm-6">
        <div class="tile-stats p-3">
          <div class="icon"><i class="fa fa-check-circle"></i></div>
          <div class="count" id="completed_count">0</div>
          <h3>Completed</h3>
        </div>
      </div>
      <div class="animated flipInY col-lg-2 col-md-2 col-sm-6">
        <div class="tile-stats p-3">
          <div class="icon"><i class="fa fa-times"></i></div>
          <div class="count" id="rejected_count">0</div>
          <h3>Rejected</h3>
        </div>
      </div>
      <div class="animated flipInY col-lg-2 col-md-2 col-sm-6">
        <div class="tile-stats p-3">
          <div class="icon"><i class="fa fa-ban"></i></div>
          <div class="count" id="cancelled_count">0</div>
          <h3>Cancelled</h3>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12 col-sm-12">
        <div class="x_panel">
          <div class="x_title">
            <h2>Transaction Records</h2>
            <div class="pull-right">
              <button class="btn btn-success" onclick="printTransactionsPDF()">
                <i class="fa fa-print"></i> Print PDF
              </button>
            </div>
            <div class="clearfix"></div>
          </div>
          <div class="x_content">
            <!-- Filters -->
            <div class="mb-3 d-flex align-items-center">
              <!-- Period Filter -->
              <ul class="nav nav-pills me-3" id="recordsFilter">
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
              <!-- Status Filter -->
              <select id="statusFilter" class="form-control" style="width: 200px;">
                <option value="all">All Status</option>
                <option value="Pending">Pending</option>
                <option value="Confirmed">Confirmed</option>
                <option value="Completed">Completed</option>
                <option value="Rejected">Rejected</option>
                <option value="Cancelled">Cancelled</option>
              </select>
            </div>

            <div class="card-box table-responsive">
              <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                <thead>
                  <tr>
                    <th>Customer ID</th>
                    <th>Customer</th>
                    <th>Service/Promo</th>
                    <th>Booking Date</th>
                    <th>Time</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Created At</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- Data will be loaded dynamically -->
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>

<script>
$(document).ready(function() {
  // Initialize DataTable once and store the reference
  var dataTable = $('#datatable').DataTable({
    "pageLength": 10,
    "responsive": true,
    "destroy": true // This allows re-initialization if needed
  });

  function loadTransactions() {
    $.ajax({
      url: '../includes/analytics.php?action=get_transactions',
      method: 'GET',
      success: function(response) {
        if (typeof response === 'string') {
          response = JSON.parse(response);
        }

        // Update status counts
        $('#pending_count').text(response.counts.pending || 0);
        $('#confirmed_count').text(response.counts.confirmed || 0);
        $('#completed_count').text(response.counts.completed || 0);
        $('#rejected_count').text(response.counts.rejected || 0);
        $('#cancelled_count').text(response.counts.cancelled || 0);

        // Clear and reload table using the stored reference
        dataTable.clear();

        response.transactions.forEach(function(transaction) {
          let statusBadge = '';
          switch(transaction.status) {
            case 'Pending':
              statusBadge = '<span class="badge badge-warning">Pending</span>';
              break;
            case 'Confirmed':
              statusBadge = '<span class="badge badge-success">Confirmed</span>';
              break;
            case 'Completed':
              statusBadge = '<span class="badge badge-primary">Completed</span>';
              break;
            case 'Rejected':
              statusBadge = '<span class="badge badge-danger">Rejected</span>';
              break;
            case 'Cancelled':
              statusBadge = '<span class="badge badge-danger">Cancelled</span>';
              break;
          }

          dataTable.row.add([
            transaction.customer_id,
            transaction.customer_name,
            transaction.service_name,
            transaction.booking_date,
            transaction.booking_time,
            '₱' + parseFloat(transaction.total_price).toFixed(2),
            statusBadge,
            transaction.created_at
          ]);
        });

        dataTable.draw();
        // Apply both filters
        applyFilters();
      },
      error: function(xhr, status, error) {
        console.error('Error loading transactions:', error);
      }
    });
  }

  // Load initial data
  loadTransactions();

  // Refresh data every 5 minutes
  setInterval(loadTransactions, 300000);

  function applyFilters() {
    const period = $('#recordsFilter .nav-link.active').data('period');
    const status = $('#statusFilter').val();
    
    let totalIncome = 0;
    
    dataTable.rows().every(function() {
      let row = this.data();
      let dateCell = row[7]; // Index of Created At column
      let statusCell = $(row[6]).text(); // Get text content of status badge
      let price = parseFloat(row[5].replace('₱', '').replace(',', ''));
      let bookingDate = new Date(dateCell);
      let today = new Date();
      
      let showByDate = false;
      let showByStatus = status === 'all' || statusCell.trim() === status;
      
      switch(period) {
        case 'daily':
          showByDate = bookingDate.toDateString() === today.toDateString();
          break;
        case 'weekly':
          let weekAgo = new Date(today);
          weekAgo.setDate(today.getDate() - 7);
          showByDate = bookingDate >= weekAgo && bookingDate <= today;
          break;
        case 'monthly':
          showByDate = bookingDate.getMonth() === today.getMonth() && 
                      bookingDate.getFullYear() === today.getFullYear();
          break;
      }
      
      if (showByDate && showByStatus) {
        this.nodes().to$().show();
        if (statusCell.trim() === 'Completed' || statusCell.trim() === 'Confirmed') {
          totalIncome += price;
        }
      } else {
        this.nodes().to$().hide();
      }
    });
    
    // Update total income display if needed
    if (typeof updateTotalIncome === 'function') {
      updateTotalIncome(totalIncome);
    }
  }

  // Handle status filter change
  $('#statusFilter').change(function() {
    applyFilters();
  });

  // Handle period filter clicks
  $('#recordsFilter .nav-link').click(function(e) {
    e.preventDefault();
    $('#recordsFilter .nav-link').removeClass('active');
    $(this).addClass('active');
    applyFilters();
  });
});

function printTransactionsPDF() {
    // Create a hidden iframe for printing
    var printFrame = $('<iframe style="display:none;" />');
    $('body').append(printFrame);
    
    // Get the current date filter
    var filterText = $('#recordsFilter .nav-link.active').text();
    var period = $('#recordsFilter .nav-link.active').data('period');
    
    // Calculate total income for visible rows
    var totalIncome = 0;
    var dataTable = $('#datatable').DataTable();
    var rows = dataTable.rows({ search: 'applied', page: 'all' }).nodes();
    $(rows).each(function() {
      if ($(this).is(':visible')) {
        var status = $(this).find('td:eq(6)').text().trim();
        // Count income for both Confirmed and Completed transactions
        if (status === 'Completed' || status === 'Confirmed') {
          var price = $(this).find('td:eq(5)').text().replace('₱', '').replace(',', '');
          totalIncome += parseFloat(price);
        }
      }
    });

    // Build the HTML content
    var content = `
      <html>
        <head>
          <title>Transactions Report</title>
          <style>
            @page { size: landscape; }
            body { 
              font-family: Arial, sans-serif;
              padding: 20px;
            }
            table { 
              width: 100%;
              border-collapse: collapse;
              margin-top: 20px;
              font-size: 14px;
            }
            th, td { 
              border: 1px solid #ddd;
              padding: 8px;
              text-align: left;
            }
            th { 
              background-color: #f2f2f2;
              font-weight: bold;
            }
            .header { 
              text-align: center;
              margin-bottom: 20px;
            }
            .header h2 {
              margin: 0;
              color: #333;
              font-size: 24px;
            }
            .header h3 {
              margin: 10px 0;
              color: #666;
              font-size: 18px;
            }
            .date { 
              text-align: right;
              margin-bottom: 20px;
              color: #666;
              font-size: 12px;
            }
            .summary { 
              margin: 20px 0;
              padding: 10px;
              background: #f8f9fa;
              border-radius: 4px;
            }
            .summary-item { 
              margin: 5px 0;
              font-size: 14px;
            }
            .badge {
              display: inline-block;
              padding: 4px 8px;
              border-radius: 4px;
              font-size: 12px;
              font-weight: normal;
            }
            .badge-warning { background-color: #fff3cd; color: #856404; }
            .badge-success { background-color: #d4edda; color: #155724; }
            .badge-primary { background-color: #cce5ff; color: #004085; }
            .badge-danger { background-color: #f8d7da; color: #721c24; }
            .total-income {
              margin: 20px 0;
              padding: 10px;
              background: #e9ecef;
              border-radius: 4px;
              font-size: 16px;
              font-weight: bold;
              text-align: right;
            }
            .bg-image {
              width: 100%;
              height: auto;
              display: block;
            }
          </style>
        </head>
        <body>
          <div class="header">
            <h2>1 Elite Automotive</h2>
            <h3>Transactions Report (${filterText})</h3>
          </div>
          <div class="bg-image">
            <img src="../logo/1736399672.png" alt="1 Elite Automotive Background">
          </div>
          <div class="date">
            Generated on: ${new Date().toLocaleDateString()} ${new Date().toLocaleTimeString()}
          </div>
          <div class="summary">
            <div class="summary-item">Pending: ${$('#pending_count').text()}</div>
            <div class="summary-item">Confirmed: ${$('#confirmed_count').text()}</div>
            <div class="summary-item">Completed: ${$('#completed_count').text()}</div>
            <div class="summary-item">Rejected: ${$('#rejected_count').text()}</div>
            <div class="summary-item">Cancelled: ${$('#cancelled_count').text()}</div>
          </div>
          <div class="total-income">
            Total ${filterText} Income: ₱${totalIncome.toFixed(2)}
          </div>
          <table>
            <thead>
              <tr>
                <th>Customer ID</th>
                <th>Customer</th>
                <th>Service/Promo</th>
                <th>Booking Date</th>
                <th>Time</th>
                <th>Price</th>
                <th>Status</th>
                <th>Created At</th>
              </tr>
            </thead>
            <tbody>
    `;
    
    // Get visible rows from DataTable
    var dataTable = $('#datatable').DataTable();
    var rows = dataTable.rows({ search: 'applied', page: 'all' }).nodes();
    
    // Add each visible row to the table
    $(rows).each(function() {
        if ($(this).is(':visible')) {
            content += '<tr>';
            $(this).find('td').each(function(index) {
                let cellContent = $(this).text().trim();
                if (index === 6) { // Status column
                    let statusClass = '';
                    if (cellContent.includes('Pending')) statusClass = 'badge-warning';
                    else if (cellContent.includes('Confirmed')) statusClass = 'badge-success';
                    else if (cellContent.includes('Completed')) statusClass = 'badge-primary';
                    else if (cellContent.includes('Rejected') || cellContent.includes('Cancelled')) statusClass = 'badge-danger';
                    content += `<td><span class="badge ${statusClass}">${cellContent}</span></td>`;
                } else {
                    content += `<td>${cellContent}</td>`;
                }
            });
            content += '</tr>';
        }
    });
    
    content += `
            </tbody>
          </table>
        </body>
      </html>
    `;
    
    // Write content to the iframe
    var frameDoc = printFrame[0].contentWindow || printFrame[0].contentDocument.document || printFrame[0].contentDocument;
    frameDoc.document.open();
    frameDoc.document.write(content);
    frameDoc.document.close();
    
    // Print after content is loaded
    printFrame.on('load', function() {
      try {
        frameDoc.focus();
        frameDoc.print();
        // Remove the iframe after printing
        setTimeout(function() {
          printFrame.remove();
        }, 1000);
      } catch (e) {
        console.error('Printing failed:', e);
        alert('Printing failed. Please try again.');
        printFrame.remove();
      }
    });
}
</script>

<style>
.mb-3.d-flex {
  gap: 15px;
}

.nav-pills .nav-link {
  color: #666;
  background-color: #f8f9fa;
  margin-right: 5px;
}

.nav-pills .nav-link.active {
  background-color: #007bff;
  color: white;
}

.badge {
  padding: 5px 10px;
  font-size: 12px;
}
</style> 
