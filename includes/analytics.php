<?php
    require_once 'db_config.php';
    require_once 'classes.php';

    if (!isset($_SESSION['user_ID'])) {
        header("Location: index.php");
        exit();
    }

    $db = new db_class();
    $operator_ID = $_SESSION['user_ID'] ?? null;
    $loggedInUserType = isset($_SESSION['user_type']) ? $_SESSION['user_type'] : null;


    if (!$operator_ID) {
        header("Location: index.php");
        exit();
    }

    $users = $db->getUsers($operator_ID);
    $row2  = $users->fetch_assoc();
    $loggedInDept_ID = $row2['dept_ID'] ?? null;

    $action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    switch ($action) {
        case 'get_all_users':
            getUserCounts();
            break;
        case 'get_gender_distribution':
            getGenderDistribution();
            break;
        case 'get_income':
            getIncome();
            break;
        case 'get_all_reservation':
            getReservations($operator_ID);
            break;
        case 'get_bookings':
            getBookings();
            break;
        case 'get_transactions':
            getTransactions();
            break;
        default:
            echo json_encode(["error" => "Invalid action."]);
            break;
    }

    function getBookings() {
        $db = new db_class();

        $query = "
            SELECT 
                b.booking_ID, 
                c.firstname, c.lastname, 
                b.booking_date, 
                b.booking_time, 
                b.booking_type, 
                CASE 
                    WHEN b.booking_type = 'service' THEN s.service_name 
                    ELSE p.promo_name 
                END AS booking_name,
                b.status,
                CASE 
                    WHEN b.booking_type = 'service' THEN s.services_duration 
                    ELSE p.promo_duration 
                END AS duration
            FROM bookings b
            LEFT JOIN customer c ON b.customer_ID = c.customer_ID
            LEFT JOIN services s ON b.reference_ID = s.service_ID AND b.booking_type = 'service'
            LEFT JOIN promo p ON b.reference_ID = p.promo_ID AND b.booking_type = 'promo'
            WHERE b.status IN ('Confirmed', 'Pending', 'Cancelled')
        ";

        $result = $db->conn->query($query);

        if (!$result) {
            http_response_code(500);
            echo json_encode(['error' => 'Database query failed: ' . $db->conn->error]);
            return;
        }

        $bookings = [];
        while ($row = $result->fetch_assoc()) {
            $bookings[] = [
                'booking_ID' => $row['booking_ID'],
                'customer_name' => $row['firstname'] . ' ' . $row['lastname'],
                'booking_date' => $row['booking_date'],
                'booking_time' => $row['booking_time'],
                'booking_name' => $row['booking_name'],
                'status' => $row['status'],
                'duration' => $row['duration'] 
            ];
        }

        echo json_encode($bookings);
    }




    function getIncome() {
        $db = new db_class();

        $query = "
            SELECT 
                SUM(CASE WHEN DATE(created_at) = CURDATE() AND status = 'Confirmed' THEN total_price ELSE 0 END) as daily_income,
                SUM(CASE WHEN MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE()) AND status = 'Confirmed' THEN total_price ELSE 0 END) as monthly_income,
                SUM(CASE WHEN status = 'Confirmed' THEN total_price ELSE 0 END) as total_income
            FROM bookings";

        $result = $db->conn->query($query);

        if (!$result) {
            echo json_encode(['error' => 'Error fetching income data: ' . $db->conn->error]);
            return;
        }

        $data = $result->fetch_assoc();

        $incomeData = [
            'DailyIncome' => (float)$data['daily_income'],
            'MonthlyIncome' => (float)$data['monthly_income'],
            'TotalIncome' => (float)$data['total_income']
        ];

        header('Content-Type: application/json');
        echo json_encode($incomeData);
    }



    function getUserCounts() {
        $db = new db_class();

        $queryUsers = "SELECT COUNT(*) as total_users, 
                              SUM(CASE WHEN user_type = 'Administrator' THEN 1 ELSE 0 END) as admin_count,
                              SUM(CASE WHEN user_type = 'Staff' THEN 1 ELSE 0 END) as staff_count,
                              SUM(CASE WHEN user_type = 'Owner' THEN 1 ELSE 0 END) as owner_count
                       FROM users";
        $resultUsers = $db->conn->query($queryUsers);
        $usersData = $resultUsers->fetch_assoc();

        $queryStudents = "SELECT COUNT(*) as customer_count FROM customer";
        $resultStudents = $db->conn->query($queryStudents);
        $studentsData = $resultStudents->fetch_assoc();

        $adminCount = (int) $usersData['admin_count'] ?? 0;
        $staffCount = (int) $usersData['staff_count'] ?? 0;
        $ownerCount = (int) $usersData['owner_count'] ?? 0;
        $customerCount = (int) $studentsData['customer_count'] ?? 0;
        $totalUsers = (int) $usersData['total_users'] + $customerCount;

        $userCounts = [
            'Administrators' => $adminCount,
            'Staff' => $staffCount,
            'Owner' => $ownerCount,
            'Customer' => $customerCount,
            'TotalUsers' => $totalUsers
        ];

        header('Content-Type: application/json');
        echo json_encode($userCounts);
    }

    function getGenderDistribution() {
        $db = new db_class();

        $queryUsers = "
            SELECT 
                SUM(CASE WHEN gender = 'Male' THEN 1 ELSE 0 END) as male_users,
                SUM(CASE WHEN gender = 'Female' THEN 1 ELSE 0 END) as female_users
            FROM users";
        $resultUsers = $db->conn->query($queryUsers);

        if (!$resultUsers) {
            echo json_encode(['error' => 'Error fetching users data: ' . $db->conn->error]);
            return;
        }

        $usersData = $resultUsers->fetch_assoc();

        $queryStudents = "
            SELECT 
                SUM(CASE WHEN gender = 'Male' THEN 1 ELSE 0 END) as male_students,
                SUM(CASE WHEN gender = 'Female' THEN 1 ELSE 0 END) as female_students
            FROM customer";
        $resultStudents = $db->conn->query($queryStudents);

        if (!$resultStudents) {
            echo json_encode(['error' => 'Error fetching customer data: ' . $db->conn->error]);
            return;
        }

        $studentsData = $resultStudents->fetch_assoc();

        // Aggregate data
        $maleCount = (int) $usersData['male_users'] + (int) $studentsData['male_students'];
        $femaleCount = (int) $usersData['female_users'] + (int) $studentsData['female_students'];

        $genderDistribution = [
            'Male' => $maleCount,
            'Female' => $femaleCount
        ];

        header('Content-Type: application/json');
        echo json_encode($genderDistribution);
    }

    function getReservations($operator_ID) {
        $db = new db_class();

        $query = "
            SELECT 
                SUM(CASE WHEN status = 'Confirmed' THEN 1 ELSE 0 END) as confirmed_count,
                SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending_count,
                SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) as cancelled_count
            FROM bookings WHERE customer_ID = $operator_ID";
        $result = $db->conn->query($query);

        if (!$result) {
            echo json_encode(['error' => 'Error fetching reservation data: ' . $db->conn->error]);
            return;
        }

        $data = $result->fetch_assoc();

        $reservationCounts = [
            'Confirmed' => (int)$data['confirmed_count'],
            'Pending' => (int)$data['pending_count'],
            'Cancelled' => (int)$data['cancelled_count']
        ];

        header('Content-Type: application/json');
        echo json_encode($reservationCounts);
    }

    function getTransactions() {
        $db = new db_class();
        
        // Get status counts
        $countQuery = "SELECT 
            SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'Confirmed' THEN 1 ELSE 0 END) as confirmed,
            SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) as rejected,
            SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) as cancelled
        FROM bookings";
        
        $countResult = $db->conn->query($countQuery);
        $counts = $countResult->fetch_assoc();

        // Get transaction details
        $query = "SELECT 
            b.booking_ID,
            c.customer_ID as customer_id,
            CONCAT(c.firstname, ' ', c.lastname) as customer_name,
            CASE 
                WHEN b.booking_type = 'service' THEN s.service_name
                ELSE p.promo_name 
            END as service_name,
            b.booking_date,
            b.booking_time,
            b.total_price,
            b.status,
            b.created_at
        FROM bookings b
        LEFT JOIN customer c ON b.customer_ID = c.customer_ID
        LEFT JOIN services s ON b.reference_ID = s.service_ID AND b.booking_type = 'service'
        LEFT JOIN promo p ON b.reference_ID = p.promo_ID AND b.booking_type = 'promo'
        ORDER BY b.created_at DESC";

        $result = $db->conn->query($query);
        
        $transactions = [];
        while ($row = $result->fetch_assoc()) {
            $transactions[] = $row;
        }

        $response = [
            'counts' => $counts,
            'transactions' => $transactions
        ];

        header('Content-Type: application/json');
        echo json_encode($response);
    }




