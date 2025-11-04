<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    ob_start();

    require_once '../dompdf/autoload.inc.php';
    require_once 'db_config.php';
    require_once 'classes.php';

    use Dompdf\Dompdf;
    use Dompdf\Options;

    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true); 
    $dompdf = new Dompdf($options);

    $db = new db_class();

    $system_settings = $db->getActiveSystemSettings();
    $system_info = null;

    if ($system_settings->num_rows === 0) {
        $system_info = [
            'system_name' => 'Default System Name',
            'address' => 'Default Address',
            'contact' => '09123456789',
            'email' => 'mail@gmail.com',
            'about_us' => 'Sample description',
            'logo' => 'avatar.png'
        ];
    } else {
        $system_info = $system_settings->fetch_assoc();
    }

    $logoPath = __DIR__ . '/../uploads/logo/' . $system_info['logo'];

    if (!file_exists($logoPath)) {
        $logoPath = __DIR__ . '/../uploads/logo/default_logo.png';
    }

    $operator_ID = $_SESSION['user_ID'] ?? null;
    $loggedInUserType = $_SESSION['user_type'] ?? null;

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['action']) && $_POST['action'] === "export_record") {
            $dept_ID = $_POST['dept_ID'] ?? null;
            $section_ID = $_POST['section_ID'] ?? null;
            $date_from = $_POST['date_from'] ?? null;
            $date_to = $_POST['date_to'] ?? null;

            $records = $db->getStudentRecordsForReports($dept_ID, $section_ID, $date_from, $date_to, $operator_ID, $loggedInUserType);

            if ($records && count($records) > 0) {
               if (!empty($date_from) && !empty($date_to)) {
                    $formattedDateFrom = date("F j, Y", strtotime($date_from));
                    $formattedDateTo = date("F j, Y", strtotime($date_to));
                    $reportTitle = "Report from $formattedDateFrom to $formattedDateTo";
                } else {
                    $reportTitle = "All Student Records Report";
                }
                $html = '
                <html>
                <head>
                    <title>Student reports</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
                        table { width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 12px; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f2f2f2; }
                        .header { text-align: center; font-size: 18px; font-weight: bold; margin-bottom: 20px; }
                        .logo { width: 100px; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <div style="display:none;">Republic of the Philippines</div>
                        <div style="display:none;">Province of Cebu</div>
                        <div>STI MALOLOS OJT INFORMATION SYSTEM</div>
                        <div style="margin-top: 5px; font-size:13px">' . $reportTitle . '</div>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Full Name</th>
                                <th>Gender</th>
                                <th>Birthdate</th>
                                <th>Department</th>
                                <th>Section</th>
                                <th>Contact</th>
                                <th>Email</th>
                                <th>Date added</th>
                            </tr>
                        </thead>
                        <tbody>';

                foreach ($records as $index => $record) {
                    $html .= '<tr>
                        <td>' . ($index + 1) . '</td>
                        <td>' . htmlspecialchars(ucfirst($record['lastname'])) . ', ' . htmlspecialchars(ucfirst($record['firstname'])) . '</td>
                        <td>' . (!empty($record['gender']) ? htmlspecialchars($record['gender']) : 'N/A') . '</td>
                        <td>' . htmlspecialchars($record['birthdate']) . '</td>
                        <td>' . htmlspecialchars($record['department_name']) . '</td>
                        <td>' . htmlspecialchars($record['section_name']) . '</td>
                        <td>' . (!empty($record['contact']) ? htmlspecialchars('+63 ' . $record['contact']) : 'N/A') . '</td>
                        <td>' . htmlspecialchars($record['email']) . '</td>
                        <td>' . htmlspecialchars(date('F d, Y h:i A', strtotime($record['s_created_at']))) . '</td>
                    </tr>';
                }

                $html .= '</tbody></table>
                </body>
                </html>';

                $dompdf->loadHtml($html);
                $dompdf->setPaper('legal', 'landscape');
                $dompdf->render();

                header('Content-Type: application/pdf');
                header('Content-Disposition: inline; filename="PWD_Records_Report.pdf"');
                echo $dompdf->output();
                exit;
            } else {
                header('Location: ../Admin/norecordfound.php');
                exit;
            }
        }
    }

    header('Content-Type: application/json');
    echo json_encode(['success' => false]);
    exit;
?>
