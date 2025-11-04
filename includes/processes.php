<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    require_once 'db_config.php';
    require_once 'classes.php';
    
    require_once('../dompdf/autoload.inc.php');
    use Dompdf\Dompdf;

    // use PHPMailer\PHPMailer\PHPMailer;
    // use PHPMailer\PHPMailer\Exception;
    // require '../vendor/phpmailer/src/Exception.php';
    // require '../vendor/phpmailer/src/PHPMailer.php';
    // require '../vendor/phpmailer/src/SMTP.php';

    // LOGGED IN USER -> USED TO RECORD THE OPERATOR ID TO AUDIT TRAIL TABLE
    $operator_ID = isset($_SESSION['user_ID']) ? $_SESSION['user_ID'] : null;
    $loggedInUserType = isset($_SESSION['user_type']) ? $_SESSION['user_type'] : null;


    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $db = new db_class();
        header('Content-Type: application/json');
        $response = array('success' => false);

        if (isset($_POST['action'])) {
            $action = $_POST['action'];


            // HANDLE CHECK EXISTING CONTACT ACTION - REGISTRATION.PHP/PROFILE.PHP
            if ($action === "checkExistingContact") {
                $user_ID = isset($_POST['user_ID']) ? $_POST['user_ID'] : '';
                $contact = $_POST['contact'];
                
                $result = $db->checkExistingContact($contact, $user_ID);
                echo json_encode($result);
            }

            // HANDLE CHECK EXISTING EMAIL ACTION - REGISTRATION.PHP/PROFILE.PHP
            if ($action === "checkExistingEmail") {
                $user_ID = isset($_POST['user_ID']) ? $_POST['user_ID'] : '';
                $email = $_POST['email'];

                $result = $db->checkExistingEmail($email, $user_ID);
                echo json_encode($result);
            }

            // HANDLE CHECK EXISTING EMAIL ACTION FOR FORGOT PASSWORD - FORGOTPASSWORD.PHP
            if ($_POST['action'] === "checkEmail") {
                $email = $_POST['email'];
                $type = $_POST['type'];

                $result = $db->checkEmail($email, $type);
                if ($result['exists']) {
                    echo json_encode(['exists' => true, 'id' => $result['id']]);
                } else {
                    echo json_encode(['exists' => false]);
                }
            }

            // HANDLE CHECK EXISTING ID NUMBER ACTION - SENDCODE.PHP
            if ($action === "sendCode") {
                $email = $_POST['email'];
                $id    = $_POST['id'];
                $type    = $_POST['type'];

                $result = $db->sendCode($email, $id, $type);
                if ($result) {
                    $response['success'] = true;
                    $response['message'] = "A verification code has been sent to your email";
                    $response['redirect'] = "verify-code.php?email=".$email."&&id=".$id."&&type=".$type." ";
                } else {
                    $response['success'] = false;
                    $response['message'] = "Failed to send verification code";
                }
                echo json_encode($response);
            }

            // HANDLE VERIFICATION CODE ACTION - VERIFYCODE.PHP
            if ($action === "verifyCode") {
                $email = $_POST['email'];
                $id    = $_POST['id'];
                $code  = $_POST['code'];
                $type    = $_POST['type'];

                $result = $db->verifyCode($email, $id, $code, $type);
                if ($result) {
                    $response['success'] = true;
                    $response['redirect'] = "change-password.php?email=".$email."&&id=".$id."&&type=".$type."&action=ChangePass";
                } else {
                    $response['success'] = false;
                    $response['message'] = "Invalid code";
                }
                echo json_encode($response);
            }

            // HANDLE CHANGE PASSWORD ACTION - CHANGEPASSWORD.PHP
            if ($action === "changePassword") {
                $email     = $_POST['email'];
                $id        = $_POST['id'];
                $type      = $_POST['type'];  // Check for Administrator or Voter
                $action_type = $_POST['action_type'];
                $password  = $_POST['password'];
                $cpassword = $_POST['cpassword'];

                $result = $db->changePassword($email, $id, $type, $action_type, $password, $cpassword);
                
                if (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else if ($result) {
                    $response['success'] = true;
                    $response['message'] = "Password has been successfully changed. Please login.";

                    // Redirect based on the user type
                    if ($type === 'Administrator') {
                        $response['redirect'] = "login-admin.php";
                    } else {
                        $response['redirect'] = "login-customer.php";
                    }
                } else {
                    $response['success'] = false;
                    $response['message'] = "Error updating new password";
                }
                
                echo json_encode($response);
            }

            if ($action === "admin-login") {
                $email = $_POST['email'];
                $password = $_POST['password'];

                $result = $db->admin_login($email, $password);
                
                if (is_array($result) && $result['user_ID'] != 0) {
                    $user_ID = $result['user_ID'];
                    // $user_query = $db->conn->prepare("SELECT is_password_changed FROM users WHERE user_ID = ?");
                    // $user_query->bind_param("i", $user_ID);
                    // $user_query->execute();
                    // $user_result = $user_query->get_result();
                    // $user_row = $user_result->fetch_assoc();
                    
                    // if ($user_row['is_password_changed'] === 0) {
                    //    $response = [
                    //         'success' => true, 
                    //         'force_password_change' => true,
                    //         'redirect' => "change-password.php?email=" . urlencode($email) . "&id=" . urlencode($user_ID) . "&type=Administrator&action=FirstChangePass"
                    //     ];
                    // } else {
                        $login_time_query = $db->conn->query("SELECT NOW() AS login_time");
                        $login_time_row = $login_time_query->fetch_assoc();
                        $login_time = $login_time_row['login_time'];

                        $_SESSION['login_time'] = $login_time;
                        $_SESSION['user_ID'] = $result['user_ID'];
                        $_SESSION['user_type'] = $result['user_type'];

                        $response['success'] = true;
                        $response['message'] = "Redirecting...";
                        $response['redirect'] = determineRedirectURL($result['user_type']);
                    // }
                } elseif (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else {
                    $response['success'] = false;
                    $response['message'] = "Invalid email or password!";
                }
                echo json_encode($response);
            }

            if ($action === "customer-login") {
                $email = $_POST['email'];
                $password = $_POST['password'];

                $result = $db->customer_login($email, $password);

                if (is_array($result) && $result['customer_ID'] != 0) {
                    if($result['is_verified'] === "Unverified") {
                        $response['success'] = false;
                        $response['message'] = "Only verified accounts are allowed to login";
                    } else {
                        // if($result['is_deleted'] === 0) {
                            // if ($result['is_password_changed'] === 0) {
                            //      $response = [
                            //         'success' => true, 
                            //         'force_password_change' => true,
                            //         'redirect' => "change-password.php?email=" . urlencode($result['email']) . "&id=" . urlencode($result['customer_ID']) . "&type=Student&action=FirstChangePass"
                            //     ];
                            // } else {
                                $login_time_query = $db->conn->query("SELECT NOW() AS login_time");
                                $login_time_row = $login_time_query->fetch_assoc();
                                $login_time = $login_time_row['login_time'];

                                $_SESSION['login_time'] = $login_time;
                                $_SESSION['user_ID'] = $result['customer_ID'];
                                $_SESSION['user_type'] = "Customer";

                                $response['success'] = true;
                                $response['message'] = "Redirecting...";
                                $response['redirect'] = determineRedirectURL(2); //CUSTOM SET VALUE FOR VOTER
                            // }
                        // } else {
                        //     $response['success'] = false;
                        //     $response['message'] = "Account not found";
                        // }      
                    }
                } elseif (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else {
                    $response['success'] = false;
                    $response['message'] = "Invalid email or password!";
                }
                echo json_encode($response);
            }

            // HANDLE VERIFICATION OF ACCOUNT ACTION FROM EMAIL - ACCOUNT-VERIFICATION.PHP
            if ($action === "verifyAccountFromEmail") {
                $user_ID = $_POST['user_ID'];
                $email = $_POST['email'];
                $type = $_POST['type'];

                $result = $db->verifyUserAccount($user_ID, $email, $type);
                if ($result) {
                    $response['success'] = true;
                    $response['message'] = "Account successfully verified. You can now log in.";

                    if($type === "Customer") {
                        $users = $db->getCustomerRecords($user_ID);
                        if ($users) {
                            $row2  = $users->fetch_assoc();
                            // if($row2['is_password_changed'] === 1) {
                                $response['redirect'] = "login-customer.php";
                            // } else {
                                // $response['redirect'] = "change-password.php?email=".$email."&id=".$user_ID."&type=".$type."&action=FirstChangePass";
                            // }
                        } else {
                            $response['success'] = false;
                            $response['message'] = "Error fetching user details.";
                        }
                    } else {
                        $users = $db->getUsers($user_ID);
                        if ($users) {
                            $row2  = $users->fetch_assoc();
                            // if($row2['is_password_changed'] === 1) {
                                $response['redirect'] = "login-admin.php";
                            // } else {
                                // $response['redirect'] = "change-password.php?email=".$email."&id=".$user_ID."&type=".$type."&action=FirstChangePass";
                            // }
                        } else {
                            $response['success'] = false;
                            $response['message'] = "Error fetching user details.";
                        }
                    }
                    
                } else {
                    $response['success'] = false;
                    $response['message'] = "Error verifying account.";
                }
                echo json_encode($response);
            }

            // HANDLE LOGOUT ACTION - INCLUDES/HEADER.PHP
            if ($action === "logout_user") {
                $user_ID = $_POST['user_ID'];
                $login_time = $_POST['login_time'];
                $u_type = $_POST['u_type'];

                $result = $db->logout_user($user_ID, $login_time, $u_type);
                if (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else if ($result) {
                    $response['success'] = true;
                    $response['message'] = "You have signed out successfully";
                    $response['redirect'] = "../logout.php";
                } else {
                    $response['success'] = false;
                    $response['message'] = "Error signing out";
                }
                echo json_encode($response);
            }

            // HANDLE REGISTRATION ACTION - REGISTRATION.PHP
            if ($action === "RegistrationForm") {

                $firstname     = $_POST['firstname'];
                $middlename      = $_POST['middlename'];
                $lastname    = $_POST['lastname'];
                $suffix         = $_POST['suffix'];
                $gender         = $_POST['gender'];
                $birthdate      = $_POST['birthdate'];
                $unit_street_num     = $_POST['unit_street_num'];
                $barangay        = $_POST['barangay'];
                $city_municipality          = $_POST['city_municipality'];
                $province       = $_POST['province'];
                $zip_code      = $_POST['zip_code']; 
                $contact      = $_POST['contact']; 
                $email      = $_POST['email']; 
                $password      = $_POST['password']; 
                $cpassword      = $_POST['cpassword']; 


                if ($password !== $cpassword) {
                    $response['message'] = "Passwords do not match.";
                    echo json_encode($response);
                    exit;
                }
                $result = $db->RegisterCustomer($firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $password);
                if (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else if ($result) {
                    $response['success'] = true;
                    $response['message'] = "Registration successful!";
                } else {
                    $response['success'] = false;
                    $response['message'] = "Registration failed!";
                }
                echo json_encode($response);
            } 

            // HANDLE UPDATE PROFILE INFO - USERS/PROFILE.PHP
            if ($action === "UpdateAdminDetails") {
                $user_ID           = $_POST['user_ID'];
                $firstname         = $_POST['firstname'];
                $middlename        = $_POST['middlename'];
                $lastname          = $_POST['lastname'];
                $suffix            = $_POST['suffix'];
                $gender            = $_POST['gender'];
                $birthdate         = $_POST['birthdate'];
                $unit_street_num   = $_POST['unit_street_num'];
                $barangay          = $_POST['barangay'];
                $city_municipality = $_POST['city_municipality'];
                $province          = $_POST['province'];
                $zip_code          = $_POST['zip_code'];
                $contact           = $_POST['contact'];
                $email             = $_POST['email'];

                $result = $db->UpdateAdminDetails($user_ID, $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $operator_ID, $loggedInUserType);
                
                if (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else if ($result) {
                    $response['success'] = true;
                    $response['message'] = "Updating profile successful!";
                } else {
                    $response['success'] = false;
                    $response['message'] = "Updating profile failed!";
                }
                echo json_encode($response);
            }

            // HANDLE UPDATE PROFILE PICTURE - USERS/PROFILE.PHP
            if ($action === 'updateProfileForm') {
                $user_ID = $_POST['updateProfile_user_Id'];
                $image   = $_FILES['image'];

                $timestamp = time();
                $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION); // Get the file extension
                $unique_filename = $timestamp . '.' . $file_extension;
                
                // Check file type
                $allowed_types = array('image/jpeg', 'image/png', 'image/gif');
                if (!in_array($image['type'], $allowed_types)) {
                    $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                    echo json_encode($response);
                    exit;
                }

                // Check file size
                if ($image['size'] > 500000) { // 500 KB (in bytes)
                    $response['success'] = false;
                    $response['message'] = "File size exceeds the limit (500 KB).";
                    echo json_encode($response);
                    exit;
                }

                // Check file extension
                $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
                $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
                if (!in_array(strtolower($file_extension), $allowed_extensions)) {
                    $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                    echo json_encode($response);
                    exit;
                }

                // Move the uploaded file to your desired directory
                $destination = '../uploads/user-images/' . $unique_filename;
                if (move_uploaded_file($image['tmp_name'], $destination)) {
                    $result = $db->updateProfileForm($user_ID, $unique_filename, $operator_ID, $loggedInUserType);
                    if (is_string($result)) {
                        $response['success'] = false;
                        $response['message'] = $result;
                    } else if ($result === true) {
                        $response['success'] = true;
                        $response['message'] = "Profile has been updated!";
                    } else {
                        $response['success'] = false;
                        $response['message'] = $result;
                    }
                    echo json_encode($response);
                } else {
                    $response['message'] = "Failed to move the uploaded file.";
                    echo json_encode($response);
                    exit;
                }
            }

            // HANDLE CHANGE PASSWORD - USERS/PROFILE.PHP
            if ($action === 'updateUserPassword') {
                $type = $_POST['type'];
                $user_Id     = $_POST['user_Id'];
                $OldPassword = $_POST['OldPassword'];
                $password    = $_POST['password'];
                $cpassword   = $_POST['cpassword'];

                $result = $db->updateUserPassword($type, $user_Id, $OldPassword, $password, $cpassword, $operator_ID, $loggedInUserType);
                if (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else if ($result === true) {
                    $response['success'] = true;
                    $response['message'] = "Password successfully changed";
                } else {
                    $response['success'] = false;
                    $response['message'] = "Error changing password";
                }
                echo json_encode($response);
            }

            // HANDLE UPDATE PROFILE INFO - USERS/PROFILE.PHP
            if ($action === "UpdateCustomerDetails") {
                $customer_ID           = $_POST['customer_ID'];
                $firstname         = $_POST['firstname'];
                $middlename        = $_POST['middlename'];
                $lastname          = $_POST['lastname'];
                $suffix            = $_POST['suffix'];
                $gender            = $_POST['gender'];
                $birthdate         = $_POST['birthdate'];
                $unit_street_num   = $_POST['unit_street_num'];
                $barangay          = $_POST['barangay'];
                $city_municipality = $_POST['city_municipality'];
                $province          = $_POST['province'];
                $zip_code          = $_POST['zip_code'];
                $contact           = $_POST['contact'];
                $email             = $_POST['email'];

                $result = $db->UpdateCustomerDetails($customer_ID, $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $operator_ID, $loggedInUserType);
                
                if (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else if ($result) {
                    $response['success'] = true;
                    $response['message'] = "Updating profile successful!";
                } else {
                    $response['success'] = false;
                    $response['message'] = "Updating profile failed!";
                }
                echo json_encode($response);
            }

            if ($action === 'updateStudentProfileForm') {
                $user_ID = $_POST['updateProfile_user_Id'];
                $image   = $_FILES['image'];

                $timestamp = time();
                $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION); // Get the file extension
                $unique_filename = $timestamp . '.' . $file_extension;
                
                // Check file type
                $allowed_types = array('image/jpeg', 'image/png', 'image/gif');
                if (!in_array($image['type'], $allowed_types)) {
                    $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                    echo json_encode($response);
                    exit;
                }

                // Check file size
                if ($image['size'] > 500000) { // 500 KB (in bytes)
                    $response['success'] = false;
                    $response['message'] = "File size exceeds the limit (500 KB).";
                    echo json_encode($response);
                    exit;
                }

                // Check file extension
                $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
                $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
                if (!in_array(strtolower($file_extension), $allowed_extensions)) {
                    $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                    echo json_encode($response);
                    exit;
                }

                // Move the uploaded file to your desired directory
                $destination = '../uploads/customer-images/' . $unique_filename;
                if (move_uploaded_file($image['tmp_name'], $destination)) {
                    $result = $db->updateStudentProfileForm($user_ID, $unique_filename, $operator_ID, $loggedInUserType);
                    if (is_string($result)) {
                        $response['success'] = false;
                        $response['message'] = $result;
                    } else if ($result === true) {
                        $response['success'] = true;
                        $response['message'] = "Profile has been updated!";
                    } else {
                        $response['success'] = false;
                        $response['message'] = $result;
                    }
                    echo json_encode($response);
                } else {
                    $response['message'] = "Failed to move the uploaded file.";
                    echo json_encode($response);
                    exit;
                }
            }

             // HANDLE CHANGE PASSWORD - USERS/PROFILE.PHP
            if ($action === 'updateStudentPassword') {
                $user_Id     = $_POST['user_Id'];
                $OldPassword = $_POST['OldPassword'];
                $password    = $_POST['password'];
                $cpassword   = $_POST['cpassword'];

                $result = $db->updateStudentPassword($user_Id, $OldPassword, $password, $cpassword, $operator_ID, $loggedInUserType);
                if (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else if ($result === true) {
                    $response['success'] = true;
                    $response['message'] = "Password successfully changed";
                } else {
                    $response['success'] = false;
                    $response['message'] = "Error changing password";
                }
                echo json_encode($response);
            }
// ADMINISTRATOR FUNCTION**********************************************************
    if ($action === "AddAdminForm") {

        $user_type         = $_POST['user_type'];
        $firstname         = $_POST['firstname'];
        $middlename        = $_POST['middlename'];
        $lastname          = $_POST['lastname'];
        $suffix            = $_POST['suffix'];
        $gender            = $_POST['gender'];
        $birthdate         = $_POST['birthdate'];
        $unit_street_num   = $_POST['unit_street_num'];
        $barangay          = $_POST['barangay'];
        $city_municipality = $_POST['city_municipality'];
        $province          = $_POST['province'];
        $zip_code          = $_POST['zip_code'];
        $contact           = $_POST['contact'];
        $email             = $_POST['email'];
        $password          = $_POST['password'];               
        $cpassword         = $_POST['cpassword'];   


        if ($password !== $cpassword) {
            $response['message'] = "Passwords do not match.";
            echo json_encode($response);
            exit;
        }

        // Check if contact number or email already exists
        $existingContact = $db->checkExistingContact($contact);
        $existingEmail = $db->checkExistingEmail($email);

        if ($existingContact['contactExists'] || $existingEmail['emailExists']) {
            $errorMessage = '';
            if($existingContact['contactExists']) {
                $errorMessage .= "Contact number already exists. ";
            }
            if($existingEmail['emailExists']) {
                $errorMessage .= "Email address already exists.";
            }
            $response['message'] = $errorMessage;
            echo json_encode($response);
            exit;
        }


        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            // Retrieve image file data
            $image = $_FILES['image'];

            $timestamp = time(); // Get current Unix timestamp
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION); // Get the file extension
            $unique_filename = $timestamp . '.' . $file_extension;
            
            // Check file type
            $allowed_types = array('image/jpeg', 'image/png', 'image/gif');
            if (!in_array($image['type'], $allowed_types)) {
                $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($response);
                exit;
            }

            // Check file size
            if ($image['size'] > 500000) { // 500 KB (in bytes)
                $response['success'] = false;
                $response['message'] = "File size exceeds the limit (500 KB).";
                echo json_encode($response);
                exit;
            }

            // Check file extension
            $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
            if (!in_array(strtolower($file_extension), $allowed_extensions)) {
                $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($response);
                exit;
            }


            // Move the uploaded file to your desired directory
            $destination = '../uploads/user-images/' . $unique_filename;
            if (move_uploaded_file($image['tmp_name'], $destination)) {
                $result = $db->CreateUser($firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $password, $unique_filename, $user_type, $operator_ID, $loggedInUserType);
                if (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else if ($result) {
                    $response['success'] = true;
                    $response['message'] = "Adding new ".$user_type." successful!";
                } else {
                    $response['success'] = false;
                    $response['message'] = "Adding new ".$user_type." failed!";
                }
                echo json_encode($response);
            } else {
                $response['message'] = "Failed to move the uploaded file.";
                echo json_encode($response);
                exit;
            }
        } else {
            $unique_filename = "avatar.png";
            $result = $db->CreateUser($firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $password, $unique_filename, $user_type, $operator_ID, $loggedInUserType);

            if (is_string($result)) {
                $response['message'] = $result;
            } else if ($result) {
                $response['success'] = true;
                $response['message'] = "Adding new ".$user_type." successful!";
            } else {
                $response['message'] = "Adding new ".$user_type." failed!";
            }
            echo json_encode($response);
        }
    }


    if ($action === "UpdateAdminForm") {

        $user_ID           = $_POST['user_ID'];
        $user_type         = $_POST['user_type'];
        $firstname         = $_POST['firstname'];
        $middlename        = $_POST['middlename'];
        $lastname          = $_POST['lastname'];
        $suffix            = $_POST['suffix'];
        $gender            = $_POST['gender'];
        $birthdate         = $_POST['birthdate'];
        $unit_street_num   = $_POST['unit_street_num'];
        $barangay          = $_POST['barangay'];
        $city_municipality = $_POST['city_municipality'];
        $province          = $_POST['province'];
        $zip_code          = $_POST['zip_code'];
        $contact           = $_POST['contact'];
        $email             = $_POST['email'];

        // Check if contact number or email already exists
        $existingContact = $db->checkExistingContact($contact, $user_ID);
        $existingEmail = $db->checkExistingEmail($email, $user_ID);

        if ($existingContact['contactExists'] || $existingEmail['emailExists']) {
            $errorMessage = '';
            if($existingContact['contactExists']) {
                $errorMessage .= "Contact number already exists. ";
            }
            if($existingEmail['emailExists']) {
                $errorMessage .= "Email address already exists.";
            }
            $response['message'] = $errorMessage;
            echo json_encode($response);
            exit;
        }


        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image = $_FILES['image'];

            $timestamp = time();
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION); // Get the file extension
            $unique_filename = $timestamp . '.' . $file_extension;
            
            // Check file type
            $allowed_types = array('image/jpeg', 'image/png', 'image/gif');
            if (!in_array($image['type'], $allowed_types)) {
                $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($response);
                exit;
            }

            // Check file size
            if ($image['size'] > 500000) { // 500 KB (in bytes)
                $response['success'] = false;
                $response['message'] = "File size exceeds the limit (500 KB).";
                echo json_encode($response);
                exit;
            }

            // Check file extension
            $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
            if (!in_array(strtolower($file_extension), $allowed_extensions)) {
                $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($response);
                exit;
            }

            // Move the uploaded file to your desired directory
            $destination = '../uploads/user-images/' . $unique_filename;
            if (move_uploaded_file($image['tmp_name'], $destination)) {
                $result = $db->UpdateUser($user_ID, $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $unique_filename, $user_type, $operator_ID, $loggedInUserType);

                if (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else if ($result === true) {
                    $response['success'] = true;
                    $response['message'] = "".$user_type." record has been updated!";
                } else {
                    $response['success'] = false;
                    $response['message'] = $result;
                }
                echo json_encode($response);
            } else {
                // Failed to move the file
                $response['message'] = "Failed to move the uploaded file.";
                echo json_encode($response);
                exit;
            }
        } else {
            $users = $db->getUsers($user_ID);
            $row2  = $users->fetch_assoc();
            $unique_filename = $row2['image'];
            
            $result = $db->UpdateUser($user_ID, $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $unique_filename, $user_type, $operator_ID, $loggedInUserType);
            if (is_string($result)) {
                $response['success'] = false;
                $response['message'] = $result;
            } else if ($result === true) {
                $response['success'] = true;
                $response['message'] = "".$user_type." record has been updated!";
            } else {
                $response['success'] = false;
                $response['message'] = $result;
            }
            echo json_encode($response);
        }
    }
// END ADMINISTRATOR FUNCTION**********************************************************


// CUSTOMER FUNCTION**********************************************************
    if ($action === "AddCustomerForm") {

        $firstname         = $_POST['firstname'];
        $middlename        = $_POST['middlename'];
        $lastname          = $_POST['lastname'];
        $suffix            = $_POST['suffix'];
        $gender            = $_POST['gender'];
        $birthdate         = $_POST['birthdate'];
        $unit_street_num   = $_POST['unit_street_num'];
        $barangay          = $_POST['barangay'];
        $city_municipality = $_POST['city_municipality'];
        $province          = $_POST['province'];
        $zip_code          = $_POST['zip_code'];
        $contact           = $_POST['contact'];
        $email             = $_POST['email'];

        // Check if contact number or email already exists
        $existingContact = $db->checkExistingContact($contact);
        $existingEmail = $db->checkExistingEmail($email);

        if ($existingContact['contactExists'] || $existingEmail['emailExists']) {
            $errorMessage = '';
            if($existingContact['contactExists']) {
                $errorMessage .= "Contact number already exists. ";
            }
            if($existingEmail['emailExists']) {
                $errorMessage .= "Email address already exists.";
            }
            $response['message'] = $errorMessage;
            echo json_encode($response);
            exit;
        }


        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            // Retrieve image file data
            $image = $_FILES['image'];

            $timestamp = time(); // Get current Unix timestamp
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION); // Get the file extension
            $unique_filename = $timestamp . '.' . $file_extension;
            
            // Check file type
            $allowed_types = array('image/jpeg', 'image/png', 'image/gif');
            if (!in_array($image['type'], $allowed_types)) {
                $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($response);
                exit;
            }

            // Check file size
            if ($image['size'] > 500000) { // 500 KB (in bytes)
                $response['success'] = false;
                $response['message'] = "File size exceeds the limit (500 KB).";
                echo json_encode($response);
                exit;
            }

            // Check file extension
            $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
            if (!in_array(strtolower($file_extension), $allowed_extensions)) {
                $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($response);
                exit;
            }


            // Move the uploaded file to your desired directory
            $destination = '../uploads/customer-images/' . $unique_filename;
            if (move_uploaded_file($image['tmp_name'], $destination)) {
                $result = $db->CreateCustomer($firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $unique_filename, $operator_ID, $loggedInUserType);
                if (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else if ($result) {
                    $response['success'] = true;
                    $response['message'] = "Adding new customer successful!";
                } else {
                    $response['success'] = false;
                    $response['message'] = "Adding new customer failed!";
                }
                echo json_encode($response);
            } else {
                $response['message'] = "Failed to move the uploaded file.";
                echo json_encode($response);
                exit;
            }
        } else {
            $unique_filename = "avatar.png";
            $result = $db->CreateCustomer($firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $unique_filename, $operator_ID, $loggedInUserType);

            if (is_string($result)) {
                $response['message'] = $result;
            } else if ($result) {
                $response['success'] = true;
                $response['message'] = "Adding new customer successful!";
            } else {
                $response['message'] = "Adding new customer failed!";
            }
            echo json_encode($response);
        }
    }

    if ($action === "UpdateCustomerForm") {

        $customer_ID   = $_POST['customer_ID'];
        $firstname         = $_POST['firstname'];
        $middlename        = $_POST['middlename'];
        $lastname          = $_POST['lastname'];
        $suffix            = $_POST['suffix'];
        $gender            = $_POST['gender'];
        $birthdate         = $_POST['birthdate'];
        $unit_street_num   = $_POST['unit_street_num'];
        $barangay          = $_POST['barangay'];
        $city_municipality = $_POST['city_municipality'];
        $province          = $_POST['province'];
        $zip_code          = $_POST['zip_code'];
        $contact           = $_POST['contact'];
        $email             = $_POST['email'];


        // Check if contact number or email already exists
        $existingContact = $db->checkExistingContact($contact, $customer_ID);
        $existingEmail = $db->checkExistingEmail($email, $customer_ID);

        if ($existingContact['contactExists'] || $existingEmail['emailExists']) {
            $errorMessage = '';
            if($existingContact['contactExists']) {
                $errorMessage .= "Contact number already exists. ";
            }
            if($existingEmail['emailExists']) {
                $errorMessage .= "Email address already exists.";
            }
            $response['message'] = $errorMessage;
            echo json_encode($response);
            exit;
        }


        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image = $_FILES['image'];

            $timestamp = time();
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION); 
            $unique_filename = $timestamp . '.' . $file_extension;
            
            // Check file type
            $allowed_types = array('image/jpeg', 'image/png', 'image/gif');
            if (!in_array($image['type'], $allowed_types)) {
                $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($response);
                exit;
            }

            // Check file size
            if ($image['size'] > 500000) { // 500 KB (in bytes)
                $response['success'] = false;
                $response['message'] = "File size exceeds the limit (500 KB).";
                echo json_encode($response);
                exit;
            }

            // Check file extension
            $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
            if (!in_array(strtolower($file_extension), $allowed_extensions)) {
                $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($response);
                exit;
            }

            // Move the uploaded file to your desired directory
            $destination = '../uploads/customer-images/' . $unique_filename;
            if (move_uploaded_file($image['tmp_name'], $destination)) {
                $result = $db->UpdateCustomer($customer_ID, $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $unique_filename, $operator_ID, $loggedInUserType);

                if (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else if ($result === true) {
                    $response['success'] = true;
                    $response['message'] = "Customer record has been updated!";
                } else {
                    $response['success'] = false;
                    $response['message'] = $result;
                }
                echo json_encode($response);
            } else {
                // Failed to move the file
                $response['message'] = "Failed to move the uploaded file.";
                echo json_encode($response);
                exit;
            }
        } else {
            $users = $db->getCustomerRecords($customer_ID);
            if ($users && $row2 = $users->fetch_assoc()) {
                $unique_filename = $row2['profile_img'];
            } else {
                $response['success'] = false;
                $response['message'] = "No record found for the provided user ID.";
                echo json_encode($response);
                exit;
            }
            
            $result = $db->UpdateCustomer($customer_ID, $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $unique_filename, $operator_ID, $loggedInUserType);
            if (is_string($result)) {
                $response['success'] = false;
                $response['message'] = $result;
            } else if ($result === true) {
                $response['success'] = true;
                $response['message'] = "Customer record has been updated!";
            } else {
                $response['success'] = false;
                $response['message'] = $result;
            }
            echo json_encode($response);
        }
    }
// END CUSTOMER FUNCTION**********************************************************



// USER FUNCTION**********************************************************
    if ($action === "AddUserForm") {

        $user_type         = 0;
        $firstname         = $_POST['firstname'];
        $middlename        = $_POST['middlename'];
        $lastname          = $_POST['lastname'];
        $suffix            = $_POST['suffix'];
        $gender            = $_POST['gender'];
        $birthdate         = $_POST['birthdate'];
        $civilstatus       = $_POST['civilstatus'];
        $religion          = $_POST['religion'];
        $unit_street_num   = $_POST['unit_street_num'];
        $barangay          = $_POST['barangay'];
        $city_municipality = $_POST['city_municipality'];
        $province          = $_POST['province'];
        $zip_code          = $_POST['zip_code'];
        $contact           = $_POST['contact'];
        $email             = $_POST['email'];
        $password          = $_POST['password'];               
        $cpassword         = $_POST['cpassword'];   

        if ($password !== $cpassword) {
            $response['message'] = "Passwords do not match.";
            echo json_encode($response);
            exit;
        }

        $existingContact = $db->checkExistingContact($contact);
        $existingEmail = $db->checkExistingEmail($email);

        if ($existingContact['contactExists'] || $existingEmail['emailExists']) {
            $errorMessage = '';
            if($existingContact['contactExists']) {
                $errorMessage .= "Contact number already exists. ";
            }
            if($existingEmail['emailExists']) {
                $errorMessage .= "Email address already exists.";
            }
            $response['message'] = $errorMessage;
            echo json_encode($response);
            exit;
        }


        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            // Retrieve image file data
            $image        = $_FILES['image'];

            $timestamp = time(); // Get current Unix timestamp
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION); // Get the file extension
            $unique_filename = $timestamp . '.' . $file_extension;
            
            // Check file type
            $allowed_types = array('image/jpeg', 'image/png', 'image/gif');
            if (!in_array($image['type'], $allowed_types)) {
                $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($response);
                exit;
            }

            // Check file size
            if ($image['size'] > 500000) { // 500 KB (in bytes)
                $response['success'] = false;
                $response['message'] = "File size exceeds the limit (500 KB).";
                echo json_encode($response);
                exit;
            }

            // Check file extension
            $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
            if (!in_array(strtolower($file_extension), $allowed_extensions)) {
                $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($response);
                exit;
            }

            // Move the uploaded file to your desired directory
            $destination = '../uploads/user-images/' . $unique_filename;
            if (move_uploaded_file($image['tmp_name'], $destination)) {
                $result = $db->CreateUser($firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $civilstatus, $religion, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $password, $emp_ID=NULL, $employment_status=NULL, $date_hired=NULL, $unique_filename, $user_type, $operator_ID, $loggedInUserType);
                if (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else if ($result) {
                    $response['success'] = true;
                    $response['message'] = "Adding new patient successful!";
                } else {
                    $response['success'] = false;
                    $response['message'] = "Adding new patient failed!";
                }
                echo json_encode($response);
            } else {
                $response['message'] = "Failed to move the uploaded file.";
                echo json_encode($response);
                exit;
            }
        } else {
            $unique_filename = "avatar.png";
            $result = $db->CreateUser($firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $civilstatus, $religion, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $password, $emp_ID=NULL, $employment_status=NULL, $date_hired=NULL, $unique_filename, $user_type, $operator_ID, $loggedInUserType);

            if (is_string($result)) {
                $response['message'] = $result;
            } else if ($result) {
                $response['success'] = true;
                $response['message'] = "Adding new patient successful!";
            } else {
                $response['message'] = "Adding new patient failed!";
            }
            echo json_encode($response);
        }
    }


    if ($action === "UpdateUserForm") {

        $user_ID           = $_POST['user_ID'];
        $user_type         = 0;
        $firstname         = $_POST['firstname'];
        $middlename        = $_POST['middlename'];
        $lastname          = $_POST['lastname'];
        $suffix            = $_POST['suffix'];
        $gender            = $_POST['gender'];
        $birthdate         = $_POST['birthdate'];
        $civilstatus       = $_POST['civilstatus'];
        $religion          = $_POST['religion'];
        $unit_street_num   = $_POST['unit_street_num'];
        $barangay          = $_POST['barangay'];
        $city_municipality = $_POST['city_municipality'];
        $province          = $_POST['province'];
        $zip_code          = $_POST['zip_code'];
        $contact           = $_POST['contact'];
        $email             = $_POST['email'];
        
        // Check if contact number or email or emp_ID already exists
        $existingContact = $db->checkExistingContact($contact, $user_ID);
        $existingEmail = $db->checkExistingEmail($email, $user_ID);

        if ($existingContact['contactExists'] || $existingEmail['emailExists']) {
            $errorMessage = '';
            if($existingContact['contactExists']) {
                $errorMessage .= "Contact number already exists. ";
            }
            if($existingEmail['emailExists']) {
                $errorMessage .= "Email address already exists.";
            }
            $response['message'] = $errorMessage;
            echo json_encode($response);
            exit;
        }


        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            // Retrieve image file data
            $image = $_FILES['image'];

            $timestamp = time(); // Get current Unix timestamp
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION); // Get the file extension
            $unique_filename = $timestamp . '.' . $file_extension;
            
            // Check file type
            $allowed_types = array('image/jpeg', 'image/png', 'image/gif');
            if (!in_array($image['type'], $allowed_types)) {
                $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($response);
                exit;
            }

            // Check file size
            if ($image['size'] > 500000) { // 500 KB (in bytes)
                $response['success'] = false;
                $response['message'] = "File size exceeds the limit (500 KB).";
                echo json_encode($response);
                exit;
            }

            // Check file extension
            $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
            if (!in_array(strtolower($file_extension), $allowed_extensions)) {
                $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($response);
                exit;
            }

            // Move the uploaded file to your desired directory
            $destination = '../uploads/user-images/' . $unique_filename;
            if (move_uploaded_file($image['tmp_name'], $destination)) {
                $result = $db->UpdateUser($user_ID, $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $civilstatus, $religion, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $emp_ID=NULL, $employment_status=NULL, $date_hired=NULL, $unique_filename, $user_type, $operator_ID, $loggedInUserType);

                if (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else if ($result === true) {
                    $response['success'] = true;
                    $response['message'] = "Patient record has been updated!";
                    $response['redirect'] = "users_mgmt.php?page=".$user_ID;
                } else {
                    $response['success'] = false;
                    $response['message'] = $result;
                }
                echo json_encode($response);
            } else {
                // Failed to move the file
                $response['message'] = "Failed to move the uploaded file.";
                echo json_encode($response);
                exit;
            }
        } else {
            $users = $db->getUsers($user_ID);
            $row2  = $users->fetch_assoc();
            $unique_filename = $row2['image'];
            $result = $db->UpdateUser($user_ID, $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $civilstatus, $religion, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $emp_ID=NULL, $employment_status=NULL, $date_hired=NULL, $unique_filename, $user_type, $operator_ID, $loggedInUserType);

            if (is_string($result)) {
                $response['success'] = false;
                $response['message'] = $result;
            } else if ($result === true) {
                $response['success'] = true;
                $response['message'] = "Patient record has been updated!";
                $response['redirect'] = "users_mgmt.php?page=".$user_ID;
            } else {
                $response['success'] = false;
                $response['message'] = $result;
            }
            echo json_encode($response);
        }
    }
// END USER FUNCTION**********************************************************


// PUBLIC CONTACT FORM FUNCTION**********************************************************
    if ($action === "contact_form") {

        $name    = $_POST['name'];
        $email   = $_POST['email'];
        $subject = $_POST['subject'];
        $message = $_POST['message'];

        $result = $db->contact_form($name, $email, $subject, $message);
        if ($result) {
            $response['success'] = true;
            $response['message'] = "Message sent successfully";
        } else {
            $response['success'] = false;
            $response['message'] = "Failed to send verification code";
        }
        echo json_encode($response);
    }
// END PUBLIC CONTACT FORM FUNCTION**********************************************************


// FUNCTION TO DELETE RECORDS**********************************************************
    if ($action === "delete_Record") {
        $table = $_POST['table'];
        $delete_column = $_POST['delete_column'];

        if (isset($_POST['delete_IDs']) && !empty($_POST['delete_IDs'])) {
            $delete_IDs = json_decode($_POST['delete_IDs'], true);
            if (is_array($delete_IDs)) {
                $result = $db->DeleteRecords($table, $delete_column, $delete_IDs, $operator_ID, $loggedInUserType);
            } else {
                $response['success'] = false;
                $response['message'] = "Invalid delete_IDs format.";
                echo json_encode($response);
                exit;
            }
        } else {
            $delete_ID = $_POST['delete_ID'];
            $result = $db->DeleteRecordForm($table, $delete_column, $delete_ID, $operator_ID, $loggedInUserType);
        }

        if ($result) {
            $response['success'] = true;
            $response['message'] = "Record(s) have been deleted!";
        } else {
            $response['success'] = false;
            $response['message'] = "Deleting record(s) failed!";
        }
        echo json_encode($response);
    }

    if ($action === "archive_Record") {
        $table = $_POST['table'];
        $delete_column = $_POST['delete_column'];

        if (isset($_POST['delete_IDs']) && !empty($_POST['delete_IDs'])) {
            $delete_IDs = json_decode($_POST['delete_IDs'], true);
            if (is_array($delete_IDs)) {
                $result = $db->ArchiveRecords($table, $delete_column, $delete_IDs, $operator_ID, $loggedInUserType);
            } else {
                $response['success'] = false;
                $response['message'] = "Invalid delete_IDs format.";
                echo json_encode($response);
                exit;
            }
        } else {
            $delete_ID = $_POST['delete_ID'];
            $result = $db->ArchiveRecordForm($table, $delete_column, $delete_ID, $operator_ID, $loggedInUserType);
        }

        if ($result) {
            $response['success'] = true;
            $response['message'] = "Record(s) have been deleted!";
        } else {
            $response['success'] = false;
            $response['message'] = "Deleting record(s) failed!";
        }
        echo json_encode($response);
    }

    if ($action === "restore_Record") {
        $table = $_POST['table'];
        $delete_column = $_POST['delete_column'];

        if (isset($_POST['delete_IDs']) && !empty($_POST['delete_IDs'])) {
            $delete_IDs = json_decode($_POST['delete_IDs'], true);
            if (is_array($delete_IDs)) {
                $result = $db->RestoreRecords($table, $delete_column, $delete_IDs, $operator_ID, $loggedInUserType);
            } else {
                $response['success'] = false;
                $response['message'] = "Invalid delete_IDs format.";
                echo json_encode($response);
                exit;
            }
        } else {
            $delete_ID = $_POST['delete_ID'];
            $result = $db->RestoreRecordForm($table, $delete_column, $delete_ID, $operator_ID, $loggedInUserType);
        }

        if ($result) {
            $response['success'] = true;
            $response['message'] = "Record(s) have been restored!";
        } else {
            $response['success'] = false;
            $response['message'] = "Restoring record(s) failed!";
        }
        echo json_encode($response);
    }
// END FUNCTION TO DELETE RECORDS**********************************************************


// FUNCTION SYSTEM SETTINGS**********************************************************
    if ($action === "AddSystemSettings") {
        $system_name = $_POST['system_name'];
        $about_us    = $_POST['about_us'];
        $address     = $_POST['address'];
        $email       = $_POST['email'];
        $contact     = $_POST['contact'];

        $gallery_images = [];

        if (isset($_FILES['gallery']) && count($_FILES['gallery']['name']) > 0) {
            for ($i = 0; $i < count($_FILES['gallery']['name']); $i++) {
                if ($_FILES['gallery']['error'][$i] === UPLOAD_ERR_OK) {
                    $image = [
                        'name' => $_FILES['gallery']['name'][$i],
                        'type' => $_FILES['gallery']['type'][$i],
                        'tmp_name' => $_FILES['gallery']['tmp_name'][$i],
                        'error' => $_FILES['gallery']['error'][$i],
                        'size' => $_FILES['gallery']['size'][$i]
                    ];

                    $timestamp = time() . "_$i";
                    $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
                    $unique_filename = $timestamp . '.' . $file_extension;

                    // Check file type
                    $allowed_types = array('image/jpeg', 'image/png', 'image/gif');
                    if (!in_array($image['type'], $allowed_types)) {
                        $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                        echo json_encode($response);
                        exit;
                    }

                    // Check file size
                    if ($image['size'] > 5000000) {
                        $response['success'] = false;
                        $response['message'] = "File size exceeds the limit (500 KB).";
                        echo json_encode($response);
                        exit;
                    }

                    // Check file extension
                    $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
                    if (!in_array(strtolower($file_extension), $allowed_extensions)) {
                        $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                        echo json_encode($response);
                        exit;
                    }

                    // Move the uploaded file to the gallery directory
                    $destination = '../uploads/gallery/' . $unique_filename;
                    if (move_uploaded_file($image['tmp_name'], $destination)) {
                        $gallery_images[] = $unique_filename;
                    } else {
                        $response['message'] = "Failed to move the uploaded gallery file.";
                        echo json_encode($response);
                        exit;
                    }
                }
            }
        }

        $gallery_imploded = implode(",", $gallery_images);

        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $image = $_FILES['logo'];

            $timestamp = time();
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
            $unique_filename = $timestamp . '.' . $file_extension;

            // Check file type
            $allowed_types = array('image/jpeg', 'image/png', 'image/gif');
            if (!in_array($image['type'], $allowed_types)) {
                $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($response);
                exit;
            }

            // Check file size
            if ($image['size'] > 5000000) {
                $response['success'] = false;
                $response['message'] = "File size exceeds the limit (500 KB).";
                echo json_encode($response);
                exit;
            }

            // Check file extension
            $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
            if (!in_array(strtolower($file_extension), $allowed_extensions)) {
                $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($response);
                exit;
            }

            // Move the uploaded file to your desired directory
            $destination = '../uploads/logo/' . $unique_filename;
            if (move_uploaded_file($image['tmp_name'], $destination)) {
                $result = $db->AddSystemSettings($system_name, $about_us, $address, $email, $contact, $unique_filename, $gallery_imploded);
                if (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else if ($result === true) {
                    $response['success'] = true;
                    $response['message'] = "System settings have been added!";
                } else {
                    $response['success'] = false;
                    $response['message'] = $result;
                }
                echo json_encode($response);
            } else {
                $response['message'] = "Failed to move the uploaded logo file.";
                echo json_encode($response);
                exit;
            }
        } else {
            $unique_filename = "avatar.png";
            $result = $db->AddSystemSettings($system_name, $about_us, $address, $email, $contact, $unique_filename, $gallery_imploded);
            if (is_string($result)) {
                $response['success'] = false;
                $response['message'] = $result;
            } else if ($result === true) {
                $response['success'] = true;
                $response['message'] = "System settings have been added!";
            } else {
                $response['success'] = false;
                $response['message'] = $result;
            }
            echo json_encode($response);
        }
    }


    if ($action === "UpdateSystemSettings") {
        $Id          = $_POST['Id'];
        $system_name = $_POST['system_name'];
        $about_us    = $_POST['about_us'];
        $address     = $_POST['address'];
        $email       = $_POST['email'];
        $contact     = $_POST['contact'];

        $gallery_images = [];

        // Handle gallery images upload if files are submitted
        if (isset($_FILES['gallery']) && count($_FILES['gallery']['name']) > 0) {
            for ($i = 0; $i < count($_FILES['gallery']['name']); $i++) {
                if ($_FILES['gallery']['error'][$i] === UPLOAD_ERR_OK) {
                    $image = [
                        'name' => $_FILES['gallery']['name'][$i],
                        'type' => $_FILES['gallery']['type'][$i],
                        'tmp_name' => $_FILES['gallery']['tmp_name'][$i],
                        'error' => $_FILES['gallery']['error'][$i],
                        'size' => $_FILES['gallery']['size'][$i]
                    ];

                    $timestamp = time() . "_$i";
                    $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
                    $unique_filename = $timestamp . '.' . $file_extension;

                    // Check file type
                    $allowed_types = array('image/jpeg', 'image/png', 'image/gif');
                    if (!in_array($image['type'], $allowed_types)) {
                        $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                        echo json_encode($response);
                        exit;
                    }

                    // Check file size
                    if ($image['size'] > 5000000) {
                        $response['success'] = false;
                        $response['message'] = "File size exceeds the limit (500 KB).";
                        echo json_encode($response);
                        exit;
                    }

                    // Move the uploaded file to the gallery directory
                    $destination = '../uploads/gallery/' . $unique_filename;
                    if (move_uploaded_file($image['tmp_name'], $destination)) {
                        $gallery_images[] = $unique_filename;
                    } else {
                        $response['message'] = "Failed to move the uploaded gallery file.";
                        echo json_encode($response);
                        exit;
                    }
                }
            }
        }

        // Get existing gallery images if no new ones are submitted
        if (empty($gallery_images)) {
            $settings = $db->getSystemSettings($Id);
            $row = $settings->fetch_assoc();
            $gallery_images = explode(",", $row['gallery']); // Get existing gallery images
        }

        $gallery_imploded = implode(",", $gallery_images);

        // Handle logo upload if file is submitted
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $image = $_FILES['logo'];

            $timestamp = time();
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
            $unique_filename = $timestamp . '.' . $file_extension;

            // Check file type
            $allowed_types = array('image/jpeg', 'image/png', 'image/gif');
            if (!in_array($image['type'], $allowed_types)) {
                $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
                echo json_encode($response);
                exit;
            }

            // Check file size
            if ($image['size'] > 5000000) {
                $response['success'] = false;
                $response['message'] = "File size exceeds the limit (500 KB).";
                echo json_encode($response);
                exit;
            }

            // Move the uploaded file to your desired directory
            $destination = '../uploads/logo/' . $unique_filename;
            if (move_uploaded_file($image['tmp_name'], $destination)) {
                $result = $db->UpdateSystemSettings($Id, $system_name, $about_us, $address, $email, $contact, $unique_filename, $gallery_imploded, $operator_ID, $loggedInUserType);
                if (is_string($result)) {
                    $response['success'] = false;
                    $response['message'] = $result;
                } else if ($result === true) {
                    $response['success'] = true;
                    $response['message'] = "System settings have been updated!";
                } else {
                    $response['success'] = false;
                    $response['message'] = $result;
                }
                echo json_encode($response);
            } else {
                $response['message'] = "Failed to move the uploaded logo file.";
                echo json_encode($response);
                exit;
            }
        } else {
            // Get existing logo if no new logo is uploaded
            $settings = $db->getSystemSettings($Id);
            $row = $settings->fetch_assoc();
            $unique_filename = $row['logo'];
            $result = $db->UpdateSystemSettings($Id, $system_name, $about_us, $address, $email, $contact, $unique_filename, $gallery_imploded, $operator_ID, $loggedInUserType);
            if (is_string($result)) {
                $response['success'] = false;
                $response['message'] = $result;
            } else if ($result === true) {
                $response['success'] = true;
                $response['message'] = "System settings have been updated!";
            } else {
                $response['success'] = false;
                $response['message'] = $result;
            }
            echo json_encode($response);
        }
    }
    

    if ($_POST['action'] === 'update_system_status') {
        $systemId = $_POST['systemId'];
        $newStatus = $_POST['newStatus'];

        // Perform update in the database
        $result = $db->updateSystemStatus($systemId, $newStatus, $operator_ID, $loggedInUserType);

        if ($result === true) {
            $response['success'] = true;
            $response['message'] = 'System status updated successfully!';
        } else {
            $response['success'] = false;
            $response['message'] = 'Failed to update system status.';
        }

        echo json_encode($response);
        exit;
    }
// END FUNCTION SYSTEM SETTINGS**********************************************************


// SERVICES FUNCTION**********************************************************
        if ($action === "SaveService") {
            $service_name = $_POST['service_name'];
            $service_desc = $_POST['service_desc'];
            $services_duration = $_POST['services_duration'];

            $result = $db->saveService($service_name, $service_desc, $services_duration, $operator_ID, $loggedInUserType);
            if (is_string($result)) {
                $response['success'] = false;
                $response['message'] = $result;
            } else if ($result === true) {
                $response['success'] = true;
                $response['message'] = "Service has been added!";
            } else {
                $response['success'] = false;
                $response['message'] = $result;
            }
            echo json_encode($response);
        }

        if ($action === "UpdateService") {
            $service_ID = $_POST['service_ID'];
            $service_name = $_POST['service_name'];
            $service_desc = $_POST['service_desc'];
            $services_duration = $_POST['services_duration'];

            $result = $db->updateService($service_ID, $service_name, $service_desc, $services_duration, $operator_ID, $loggedInUserType);
            if (is_string($result)) {
                $response['success'] = false;
                $response['message'] = $result;
            } else if ($result === true) {
                $response['success'] = true;
                $response['message'] = "Service has been updated!";
            } else {
                $response['success'] = false;
                $response['message'] = $result;
            }
            echo json_encode($response);
        }

        if ($action === "UpdateStatusService") {
            $service_ID = $_POST['service_ID'];
            $service_status = $_POST['service_status'];

            $result = $db->UpdateStatusService($service_ID, $service_status, $operator_ID, $loggedInUserType);
            if (is_string($result)) {
                $response['success'] = false;
                $response['message'] = $result;
            } else if ($result === true) {
                $response['success'] = true;
                $response['message'] = "Service status has been updated!";
            } else {
                $response['success'] = false;
                $response['message'] = $result;
            }
            echo json_encode($response);
        }
// END SERVICES FUNCTION**********************************************************


// VEHICLE SIZE FUNCTIONS *******************************************************
        if ($action === "SaveVehicleSize") {
            $vehicle_size_name = $_POST['vehicle_size_name'];

            $result = $db->saveVehicleSize($vehicle_size_name, $operator_ID, $loggedInUserType);
            if (is_string($result)) {
                $response['success'] = false;
                $response['message'] = $result;
            } else if ($result === true) {
                $response['success'] = true;
                $response['message'] = "Vehicle size has been added!";
            } else {
                $response['success'] = false;
                $response['message'] = $result;
            }
            echo json_encode($response);
        }

        if ($action === "UpdateVehicleSize") {
            $vehicle_size_ID = $_POST['vehicle_size_ID'];
            $vehicle_size_name = $_POST['vehicle_size_name'];

            $result = $db->updateVehicleSize($vehicle_size_ID, $vehicle_size_name, $operator_ID, $loggedInUserType);
            if (is_string($result)) {
                $response['success'] = false;
                $response['message'] = $result;
            } else if ($result === true) {
                $response['success'] = true;
                $response['message'] = "Vehicle size has been updated!";
            } else {
                $response['success'] = false;
                $response['message'] = $result;
            }
            echo json_encode($response);
        }
// END VEHICLE SIZE FUNCTIONS ****************************************************


// PRICING FUNCTION **********************************************************
    if ($action === "SavePricing") {
        $service_ID = $_POST['service_ID'];
        $size_ID = $_POST['size_ID'];
        $price = $_POST['price'];

        $result = $db->savePricing($service_ID, $size_ID, $price, $operator_ID, $loggedInUserType);
        if (is_string($result)) {
            $response['success'] = false;
            $response['message'] = $result;
        } else if ($result === true) {
            $response['success'] = true;
            $response['message'] = "Pricing has been added!";
        } else {
            $response['success'] = false;
            $response['message'] = $result;
        }
        echo json_encode($response);
    }

    if ($action === "UpdatePricing") {
        $price_ID = $_POST['price_ID'];
        $service_ID = $_POST['service_ID'];
        $size_ID = $_POST['size_ID'];
        $price = $_POST['price'];

        $result = $db->updatePricing($price_ID, $service_ID, $size_ID, $price, $operator_ID, $loggedInUserType);
        if (is_string($result)) {
            $response['success'] = false;
            $response['message'] = $result;
        } else if ($result === true) {
            $response['success'] = true;
            $response['message'] = "Pricing has been updated!";
        } else {
            $response['success'] = false;
            $response['message'] = $result;
        }
        echo json_encode($response);
    }
// END PRICING FUNCTION **********************************************************


// PROMO FUNCTIONS **********************************************************
    if ($action === "SavePromo") {
        $promo_name = $_POST['promo_name'];
        $promo_desc = $_POST['promo_desc'];
        $promo_duration = $_POST['promo_duration'];

        $result = $db->savePromo($promo_name, $promo_desc, $promo_duration, $operator_ID, $loggedInUserType);
        if (is_string($result)) {
            $response['success'] = false;
            $response['message'] = $result;
        } else if ($result === true) {
            $response['success'] = true;
            $response['message'] = "Promo has been added!";
        } else {
            $response['success'] = false;
            $response['message'] = $result;
        }
        echo json_encode($response);
    }

    if ($action === "UpdatePromo") {
        $promo_ID = $_POST['promo_ID'];
        $promo_name = $_POST['promo_name'];
        $promo_desc = $_POST['promo_desc'];
        $promo_duration = $_POST['promo_duration'];

        $result = $db->updatePromo($promo_ID, $promo_name, $promo_desc, $promo_duration, $operator_ID, $loggedInUserType);
        if (is_string($result)) {
            $response['success'] = false;
            $response['message'] = $result;
        } else if ($result === true) {
            $response['success'] = true;
            $response['message'] = "Promo has been updated!";
        } else {
            $response['success'] = false;
            $response['message'] = $result;
        }
        echo json_encode($response);
    }

    if ($action === "UpdateStatusPromo") {
        $promo_ID = $_POST['promo_ID'];
        $promo_status = $_POST['promo_status'];

        $result = $db->UpdateStatusPromo($promo_ID, $promo_status, $operator_ID, $loggedInUserType);
        if (is_string($result)) {
            $response['success'] = false;
            $response['message'] = $result;
        } else if ($result === true) {
            $response['success'] = true;
            $response['message'] = "Promo status has been updated!";
        } else {
            $response['success'] = false;
            $response['message'] = $result;
        }
        echo json_encode($response);
    }
// END PROMO FUNCTIONS **********************************************************


// PROMO PRICING FUNCTIONS **********************************************************
    if ($action === "SavePromoPricing") {
        $promo_id = $_POST['promo_id'];
        $size_id = $_POST['size_id'];
        $price = $_POST['price'];

        $result = $db->savePromoPricing($promo_id, $size_id, $price, $operator_ID, $loggedInUserType);
        if (is_string($result)) {
            $response['success'] = false;
            $response['message'] = $result;
        } else if ($result === true) {
            $response['success'] = true;
            $response['message'] = "Promo pricing has been added!";
        } else {
            $response['success'] = false;
            $response['message'] = $result;
        }
        echo json_encode($response);
    }

    if ($action === "UpdatePromoPricing") {
        $promo_pricing_ID = $_POST['promo_pricing_ID'];
        $promo_id = $_POST['promo_id'];
        $size_id = $_POST['size_id'];
        $price = $_POST['price'];

        $result = $db->updatePromoPricing($promo_pricing_ID, $promo_id, $size_id, $price, $operator_ID, $loggedInUserType);
        if (is_string($result)) {
            $response['success'] = false;
            $response['message'] = $result;
        } else if ($result === true) {
            $response['success'] = true;
            $response['message'] = "Promo pricing has been updated!";
        } else {
            $response['success'] = false;
            $response['message'] = $result;
        }
        echo json_encode($response);
    }

// END PROMO PRICING FUNCTIONS **********************************************************


         if ($action === 'createBooking') {
            // Collect form data
            $model            = $_POST['model'];
            $brand            = $_POST['brand'];
            $plate_number     = $_POST['plate_number'];
            $vehicle_size_ID  = $_POST['vehicle_size_ID'];
            $booking_date     = $_POST['booking_date'];
            $booking_time     = $_POST['booking_time'];
            $total_price      = $_POST['total_price'];
            $booking_type     = $_POST['type'];
            $reference_ID     = $_POST['reference_ID'];


            $vehicle_images = null;
            if (!empty($_FILES['vehicle_images']['name'])) {
                $vehicle_dir = '../uploads/vehicles/';
                $vehicle_file = $_FILES['vehicle_images'];  // This is the file array
                
                // Access the file name string
                $vehicle_extension = pathinfo($vehicle_file['name'], PATHINFO_EXTENSION);
                $unique_vehicle_name = time() . "_" . uniqid() . '.' . $vehicle_extension;
                $vehicle_path = $vehicle_dir . $unique_vehicle_name;

                // Check file size (5MB max)
                if ($vehicle_file['size'] > 5000000) { // 5 MB (in bytes)
                    $response['message'] = "Proof of payment file exceeds the size limit (5 MB).";
                    echo json_encode($response);
                    exit;
                }

                // Allowed file types (JPG, PNG, GIF)
                $allowed_types = array('image/jpeg', 'image/png', 'image/gif');
                if (!in_array($vehicle_file['type'], $allowed_types)) {
                    $response['message'] = "Only JPG, JPEG, PNG & GIF files are allowed for vehicle images.";
                    echo json_encode($response);
                    exit;
                }

                // Move the uploaded file to the desired directory
                if (move_uploaded_file($vehicle_file['tmp_name'], $vehicle_path)) {
                    $vehicle_images = $unique_vehicle_name;  // Save the filename to the variable
                } else {
                    $response['message'] = "Failed to upload proof of payment.";
                    echo json_encode($response);
                    exit;
                }
            }


            $proof_of_payment = null;
            if (!empty($_FILES['proof_of_payment']['name'])) {
                $payment_dir = '../uploads/payment-receipts/';
                $payment_file = $_FILES['proof_of_payment'];
                $payment_extension = pathinfo($payment_file['name'], PATHINFO_EXTENSION);
                $unique_payment_name = time() . "_" . uniqid() . '.' . $payment_extension;
                $payment_path = $payment_dir . $unique_payment_name;

                if ($payment_file['size'] > 5000000) { // 5 MB (in bytes)
                    $response['message'] = "Proof of payment file exceeds the size limit (5 MB).";
                    echo json_encode($response);
                    exit;
                }

                $allowed_payment_types = array('image/jpeg', 'image/png', 'image/gif', 'application/pdf');
                if (!in_array($payment_file['type'], $allowed_payment_types)) {
                    $response['message'] = "Only JPG, JPEG, PNG, GIF, or PDF files are allowed for proof of payment.";
                    echo json_encode($response);
                    exit;
                }

                if (move_uploaded_file($payment_file['tmp_name'], $payment_path)) {
                    $proof_of_payment = $unique_payment_name;
                } else {
                    $response['message'] = "Failed to upload proof of payment.";
                    echo json_encode($response);
                    exit;
                }
            }


            $result = $db->createBooking($operator_ID, $model, $brand, $plate_number, $vehicle_images, $booking_type, $reference_ID, $vehicle_size_ID, $booking_date, $booking_time, $proof_of_payment, $total_price);

            if (is_string($result)) {
                $response['success'] = false;
                $response['message'] = $result;
            } else if ($result === true) {
                $response['success'] = true;
                $response['message'] = "Booking has been created successfully!";
                $response['redirect'] = 'book.php?type='.$booking_type.'&id='.$reference_ID.' ';
            } else {
                $response['success'] = false;
                $response['message'] = "Failed to create booking.";
                $response['redirect'] = 'book.php?type='.$booking_type.'&id='.$reference_ID.' ';
            }

            echo json_encode($response);
            exit;
        }

        if($action === "CancelBooking") {
            $booking_ID = $_POST['booking_ID'];
            $result = $db->CancelBooking($booking_ID);

            if ($result) {
                $response['success'] = true;
                $response['message'] = "Booking has been cancelled";
            } else {
                $response['success'] = false;
                $response['message'] = "Failed to cancel booking.";
            }

            echo json_encode($response);
            exit;
        }

        if($action === "ConfirmBooking") {
            $booking_ID = $_POST['booking_ID'];
            $status = $_POST['status'];
            $result = $db->ConfirmBooking($booking_ID, $status);

            if ($result) {
                $response['success'] = true;
                $response['message'] = "Booking has been ".$status."";
            } else {
                $response['success'] = false;
                $response['message'] = "Failed to ".$status." booking.";
            }

            echo json_encode($response);
            exit;
        }

        if($action === "CompleteBooking") {
            $booking_ID = $_POST['booking_ID'];
            $status = "Completed";
            $result = $db->ConfirmBooking($booking_ID, $status);

            if ($result) {
                $response['success'] = true;
                $response['message'] = "Booking has been ".$status."";
            } else {
                $response['success'] = false;
                $response['message'] = "Failed to ".$status." booking.";
            }

            echo json_encode($response);
            exit;
        }

        if ($action === 'DeleteCustomer') {
            try {
                $customer_ID = $_POST['customer_ID'];
                
                // First check if customer has any bookings
                $check_sql = "SELECT COUNT(*) as count FROM bookings WHERE customer_ID = ?";
                $check_stmt = $db->conn->prepare($check_sql);
                
                if (!$check_stmt) {
                    throw new Exception("Prepare failed: " . $db->conn->error);
                }
                
                $check_stmt->bind_param("i", $customer_ID);
                $check_stmt->execute();
                $result = $check_stmt->get_result();
                $row = $result->fetch_assoc();
                
                if ($row['count'] > 0) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Cannot delete customer with existing bookings'
                    ]);
                    exit;
                }
                
                // If no bookings, proceed with deletion
                $sql = "DELETE FROM customer WHERE customer_ID = ?"; // Changed from customers to customer
                $stmt = $db->conn->prepare($sql);
                
                if (!$stmt) {
                    throw new Exception("Prepare failed: " . $db->conn->error);
                }
                
                $stmt->bind_param("i", $customer_ID);
                
                if ($stmt->execute()) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Customer deleted successfully'
                    ]);
                } else {
                    throw new Exception("Execute failed: " . $stmt->error);
                }
                
            } catch (Exception $e) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to delete customer: ' . $e->getMessage()
                ]);
            }
            exit;
        }

        if ($action === 'UpdateAdminRemarks') {
            try {
                $booking_ID = $_POST['booking_ID'];
                $admin_remarks = $_POST['admin_remarks'];
                
                $sql = "UPDATE bookings SET admin_remarks = ? WHERE booking_ID = ?";
                $stmt = $db->conn->prepare($sql);
                
                if (!$stmt) {
                    throw new Exception("Prepare failed: " . $db->conn->error);
                }
                
                $stmt->bind_param("si", $admin_remarks, $booking_ID);
                
                if ($stmt->execute()) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Admin remarks updated successfully'
                    ]);
                } else {
                    throw new Exception("Execute failed: " . $stmt->error);
                }
                
            } catch (Exception $e) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update admin remarks: ' . $e->getMessage()
                ]);
            }
            exit;
        }

        if ($action === 'UpdateCustomerRemarks') {
            $booking_ID = $_POST['booking_ID'];
            $remarks = $_POST['remarks'];
            
            $query = $db->conn->prepare("UPDATE bookings SET remarks = ? WHERE booking_ID = ?");
            $query->bind_param("si", $remarks, $booking_ID);
            
            if ($query->execute()) {
                echo json_encode(['success' => true, 'message' => 'Remarks updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update remarks']);
            }
            exit;
        }

        }
    }

    

?>  
