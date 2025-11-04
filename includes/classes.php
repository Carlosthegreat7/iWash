<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    // require '../PHPSpreadsheet/autoload.php';
    // use PhpOffice\PhpSpreadsheet\IOFactory;

    // require '../PHPMailer/src/Exception.php';
    // require '../PHPMailer/src/PHPMailer.php';
    // require '../PHPMailer/src/SMTP.php';
    if (!class_exists('PHPMailer\PHPMailer\Exception')) { require __DIR__ . '/../PHPMailer/src/Exception.php'; }
    if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) { require __DIR__ . '/../PHPMailer/src/PHPMailer.php'; }
    if (!class_exists('PHPMailer\PHPMailer\SMTP')) { require __DIR__ . '/../PHPMailer/src/SMTP.php'; }

    class db_class extends db_connect {
        
        public function __construct(){
            $this->connect();
        }
       
        // CHECK EXISTING CONTACT NUMBER - REGISTRATION.PHP
        public function checkExistingContact($contact, $user_ID = "") {

            if(!empty($user_ID)) {
                $queryID_number = $this->conn->prepare("SELECT * FROM users WHERE contact = ? AND user_ID != ?");
                $queryID_number->bind_param("si", $contact, $user_ID);
            } else {
                $queryID_number = $this->conn->prepare("SELECT * FROM users WHERE contact = ?");
                $queryID_number->bind_param("s", $contact);
            }

            $queryID_number->execute();
            $resultID_number = $queryID_number->get_result();
            
            $response = array('contactExists' => false);

            if ($resultID_number->num_rows > 0) {
                $response['contactExists'] = true;
            }

            $queryID_number->close();
            return $response;
        }

        // CHECK EXISTING EMAIL - REGISTRATION.PHP
        public function checkExistingEmail($email, $user_ID = "") {
            $response = array('emailExists' => false);

            if (!empty($user_ID)) {
                $queryUsers = $this->conn->prepare("SELECT 1 FROM users WHERE email = ? AND user_ID != ?");
                $queryUsers->bind_param("si", $email, $user_ID);
            } else {
                $queryUsers = $this->conn->prepare("SELECT 1 FROM users WHERE email = ?");
                $queryUsers->bind_param("s", $email);
            }

            $queryUsers->execute();
            $resultUsers = $queryUsers->get_result();
            if ($resultUsers->num_rows > 0) {
                $response['emailExists'] = true;
            }
            $queryUsers->close();

            if ($response['emailExists']) {
                return $response;
            }

            if (!empty($user_ID)) {
                $queryStudents = $this->conn->prepare("SELECT 1 FROM customer WHERE email = ? AND customer_ID != ?");
                $queryStudents->bind_param("si", $email, $user_ID);
            } else {
                $queryStudents = $this->conn->prepare("SELECT 1 FROM customer WHERE email = ?");
                $queryStudents->bind_param("s", $email);
            }

            $queryStudents->execute();
            $resultStudents = $queryStudents->get_result();
            if ($resultStudents->num_rows > 0) {
                $response['emailExists'] = true;
            }
            $queryStudents->close();

            return $response;
        }

        // HANDLE CHECK EXISTING EMAIL ACTION FOR FORGOT PASSWORD - FORGOTPASSWORD.PHP
        public function checkEmail($email, $type) {
            $response = array('exists' => false);
            
            if ($type === "Administrator") {
                $query = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
                $query->bind_param("s", $email);
            } else {
                $query = $this->conn->prepare("SELECT * FROM customer WHERE email = ?");
                $query->bind_param("s", $email);
            }

            $query->execute();
            $result = $query->get_result();
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $response['exists'] = true;
                $response['id'] = ($type === "Administrator") ? $row['user_ID'] : $row['customer_ID']; // Use the correct ID column based on the type
            }

            $query->close();
            return $response;
        }

        // GET USER BY TYPE - SENDCODE.PHP
        public function getUserByType($email, $id) {
            $query = $this->conn->prepare("SELECT * FROM users WHERE email = ? AND user_ID = ?");
            $query->bind_param("si", $email, $id);

            if ($query->execute()) {
                $result = $query->get_result();
                return $result;
            }
            return false;
        }

        public function sendCode($email, $id, $type) {
            $key = substr(number_format(time() * rand(), 0, '', ''), 0, 6);

            // Fetch user based on the type
            if ($type === 'Administrator') {
                $fetch_user = $this->getUserByType($email, $id);
            } else {
                $fetch_user = $this->getCustomerRecords($id); 
            }

            if ($fetch_user->num_rows > 0) {
                $user = $fetch_user->fetch_array();

                if ($type === 'Administrator') {
                    $query = $this->conn->prepare("UPDATE users SET verification_code = ? WHERE email = ? AND user_ID = ?");
                    $firstname = $user['firstname'];
                    $lastname = $user['lastname'];
                } else {
                    $query = $this->conn->prepare("UPDATE customer SET verification_code = ? WHERE email = ? AND customer_ID = ?");
                    $firstname = $user['firstname'];
                    $lastname = $user['lastname']; 
                }

                $query->bind_param("isi", $key, $email, $id);

                if ($query->execute()) {
                    
                    $bodyContent = "
                        <p>Dear " . htmlspecialchars($firstname) . ' ' . htmlspecialchars($lastname) . ",</p>
                        <p>Your verification code is: <b>" . $key . "</b>. Please keep this code confidential and do not share it with others.</p>
                        <p>To change your password, click <a href='http://localhost/techexpress/change-password.php?email=" . urlencode($email) . "&id=" . $id . "&&type=".$type."&action=ChangePass'>here</a>.</p>";

                    $this->sendEmail('Verification Code', $bodyContent, $email);

                    $query->close();
                    $this->conn->close();
                    return true;
                }
            }
            return false;
        }

        // VERIFY EMAIL BY VERIFICATION CODE - VERIFYCODE.PHP
        public function verifyEmail_by_code($email, $id, $code, $type) {
            if ($type === 'Administrator') {
                $query = $this->conn->prepare("SELECT * FROM users WHERE email = ? AND user_ID = ? AND verification_code = ? LIMIT 1 ");
            } else {
                $query = $this->conn->prepare("SELECT * FROM customer WHERE email = ? AND customer_ID = ? AND verification_code = ? LIMIT 1 ");
            }
            
            $query->bind_param("sii", $email, $id, $code);

            if ($query->execute()) {
                $result = $query->get_result();
                return $result;
            }
            return false;
        }

        // HANDLE VERIFICATION CODE - VERIFYCODE.PHP
        public function verifyCode($email, $id, $code, $type) {

            $fetch_user = $this->verifyEmail_by_code($email, $id, $code, $type);
            if ($fetch_user->num_rows > 0) {
                $user = $fetch_user->fetch_array();
                if ($type === 'Administrator') {
                    $query = $this->conn->prepare("UPDATE users SET verification_code=NULL WHERE email = ? AND user_ID = ?") or die($this->conn->error);
                } else {
                    $query = $this->conn->prepare("UPDATE customer SET verification_code=NULL WHERE email = ? AND customer_ID = ?") or die($this->conn->error);
                }
                
                $query->bind_param("si", $email, $id);
                if($query->execute()) {
                    $query->close();
                    $this->conn->close();
                    return true;
                }
            } 
            return false;
        }

        // HANDLE VERIFICATION OF ACCOUNT ACTION FROM EMAIL - ACCOUNT-VERIFICATION.PHP
        public function verifyUserAccount($user_ID, $email, $type) {
            if($type === 'Customer') {
                $query = $this->conn->prepare("UPDATE customer SET is_verified = 'Verified' WHERE customer_ID = ? AND email = ?") or die($this->conn->error);
            } else {
                $query = $this->conn->prepare("UPDATE users SET status = 1 WHERE user_ID = ? AND email = ?") or die($this->conn->error);
            }
            $query->bind_param("is", $user_ID, $email);
            if ($query->execute()) {
                $query->close();
                // $this->conn->close();
                return true;
            }
            return false;
        }
      
        // HANDLE CHANGEPASSWORD ACTION - CHANGEPASSWORD.PHP
        public function changePassword($email, $id, $type, $action_type, $password, $cpassword) {
          if ($password !== $cpassword) {
            return "Password does not matched";
            return false;
          }  else {
              $hashedPassword = password_hash($cpassword, PASSWORD_DEFAULT);
              if ($type === 'Administrator') {
                  if($action_type == "FirstChangePass") {
                    $query=$this->conn->prepare("UPDATE users SET is_password_changed=1, password = ? WHERE email = ? AND user_ID = ?") or die($this->conn->error);
                  } else {
                    $query=$this->conn->prepare("UPDATE users SET password = ? WHERE email = ? AND user_ID = ?") or die($this->conn->error);
                  }
              } else {
                  if($action_type == "FirstChangePass") {
                    $query=$this->conn->prepare("UPDATE customer SET is_password_changed=1, password = ? WHERE email = ? AND customer_ID = ?") or die($this->conn->error);
                  } else {
                    $query=$this->conn->prepare("UPDATE customer SET password = ? WHERE email = ? AND customer_ID = ?") or die($this->conn->error);
                  }
              }
              $query->bind_param("ssi", $hashedPassword, $email, $id);
              if($query->execute()){
                $query->close();
                $this->conn->close();
                return true;
              }
              return false;
          }
        }
        
        // HANDLE LOGIN ACTION - LOGIN.PHP
        public function admin_login($email, $password) {
            $check_attempts_query = $this->conn->prepare("SELECT attempts, last_attempt FROM login_attempts WHERE email = ?");
            $check_attempts_query->bind_param("s", $email);
            $check_attempts_query->execute();
            $attempts_result = $check_attempts_query->get_result();

            if ($attempts_result->num_rows > 0) {
                $attempts_row = $attempts_result->fetch_assoc();
                $attempts = $attempts_row['attempts'];
                $last_attempt = strtotime($attempts_row['last_attempt']);
                $current_time = time();

                // Check if the user is blocked
                if ($attempts >= 3 && ($current_time - $last_attempt) < 120) {
                    return "User is temporarily blocked. Please try again later.";
                } elseif ($attempts >= 3 && ($current_time - $last_attempt) >= 120) {
                    // Reset attempts after 2 minutes
                    $reset_attempts_query = $this->conn->prepare("UPDATE login_attempts SET attempts = 0 WHERE email = ?");
                    $reset_attempts_query->bind_param("s", $email);
                    $reset_attempts_query->execute();
                    $reset_attempts_query->close();
                }
            }


            $query = $this->conn->prepare("SELECT * FROM users WHERE email = ?") or die($this->conn->error);
            $query->bind_param("s", $email);
            if ($query->execute()) {
                $result = $query->get_result();
               

                if ($result->num_rows > 0) {
                    $fetch = $result->fetch_array();
                     $usertype = $fetch['user_type'];
                    $user_ID = $fetch['user_ID'];
                    $hashedPasswordFromDB = $fetch['password'];

                    if (password_verify($password, $hashedPasswordFromDB)) {
                        // if($fetch['status'] !== 1) {
                        //     $this->record_failed_attempt($email);
                        //     return "Only approved accounts are allowed to login";
                        // }

                        // Successful login, reset attempts
                        $this->conn->query("DELETE FROM login_attempts WHERE email = '$email'");

                        // Check if there is an ongoing session for this user
                        $previous_session_query = $this->conn->prepare("SELECT * FROM log_history WHERE user_ID = ? AND logout_datetime IS NULL AND usertype = ? ORDER BY log_Id DESC LIMIT 1");
                        $previous_session_query->bind_param("is", $user_ID, $usertype);
                        if ($previous_session_query->execute()) {
                            $previous_session_result = $previous_session_query->get_result();
                            $previous_session_row = $previous_session_result->fetch_assoc();

                            if ($previous_session_row) {
                                // If there is an ongoing session, update logout_remarks to 1
                                $update_query = $this->conn->prepare("UPDATE log_history SET logout_remarks = 1 WHERE log_Id = ? AND usertype = ? ");
                                $update_query->bind_param("is", $previous_session_row['log_Id'], $usertype);
                                $update_query->execute();
                                $update_query->close();
                            }
                            $previous_session_query->close();
                        }

                        // Insert new login record
                        $insert_query = $this->conn->prepare("INSERT INTO log_history (user_ID, usertype, login_datetime) VALUES (?, ?, NOW())");
                        $insert_query->bind_param("is", $user_ID, $usertype);
                        $insert_query->execute();
                        $insert_query->close();
                        return $fetch;
                    } else {
                        $this->record_failed_attempt($email);
                        return null;
                    }
                }  else {
                    $this->record_failed_attempt($email);
                    return null;
                }
            }
            return null;
        }

        // RECORD FAILED LOGIN ATTEMPTS
        private function record_failed_attempt($email) {
            $check_query = $this->conn->prepare("SELECT * FROM login_attempts WHERE email = ?");
            $check_query->bind_param("s", $email);
            $check_query->execute();
            $check_result = $check_query->get_result();

            if ($check_result->num_rows > 0) {
                $update_query = $this->conn->prepare("UPDATE login_attempts SET attempts = attempts + 1, last_attempt = NOW() WHERE email = ?");
                $update_query->bind_param("s", $email);
                $update_query->execute();
                $update_query->close();
            } else {
                $insert_query = $this->conn->prepare("INSERT INTO login_attempts (email, attempts, last_attempt) VALUES (?, 1, NOW())");
                $insert_query->bind_param("s", $email);
                $insert_query->execute();
                $insert_query->close();
            }
        }

        public function customer_login($email, $password) {
            // Check login attempts for this email
            $check_attempts_query = $this->conn->prepare("SELECT attempts, last_attempt FROM login_attempts WHERE email = ?");
            $check_attempts_query->bind_param("s", $email);
            $check_attempts_query->execute();
            $attempts_result = $check_attempts_query->get_result();

            if ($attempts_result->num_rows > 0) {
                $attempts_row = $attempts_result->fetch_assoc();
                $attempts = $attempts_row['attempts'];
                $last_attempt = strtotime($attempts_row['last_attempt']);
                $current_time = time();

                // Check if the user is blocked
                if ($attempts >= 3 && ($current_time - $last_attempt) < 120) {
                    return "User is temporarily blocked. Please try again later.";
                } elseif ($attempts >= 3 && ($current_time - $last_attempt) >= 120) {
                    // Reset attempts after 2 minutes
                    $reset_attempts_query = $this->conn->prepare("UPDATE login_attempts SET attempts = 0 WHERE email = ?");
                    $reset_attempts_query->bind_param("s", $email);
                    $reset_attempts_query->execute();
                    $reset_attempts_query->close();
                }
            }

            // Retrieve voter record from customer table
            $query = $this->conn->prepare("SELECT * FROM customer WHERE email = ?") or die($this->conn->error);
            $query->bind_param("s", $email);
            if ($query->execute()) {
                $result = $query->get_result();

                if ($result->num_rows > 0) {
                    $fetch = $result->fetch_array();
                    $usertype = "Customer";
                    $customer_ID = $fetch['customer_ID'];
                    $hashedPasswordFromDB = $fetch['password'];

                    if (password_verify($password, $hashedPasswordFromDB)) {
                        // if ($fetch['status'] !== 1) {
                        //     $this->record_failed_voter_attempt($email);
                        //     return "Only approved customer are allowed to login.";
                        // }

                        // Successful login, reset attempts
                        $this->conn->query("DELETE FROM login_attempts WHERE email = '$email'");

                        // Check if there is an ongoing session for this voter
                        $previous_session_query = $this->conn->prepare("SELECT * FROM log_history WHERE user_ID = ? AND logout_datetime IS NULL AND usertype = ? ORDER BY log_ID DESC LIMIT 1");
                        $previous_session_query->bind_param("is", $customer_ID, $usertype);
                        if ($previous_session_query->execute()) {
                            $previous_session_result = $previous_session_query->get_result();
                            $previous_session_row = $previous_session_result->fetch_assoc();

                            if ($previous_session_row) {
                                // If there is an ongoing session, update logout_remarks to 1
                                $update_query = $this->conn->prepare("UPDATE log_history SET logout_remarks = 1 WHERE log_ID = ? AND usertype=?");
                                $update_query->bind_param("is", $previous_session_row['log_ID'], $usertype);
                                $update_query->execute();
                                $update_query->close();
                            }
                            $previous_session_query->close();
                        }

                        // Insert new login record for voter
                        $insert_query = $this->conn->prepare("INSERT INTO log_history (user_ID, usertype, login_datetime) VALUES (?, ?, NOW())");
                        $insert_query->bind_param("is", $customer_ID, $usertype);
                        $insert_query->execute();
                        $insert_query->close();
                        return $fetch;
                    } else {
                        $this->record_failed_voter_attempt($email);
                        return null;
                    }
                } else {
                    $this->record_failed_voter_attempt($email);
                    return null;
                }
            }
            return null;
        }

        // RECORD FAILED LOGIN ATTEMPTS FOR customer
        private function record_failed_voter_attempt($email) {
            $check_query = $this->conn->prepare("SELECT * FROM login_attempts WHERE email = ?");
            $check_query->bind_param("s", $email);
            $check_query->execute();
            $check_result = $check_query->get_result();

            if ($check_result->num_rows > 0) {
                $update_query = $this->conn->prepare("UPDATE login_attempts SET attempts = attempts + 1, last_attempt = NOW() WHERE email = ?");
                $update_query->bind_param("s", $email);
                $update_query->execute();
                $update_query->close();
            } else {
                $insert_query = $this->conn->prepare("INSERT INTO login_attempts (email, attempts, last_attempt) VALUES (?, 1, NOW())");
                $insert_query->bind_param("s", $email);
                $insert_query->execute();
                $insert_query->close();
            }
        }

        // HANDLE LOGOUT ACTION - INCLUDES/HEADER.PHP
        public function logout_user($user_ID, $login_time, $usertype) {
            $update_query = $this->conn->prepare("UPDATE log_history SET logout_datetime = NOW() WHERE user_ID = ? AND login_datetime = ? AND usertype = ?");
            $update_query->bind_param("isi", $user_ID, $login_time, $usertype);

            if ($update_query->execute()) {
                $update_query->close();
                return true;
            } else {
                $error = $update_query->error;
                $update_query->close();
                return "Error updating logout: " . $error;
            }
        }

        // HANDLE LOGIN HISTORY - LOGIN_HISTORY.PHP
        public function login_history($user_ID = ""){
            if(!empty($user_ID)) {
                $query=$this->conn->prepare("SELECT * FROM log_history l JOIN users u ON l.user_ID=u.user_ID WHERE l.user_ID = ? ") or die($this->conn->error);
                $query->bind_param("i", $user_ID);
            } else {
                $query=$this->conn->prepare("SELECT * FROM log_history l JOIN users u ON l.user_ID=u.user_ID") or die($this->conn->error);
            }
            if($query->execute()){
                $result=$query->get_result();
                return $result;  
            }
        }

// USER FUNCTION**********************************************************        
        public function UpdateAdminDetails($user_ID, $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $operator_ID, $loggedInUserType) {

            $existingPhone = $this->checkExistingContact($contact, $user_ID);
            $existingEmail = $this->checkExistingEmail($email, $user_ID);

            // If contact number already exists, return error
            if ($existingPhone['contactExists']) {
                return "Contact number already exists";
            }

            // If email address already exists, return error
            if ($existingEmail['emailExists']) {
                return "Email address already exists";
            }

            // Proceed with the update if no existing contact or email found
            $updateQuery = $this->conn->prepare("UPDATE users SET firstname=?, middlename=?, lastname=?, suffix=?, gender=?, birthdate=?, unit_street_num=?, barangay=?, city_municipality=?, province=?, zip_code=?, contact=?, email=? WHERE user_ID=?");
            $updateQuery->bind_param("sssssssssssssi", $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $user_ID);

            if ($updateQuery->execute()) {
                $updateQuery->close();
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update information", "Updated information of: " . $firstname.' '.$lastname);
                $this->conn->close();
                return true;
            } else {
                return false;
            }
        }

        public function updateProfileForm($user_ID, $unique_filename, $operator_ID, $loggedInUserType) {
            $query = $this->conn->prepare("UPDATE users SET image = ? WHERE user_ID = ?");
            $query->bind_param("si", $unique_filename, $user_ID);
            $success = $query->execute();
            $query->close();
            $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update profile", "Updated profile picture");
            return $success;
        }

        public function updateUserPassword($type, $user_ID, $OldPassword, $password, $cpassword, $operator_ID, $loggedInUserType) {
            // Determine the table based on the user type
            $table = ($type === 'Administrator') ? 'users' : 'customer';
            $target_ID = ($type === 'Administrator') ? 'user_ID' : 'voter_ID';

            
            // Prepare the query to select the password from the correct table
            $query = $this->conn->prepare("SELECT password FROM $table WHERE $user_ID = ?");
            $query->bind_param("i", $user_ID);
            $query->execute();
            $query->store_result(); // Store the result to check the number of rows
            
            if ($query->num_rows === 0) {
                $query->close();
                return 'User not found'; // Or handle this scenario as appropriate
            }
            
            $query->bind_result($stored_password);
            $query->fetch();
            $query->close();

            // Verify if the old password matches the stored password
            if (!password_verify($OldPassword, $stored_password)) {
                return 'Old password is incorrect';
            }

            // Check if the new password and confirm password match
            if ($password !== $cpassword) {
                return 'New password and Confirm password do not match';
            }

            // Hash the new password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Prepare the query to update the password in the correct table
            $query = $this->conn->prepare("UPDATE $table SET password = ? WHERE $user_ID = ?");
            $query->bind_param("si", $hashedPassword, $user_ID);
            $success = $query->execute();
            $query->close();

            // Record the audit trail (assuming the function exists)
            $this->recordAuditTrail($operator_ID, $loggedInUserType, "Change password", "Changed password from: ".$OldPassword);

            return $success;
        }

        public function UpdateCustomerDetails($customer_ID, $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $operator_ID, $loggedInUserType) {

             if(empty($birthdate)) {
                $birthdate = null;
            }

            if(empty($zip_code)) {
                $zip_code = null;
            }

            $existingPhone = $this->checkExistingContact($contact, $customer_ID);
            $existingEmail = $this->checkExistingEmail($email, $customer_ID);

            // If contact number already exists, return error
            if ($existingPhone['contactExists']) {
                return "Contact number already exists";
            }

            // If email address already exists, return error
            if ($existingEmail['emailExists']) {
                return "Email address already exists";
            }

            // Proceed with the update if no existing contact or email found
            $updateQuery = $this->conn->prepare("UPDATE customer SET firstname=?, middlename=?, lastname=?, suffix=?, gender=?, birthdate=?, unit_street_num=?, barangay=?, city_municipality=?, province=?, zip_code=?, contact=?, email=? WHERE customer_ID=?");
            $updateQuery->bind_param("sssssssssssssi", $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $customer_ID);

            if ($updateQuery->execute()) {
                $updateQuery->close();
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update information", "Updated information of: " . $firstname.' '.$lastname);
                $this->conn->close();
                return true;
            } else {
                return false;
            }
        }

        public function updateStudentProfileForm($customer_ID, $unique_filename, $operator_ID, $loggedInUserType) {
            $query = $this->conn->prepare("UPDATE customer SET profile_img = ? WHERE customer_ID = ?");
            $query->bind_param("si", $unique_filename, $customer_ID);
            $success = $query->execute();
            $query->close();
            $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update profile", "Updated profile picture");
            return $success;
        }

        public function updateStudentPassword($customer_ID, $OldPassword, $password, $cpassword, $operator_ID, $loggedInUserType) {
            
            $query = $this->conn->prepare("SELECT password FROM customer WHERE customer_ID = ?");
            $query->bind_param("i", $customer_ID);
            $query->execute();
            $query->store_result();
            
            if ($query->num_rows === 0) {
                $query->close();
                return 'User not found';
            }
            
            $query->bind_result($stored_password);
            $query->fetch();
            $query->close();

            if (!password_verify($OldPassword, $stored_password)) {
                return 'Old password is incorrect';
            }

            if ($password !== $cpassword) {
                return 'New password and Confirm password do not match';
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $query = $this->conn->prepare("UPDATE customer SET password = ? WHERE customer_ID = ?");
            $query->bind_param("si", $hashedPassword, $user_ID);
            $success = $query->execute();
            $query->close();

            $this->recordAuditTrail($operator_ID, $loggedInUserType, "Change password", "Changed password from: ".$OldPassword);

            return $success;
        }
       
        public function getUsers($id=""){
            if(!empty($id)) {
                $query=$this->conn->prepare("SELECT * FROM users  WHERE user_ID='$id'") or die($this->conn->error);
            } else {
                $query=$this->conn->prepare("SELECT * FROM users") or die($this->conn->error);
            }
            if($query->execute()){
                $result=$query->get_result();
                return $result;  
            }
        }

        public function getTypeOfUser($user_type) {
            try {
                $query = $this->conn->prepare("SELECT * FROM users WHERE user_type = ?");
                $query->bind_param("i", $user_type);
                if ($query->execute()) {
                    $result = $query->get_result();
                    return $result;
                } else {
                    throw new Exception("Query execution failed: " . $query->error);
                }
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage();
                return false;
            }
        }

        public function CreateUser($firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $password, $unique_filename, $user_type = "Owner", $operator_ID = "", $loggedInUserType = "") {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insertQuery = $this->conn->prepare("INSERT INTO users (firstname, middlename, lastname, suffix, gender, birthdate, unit_street_num, barangay, city_municipality, province, zip_code, contact, email, password, image, user_type) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

            $insertQuery->bind_param("ssssssssssssssss", $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $hashedPassword, $unique_filename, $user_type);

            if ($insertQuery->execute()) {

                $user_ID = $this->conn->insert_id;
                $insertQuery->close();

                if (!empty($operator_ID)) {
                    $this->recordAuditTrail($operator_ID, $loggedInUserType, "Add new " . $user_type, "Added new " . $user_type . ": " . $firstname . ' ' . $lastname);
                }

                // $verificationLink = "http://localhost/techexpress/account-verification.php?type=Customer&user_ID=" . urlencode($user_ID);
                // $bodyContent = "
                //     <p>Dear " . htmlspecialchars(ucwords($firstname)) . ",</p>
                //     <p>Your account has been successfully created. Below are your credentials:</p>
                //     <p><strong>Full Name:</strong> " . htmlspecialchars(ucwords($firstname . ' ' . $middlename . ' ' . $lastname . ' ' . $suffix)) . "</p>
                //     <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
                //     <p><strong>Password:</strong> " . $password . "</p>
                //     <p>Please verify your email address by clicking the link below:</p>
                //     <p><a href='" . htmlspecialchars($verificationLink) . "'>Verify Email</a></p>";

                // $this->sendEmail('Admin Account Creation', $bodyContent, $email);

                $this->conn->close();
                return true;
            } else {
                $insertQuery->close();
                $this->conn->close();
                return false;
            }
        }

        public function UpdateUser($user_ID, $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $unique_filename, $user_type = "Owner", $operator_ID = "", $loggedInUserType = "") {
            
            $response = array('success' => false);
            $updateQuery = $this->conn->prepare("UPDATE users SET user_type=?, firstname=?, middlename=?, lastname=?, suffix=?, gender=?, birthdate=?, unit_street_num=?, barangay=?, city_municipality=?, province=?, zip_code=?, contact=?, email=?, image=? WHERE user_ID = ?");
            $updateQuery->bind_param("sssssssssssssssi", $user_type, $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $unique_filename, $user_ID);

            if ($updateQuery->execute()) {
                $updateQuery->close();
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update ".$user_type."", "Updated ".$user_type.": ".$firstname.' '.$lastname);
                $this->conn->close();
                return true;
            } else {
                return false;
            }
        }
// END USER FUNCTION**********************************************************


// customer FUNCTION**********************************************************
        public function getCustomerRecords($customer_ID = "") {

            if(!empty($customer_ID)) {
                $query=$this->conn->prepare("SELECT * FROM customer  WHERE customer_ID='$customer_ID'") or die($this->conn->error);
            } else {
                $query=$this->conn->prepare("SELECT * FROM customer") or die($this->conn->error);
            }
            if($query->execute()){
                $result=$query->get_result();
                return $result;  
            }
        }

        public function getStudentRecordsForReports($dept_ID = null, $section_ID = null, $date_from = null, $date_to = null, $logged_in_admin_coordinator_ID = null, $loggedInUserType = null) {
                $conditions = ["s.is_deleted = 0"];
                $params = [];
                $types = "";

               if ($loggedInUserType === 0 && $logged_in_admin_coordinator_ID) {
                    $loggedinDetailsResult = $this->getUsers($logged_in_admin_coordinator_ID);
                    
                    if ($loggedinDetailsResult && $loggedinDetailsResult->num_rows > 0) {
                        $loggedinDetails = $loggedinDetailsResult->fetch_assoc();
                        $dept_ID = $loggedinDetails['dept_ID'];
                    } else {
                        $dept_ID = null;
                    }
                }

                if ($dept_ID) {
                    $conditions[] = "s.dept_ID = ?";
                    $params[] = $dept_ID;
                    $types .= "i";
                }

                if ($section_ID) {
                    $conditions[] = "s.section_ID = ?";
                    $params[] = $section_ID;
                    $types .= "i";
                }

                if ($date_from) {
                    $conditions[] = "DATE(s.created_at) >= ?";
                    $params[] = $date_from;
                    $types .= "s";
                }

                if ($date_to) {
                    $conditions[] = "DATE(s.created_at) <= ?";
                    $params[] = $date_to;
                    $types .= "s";
                }

                $query = "
                    SELECT 
                        s.*, s.created_at AS s_created_at,
                        d.dept_name AS department_name, 
                        sec.section_name AS section_name
                    FROM customer s
                    LEFT JOIN department d ON s.dept_ID = d.dept_ID
                    LEFT JOIN section sec ON s.section_ID = sec.section_ID
                    WHERE " . implode(" AND ", $conditions) . "
                    ORDER BY s.lastname, s.firstname";

                $stmt = $this->conn->prepare($query);
                if ($types) {
                    $stmt->bind_param($types, ...$params);
                }

                if ($stmt->execute()) {
                    $result = $stmt->get_result();
                    $stmt->close();
                    return $result->fetch_all(MYSQLI_ASSOC);
                } else {
                    $stmt->close();
                    return false;
                }
        }

        public function generatePassword($length = 12) {
            $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+';
            $charactersLength = strlen($characters);
            $randomPassword = '';

            for ($i = 0; $i < $length; $i++) {
                $randomPassword .= $characters[random_int(0, $charactersLength - 1)];
            }

            return $randomPassword;
        }

        public function CreateCustomer($firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $unique_filename, $operator_ID = "", $loggedInUserType = "") {

            $password = $this->generatePassword();
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $verification_code = md5(uniqid(rand(), true));
            $insertQuery = $this->conn->prepare("INSERT INTO customer (firstname, middlename, lastname, suffix, gender, birthdate, unit_street_num, barangay, city_municipality, province, zip_code, contact, email, password, profile_img) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");



            $insertQuery->bind_param("sssssssssssssss", $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $hashedPassword, $unique_filename);

            if ($insertQuery->execute()) {
                $customer_ID = $this->conn->insert_id;
                $insertQuery->close();

                // Record the audit trail (optional)
                if (!empty($operator_ID)) {
                    $this->recordAuditTrail($operator_ID, $loggedInUserType, "Add new Customer", "Added new customer: " . $firstname . ' ' . $lastname . " with ID: " . $customer_ID);
                }

                // Construct Email Content for verification
                $verificationLink = "http://localhost/techexpress/account-verification.php?type=Customer&user_ID=" . urlencode($customer_ID) . "&verification_code=" . urlencode($verification_code);
                $bodyContent = "
                    <p>Dear " . htmlspecialchars(ucwords($firstname)) . ",</p>
                    <p>Your customer account has been successfully created. Below are your credentials:</p>
                    <p><strong>Full Name:</strong> " . htmlspecialchars(ucwords($firstname . ' ' . $middlename . ' ' . $lastname . ' ' . $suffix)) . "</p>
                    <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
                    <p><strong>Password:</strong> " . $password . "</p>
                    <p>Please verify your email address by clicking the link below:</p>
                    <p><a href='" . htmlspecialchars($verificationLink) . "'>Verify Email</a></p>";

                // Send the email
                $this->sendEmail('Customer Account Creation', $bodyContent, $email);

                $this->conn->close();
                return true;
            } else {
                $insertQuery->close();
                $this->conn->close();
                return false;
            }
        }

        public function RegisterCustomer($firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $password) {

            if(empty($birthdate)) {
                $birthdate = null;
            }

            if(empty($zip_code)) {
                $zip_code = null;
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $verification_code = md5(uniqid(rand(), true));
            $insertQuery = $this->conn->prepare("INSERT INTO customer (firstname, middlename, lastname, suffix, gender, birthdate, unit_street_num, barangay, city_municipality, province, zip_code, contact, email, password, profile_img) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'avatar.png')");
            $insertQuery->bind_param("ssssssssssssss", $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $hashedPassword);

            if ($insertQuery->execute()) {
                $customer_ID = $this->conn->insert_id;
                $insertQuery->close();

                // Record the audit trail (optional)
                if (!empty($operator_ID)) {
                    $this->recordAuditTrail($operator_ID, $loggedInUserType, "Add new Customer", "Added new customer: " . $firstname . ' ' . $lastname . " with ID: " . $customer_ID);
                }

                // Construct Email Content for verification
                $verificationLink = "http://localhost/techexpress/account-verification.php?type=Customer&user_ID=" . urlencode($customer_ID) . "&verification_code=" . urlencode($verification_code);
                $bodyContent = "
                    <p>Dear " . htmlspecialchars(ucwords($firstname)) . ",</p>
                    <p>Your customer account has been successfully created. Below are your credentials:</p>
                    <p><strong>Full Name:</strong> " . htmlspecialchars(ucwords($firstname . ' ' . $middlename . ' ' . $lastname . ' ' . $suffix)) . "</p>
                    <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
                    <p><strong>Password:</strong> " . $password . "</p>
                    <p>Please verify your email address by clicking the link below:</p>
                    <p><a href='" . htmlspecialchars($verificationLink) . "'>Verify Email</a></p>";

                // Send the email
                $this->sendEmail('Customer Account Creation', $bodyContent, $email);

                $this->conn->close();
                return true;
            } else {
                $insertQuery->close();
                $this->conn->close();
                return false;
            }
        }

        public function UpdateCustomer($customer_ID, $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $unique_filename, $operator_ID = "", $loggedInUserType = "") {

            $response = array('success' => false);
            $updateQuery = $this->conn->prepare("UPDATE customer SET firstname=?, middlename=?, lastname=?, suffix=?, gender=?, birthdate=?, unit_street_num=?, barangay=?, city_municipality=?, province=?, zip_code=?, contact=?, email=?, profile_img=? WHERE customer_ID = ?");
            $updateQuery->bind_param("ssssssssssssssi", $firstname, $middlename, $lastname, $suffix, $gender, $birthdate, $unit_street_num, $barangay, $city_municipality, $province, $zip_code, $contact, $email, $unique_filename, $customer_ID);

            if ($updateQuery->execute()) {
                $updateQuery->close();
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update Customer", "Updated Customer: ".$firstname.' '.$lastname);
                $this->conn->close();
                return true;
            } else {
                return false;
            }
        }
// END customer FUNCTION**********************************************************


// CONTACT EMAIL MESSAGING**********************************************************
        private function getEmailTemplate($bodyContent, $system_name) {
            return '
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <style>
                    body {
                        font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;
                        line-height: 1.6;
                        margin: 0;
                        padding: 0;
                        background-color: #f4f5f6;
                        color: #333333;
                    }
                    .container {
                        max-width: 600px;
                        margin: 30px auto;
                        padding: 20px;
                        border: 1px solid #e0e0e0;
                        border-radius: 8px;
                        background-color: #ffffff;
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                    }
                    .header {
                        text-align: center;
                        margin-bottom: 20px;
                        padding-bottom: 20px;
                        border-bottom: 1px solid #e0e0e0;
                    }
                    .header div {
                        font-size: 28px;
                        font-weight: bold;
                        color: #007BFF;
                        letter-spacing: 1px;
                    }
                    .message {
                        color: #495057;
                        margin-bottom: 20px;
                        font-size: 16px;
                        line-height: 1.8;
                    }
                    .footer {
                        color: #6c757d;
                        font-size: 14px;
                        margin-top: 20px;
                        border-top: 1px solid #e0e0e0;
                        padding-top: 10px;
                        text-align: center;
                    }
                    .contact-info {
                        font-size: 14px;
                        margin-top: 20px;
                        padding-top: 10px;
                        text-align: center;
                        color: #6c757d;
                    }
                    .contact-info p {
                        margin: 4px 0;
                    }
                </style>
            </head>
            <body>
                <div class="container">
                    <div class="header">
                        <div>'.$system_name.'</div>
                    </div>
                    <div class="message">' . $bodyContent . '</div>
                    <div class="footer">
                        <strong>NOTE:</strong> This is a system-generated email.
                    </div>
                </div>
            </body>
            </html>';
        }

        public function sendEmail($subject, $messageContent, $recipientEmail) {

            $system_settings = $this->getActiveSystemSettings();
            $system_info = null;

            if($system_settings->num_rows === 0) {
                $system_info = [
                    'system_name' => 'Default System Name',
                    'address' => 'Default Address',
                    'contact' => '09123456789',
                    'email' => 'oneeliteautomotive@gmail.com',
                    'about_us' => 'Sample description',
                    'logo' => 'avatar.png',
                    'logo' => 'avatar.png'
                ];
            } else {
                $system_info = $system_settings->fetch_assoc();
            }

            $mail = new PHPMailer(true);
            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'oneeliteautomotive@gmail.com';
                $mail->Password = 'tunpbdwlnnjgqzck';
                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    )
                );
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;

                // Recipients
                $mail->setFrom('oneeliteautomotive@gmail.com', $system_info['system_name']);
                $mail->addAddress($recipientEmail);
                $mail->addReplyTo('oneeliteautomotive@gmail.com');

                // Content
                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body = $this->getEmailTemplate($messageContent, $system_info['system_name']);

                $mail->send();
            } catch (Exception $e) {
                $mail->ErrorInfo;
            }
        }

        // CONTACT EMAIL MESSAGING
        public function contact_form($name, $email, $subject, $sent_message) {

            $query = $this->conn->prepare("INSERT INTO public_concerns (name, email, subject, message) VALUES (?, ?, ?, ?)") or die($this->conn->error);
            $query->bind_param("ssss", $name, $email, $subject, $sent_message);

            if($query->execute()) {

                // Construct Email Content (No need for verificationLink since it's not relevant here)
                $bodyContent = "
                    <p style='color: #666; margin-bottom: 15px;'>Good day,</p>
                    <p style='color: #666; margin-bottom: 15px;'>" . htmlspecialchars(ucwords($sent_message)) . "</p>
                    <p>
                        <strong>Name of Sender:</strong> " . htmlspecialchars(ucwords($name)) . "<br>
                        <strong>Email:</strong> " . htmlspecialchars($email) . "
                    </p>";

                // Send the email using the sendEmail method (You might want to send this to an admin)
                $this->sendEmail($subject, $bodyContent, "oneeliteautomotive@example.com");

                // Close the query and connection
                $query->close();
                $this->conn->close();

                return true;
            }

            return false;
        }
// END CONTACT EMAIL MESSAGING**********************************************************


// FUNCTION TO AUDIT ACTION LOG**********************************************************
        public function getAudit_logs() {
            $query = $this->conn->prepare("SELECT * FROM audit_trail au JOIN users u ON au.user_ID=u.user_ID") or die($this->conn->error);
            if ($query->execute()) {
                $result = $query->get_result();
                return $result;  
            } else {
                return null;
            }
        }

        public function recordAuditTrail($operator_ID, $loggedInUserType, $action, $description) {
            $insertQuery = $this->conn->prepare("INSERT INTO audit_trail (user_ID, action, description, operator_type) VALUES (?, ?, ?, ?)");
            $insertQuery->bind_param("issi", $operator_ID, $action, $description, $loggedInUserType);

            if ($insertQuery->execute()) {
                $insertQuery->close();
                return true;
            } else {
                $insertQuery->close();
                return false;
            }
        }
// END FUNCTION TO AUDIT ACTION LOG**********************************************************


// LOGIN HISTORY FUNCTION**********************************************************
        public function getLogHistory($logged_in_admin_coordinator_ID, $user_type) {
            if ($user_type === 0) {
                $query = $this->conn->prepare("SELECT * FROM log_history l JOIN users u ON l.user_ID=u.user_ID WHERE l.user_ID = ? AND u.user_type = ?") or die($this->conn->error);
                $query->bind_param("ii", $logged_in_admin_coordinator_ID, $user_type);
            } else {
                $query = $this->conn->prepare("SELECT * FROM log_history l JOIN users u ON l.user_ID=u.user_ID") or die($this->conn->error);
            }

            if ($query->execute()) {
                $result = $query->get_result();
                return $result;  
            } else {
                return null;
            }
        }

        public function getCustomerLogHistory($user_ID) {
            $query = $this->conn->prepare("SELECT * FROM log_history l JOIN customer c ON l.user_ID=c.customer_ID WHERE l.user_ID = ? AND l.usertype='Customer'") or die($this->conn->error);
            $query->bind_param("i", $user_ID);

            if ($query->execute()) {
                $result = $query->get_result();
                return $result;  
            } else {
                return null;
            }
        }
// END LOGIN HISTORY FUNCTION**********************************************************


// FUNCTION TO DELETE RECORDS**********************************************************
        public function DeleteRecords($table, $delete_column, $delete_IDs, $operator_ID, $loggedInUserType, $audit_ID="") {
            $placeholders = implode(',', array_fill(0, count($delete_IDs), '?'));
            $query = $this->conn->prepare("DELETE FROM $table WHERE $delete_column IN ($placeholders)");

            $types = str_repeat('i', count($delete_IDs));
            $query->bind_param($types, ...$delete_IDs);

            if ($query->execute()) {
                $query->close();
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Delete records", "Deleted records from table: " . $table. " with ".$delete_column.": ".implode(',', $delete_IDs));
                return true;
            } else {
                error_log("Error deleting records: " . $query->error);
                return false;
            }
        }

        public function DeleteRecordForm($table, $delete_column, $delete_IDs, $operator_ID, $loggedInUserType, $audit_ID="") {
            if (is_array($delete_IDs)) {
                $placeholders = implode(',', array_fill(0, count($delete_IDs), '?'));
                $query = $this->conn->prepare("DELETE FROM $table WHERE $delete_column IN ($placeholders)");

                $types = str_repeat('i', count($delete_IDs));

                $query->bind_param($types, ...$delete_IDs);

            } else {
                $query = $this->conn->prepare("DELETE FROM $table WHERE $delete_column = ?");
                $query->bind_param("i", $delete_IDs);
            }

            $this->conn->begin_transaction();

            try {
                if (!$query->execute()) {
                    throw new Exception("Error executing query: " . $query->error);
                }

                $this->conn->commit();

                $audit_message = is_array($delete_IDs) 
                    ? "Deleted records from table: " . $table . " with " . $delete_column . " IN (" . implode(',', $delete_IDs) . ")"
                    : "Deleted record from table: " . $table . " with " . $delete_column . ": " . $delete_IDs;
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Delete record", $audit_message);

                $query->close();
                return true;
            } catch (Exception $e) {
                $this->conn->rollback();
                error_log("Error deleting records: " . $e->getMessage());
                return false;
            }
        }

        public function ArchiveRecords($table, $delete_column, $delete_IDs, $operator_ID, $loggedInUserType, $audit_ID="") {
            $placeholders = implode(',', array_fill(0, count($delete_IDs), '?'));
            $query = $this->conn->prepare("UPDATE $table SET is_deleted = 1 WHERE $delete_column IN ($placeholders)");

            $types = str_repeat('i', count($delete_IDs));
            $query->bind_param($types, ...$delete_IDs);

            if ($query->execute()) {
                $query->close();
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update records", "Updated records in table: " . $table . " setting is_deleted to 1 for " . $delete_column . ": " . implode(',', $delete_IDs));
                return true;
            } else {
                error_log("Error updating records: " . $query->error);
                return false;
            }
        }

        public function ArchiveRecordForm($table, $delete_column, $delete_IDs, $operator_ID, $loggedInUserType, $audit_ID="") {
            if (is_array($delete_IDs)) {
                $placeholders = implode(',', array_fill(0, count($delete_IDs), '?'));
                $query = $this->conn->prepare("UPDATE $table SET is_deleted = 1 WHERE $delete_column IN ($placeholders)");

                $types = str_repeat('i', count($delete_IDs));
                $query->bind_param($types, ...$delete_IDs);
            } else {
                $query = $this->conn->prepare("UPDATE $table SET is_deleted = 1 WHERE $delete_column = ?");
                $query->bind_param("i", $delete_IDs);
            }

            $this->conn->begin_transaction();

            try {
                if (!$query->execute()) {
                    throw new Exception("Error executing query: " . $query->error);
                }

                $this->conn->commit();

                $audit_message = is_array($delete_IDs) 
                    ? "Updated records in table: " . $table . " setting is_deleted to 1 for " . $delete_column . " IN (" . implode(',', $delete_IDs) . ")"
                    : "Updated record in table: " . $table . " setting is_deleted to 1 for " . $delete_column . ": " . $delete_IDs;
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update record", $audit_message);

                $query->close();
                return true;
            } catch (Exception $e) {
                $this->conn->rollback();
                error_log("Error updating records: " . $e->getMessage());
                return false;
            }
        }

        public function RestoreRecords($table, $delete_column, $delete_IDs, $operator_ID, $loggedInUserType, $audit_ID="") {
            $placeholders = implode(',', array_fill(0, count($delete_IDs), '?'));
            $query = $this->conn->prepare("UPDATE $table SET is_deleted = 0 WHERE $delete_column IN ($placeholders)");

            $types = str_repeat('i', count($delete_IDs));
            $query->bind_param($types, ...$delete_IDs);

            if ($query->execute()) {
                $query->close();
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update records", "Updated records in table: " . $table . " setting is_deleted to 0 for " . $delete_column . ": " . implode(',', $delete_IDs));
                return true;
            } else {
                error_log("Error updating records: " . $query->error);
                return false;
            }
        }

        public function RestoreRecordForm($table, $delete_column, $delete_IDs, $operator_ID, $loggedInUserType, $audit_ID="") {
            if (is_array($delete_IDs)) {
                $placeholders = implode(',', array_fill(0, count($delete_IDs), '?'));
                $query = $this->conn->prepare("UPDATE $table SET is_deleted = 0 WHERE $delete_column IN ($placeholders)");

                $types = str_repeat('i', count($delete_IDs));
                $query->bind_param($types, ...$delete_IDs);
            } else {
                $query = $this->conn->prepare("UPDATE $table SET is_deleted = 0 WHERE $delete_column = ?");
                $query->bind_param("i", $delete_IDs);
            }

            $this->conn->begin_transaction();

            try {
                if (!$query->execute()) {
                    throw new Exception("Error executing query: " . $query->error);
                }

                $this->conn->commit();

                $audit_message = is_array($delete_IDs) 
                    ? "Updated records in table: " . $table . " setting is_deleted to 0 for " . $delete_column . " IN (" . implode(',', $delete_IDs) . ")"
                    : "Updated record in table: " . $table . " setting is_deleted to 0 for " . $delete_column . ": " . $delete_IDs;
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update record", $audit_message);

                $query->close();
                return true;
            } catch (Exception $e) {
                $this->conn->rollback();
                error_log("Error updating records: " . $e->getMessage());
                return false;
            }
        }
// END FUNCTION TO DELETE RECORDS**********************************************************
        

// FUNCTION SYSTEM SETTINGS**********************************************************
        public function getActiveSystemSettings() {
            $query=$this->conn->prepare("SELECT * FROM system_settings WHERE status=1 LIMIT 1") or die($this->conn->error);
            if($query->execute()){
                $result=$query->get_result();
                return $result;  
            }
        }

        public function getSystemSettings($Id = "") {
            if(!empty($Id)) {
                $query=$this->conn->prepare("SELECT * FROM system_settings WHERE Id = ?") or die($this->conn->error);
                $query->bind_param("i", $Id);
            } else {
                $query=$this->conn->prepare("SELECT * FROM system_settings") or die($this->conn->error);
            }
            if($query->execute()){
                $result=$query->get_result();
                return $result;  
            }
        }

        public function AddSystemSettings($system_name, $about_us, $address, $email, $contact, $logo, $gallery) {
            $sql = "INSERT INTO system_settings (system_name, about_us, address, email, contact, logo, gallery, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssssss", $system_name, $about_us, $address, $email, $contact, $logo, $gallery);
            if ($stmt->execute()) {
                return true;
            } else {
                return $stmt->error;
            }
        }

        public function UpdateSystemSettings($Id, $system_name, $about_us, $address, $email, $contact, $logo, $gallery, $operator_ID, $loggedInUserType) {
            $query = $this->conn->prepare("UPDATE system_settings SET system_name = ?, about_us = ?, address = ?, email = ?, contact = ?, logo = ?, gallery = ? WHERE Id = ?");
            $query->bind_param('sssssssi', $system_name, $about_us, $address, $email, $contact, $logo, $gallery, $Id);
            if ($query->execute()) {
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update system setting", "Updated system setting, ".$system_name." with ID: " . $Id);
                return true;
            } else {
                return $query->error;
            }
        }

        public function updateSystemStatus($systemId, $newStatus, $operator_ID, $loggedInUserType) {
            $queryCheckActive = $this->conn->prepare("SELECT Id FROM system_settings WHERE status = 1 AND Id != ?");
            $queryCheckActive->bind_param('i', $systemId);
            $queryCheckActive->execute();
            $resultCheckActive = $queryCheckActive->get_result();

            $statustext = "";
            if($newStatus === 0) {
                $statustext = "Inactive";
            } else {
                $statustext = "Active";
            }

            while ($row = $resultCheckActive->fetch_assoc()) {
                $inactiveId = $row['Id'];
                $queryUpdateInactive = $this->conn->prepare("UPDATE system_settings SET status = 0 WHERE Id = ?");
                // $this->recordAuditTrail($operator_ID, "Update system setting status", "Updated system setting status into ".$statustext." with ID: " . $systemId);
                $queryUpdateInactive->bind_param('i', $inactiveId);
                $queryUpdateInactive->execute();
            }

            $queryUpdateStatus = $this->conn->prepare("UPDATE system_settings SET status = ? WHERE Id = ?");
            $queryUpdateStatus->bind_param('ii', $newStatus, $systemId);

            if ($queryUpdateStatus->execute()) {
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update system setting status", "Updated system setting status into ".$statustext." with ID: " . $systemId);
                return true;
            } else {
                return $queryUpdateStatus->error;
            }
        }
// END FUNCTION SYSTEM SETTINGS**********************************************************


// SERVICES FUNCTION**********************************************************
        public function getServiceRecords($service_ID = "") {
            if (!empty($service_ID)) {
                $query = $this->conn->prepare("SELECT * FROM services WHERE service_ID = ?") or die($this->conn->error);
                $query->bind_param("i", $service_ID);
            } else {
                $query = $this->conn->prepare("SELECT * FROM services ORDER BY CASE WHEN service_status = 'Available' THEN 1 ELSE 2 END, service_name ASC") or die($this->conn->error);
            }

            if ($query->execute()) {
                $result = $query->get_result();
                return $result;  
            } else {
                return null;
            }
        }

        public function saveService($service_name, $service_desc, $services_duration, $operator_ID, $loggedInUserType) {
            // Check if the services already exists
            $query = $this->conn->prepare("SELECT * FROM services WHERE service_name = ?") or die($this->conn->error);
            $query->bind_param("s", $service_name);
            $query->execute();
            $result = $query->get_result();

            if ($result->num_rows > 0) {
                return 'Service name already exists.';
            } else {
                // Insert the new services record
                $insertQuery = $this->conn->prepare("INSERT INTO services (service_name, service_desc, services_duration) VALUES (?, ?, ?)") or die($this->conn->error);
                $insertQuery->bind_param("sss", $service_name, $service_desc, $services_duration);
                
                if ($insertQuery->execute()) {
                    // Record audit trail
                    $this->recordAuditTrail($operator_ID, $loggedInUserType, "Save Service", "Saved services: " . $service_name);

                    $insertQuery->close();
                    return true;
                } else {
                    $insertQuery->close();
                    return false;
                }
            }
        }

        public function updateService($service_ID, $service_name, $service_desc, $services_duration, $operator_ID, $loggedInUserType) {
            // Get the current services record
            $currentCourse = $this->getServiceRecords($service_ID);
            if ($currentCourse === null || $currentCourse->num_rows === 0) {
                return 'Service not found.';
            }

            // Check if the services already exists
            $query = $this->conn->prepare("SELECT * FROM services WHERE service_name = ? AND service_ID != ?") or die($this->conn->error);
            $query->bind_param("si", $service_name, $service_ID);
            $query->execute();
            $result = $query->get_result();

            if ($result->num_rows > 0) {
                return 'Service name already exists.';
            } else {
                // Update the services record
                $updateQuery = $this->conn->prepare("UPDATE services SET service_name = ?, service_desc = ?, services_duration = ? WHERE service_ID = ?") or die($this->conn->error);
                $updateQuery->bind_param("sssi", $service_name, $service_desc, $services_duration, $service_ID);

                if ($updateQuery->execute()) {
                    // Record audit trail
                    $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update Service", "Updated services ID: " . $service_ID);

                    $updateQuery->close();
                    return true;
                } else {
                    $updateQuery->close();
                    return false;
                }
            }
        }

        public function UpdateStatusService($service_ID, $service_status, $operator_ID, $loggedInUserType) {
            $updateQuery = $this->conn->prepare("UPDATE services SET service_status = ? WHERE service_ID = ?") or die($this->conn->error);
            $updateQuery->bind_param("si", $service_status, $service_ID);

            if ($updateQuery->execute()) {
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update Service", "Updated services ID: " . $service_ID);

                $updateQuery->close();
                return true;
            } else {
                $updateQuery->close();
                return false;
            }
        }
// END SERVICES FUNCTION**********************************************************


// VEHICLE SIZE FUNCTIONS *******************************************************
    public function getVehicleSizeRecords($size_ID = "") {
        if (!empty($size_ID)) {
            $query = $this->conn->prepare("SELECT * FROM vehiclesizes WHERE size_ID = ?") or die($this->conn->error);
            $query->bind_param("i", $size_ID);
        } else {
            $query = $this->conn->prepare("SELECT * FROM vehiclesizes") or die($this->conn->error);
        }

        if ($query->execute()) {
            $result = $query->get_result();
            return $result;
        } else {
            return null;
        }
    }

    public function saveVehicleSize($size_name, $operator_ID, $loggedInUserType) {
        $query = $this->conn->prepare("SELECT * FROM vehiclesizes WHERE size_name = ?") or die($this->conn->error);
        $query->bind_param("s", $size_name);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows > 0) {
            return 'Vehicle size name already exists.';
        } else {
            $insertQuery = $this->conn->prepare("INSERT INTO vehiclesizes (size_name) VALUES (?)") or die($this->conn->error);
            $insertQuery->bind_param("s", $size_name);

            if ($insertQuery->execute()) {
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Save Vehicle Size", "Saved vehicle size: " . $size_name);
                $insertQuery->close();
                return true;
            } else {
                $insertQuery->close();
                return false;
            }
        }
    }

    public function updateVehicleSize($size_ID, $size_name, $operator_ID, $loggedInUserType) {
        $currentSize = $this->getVehicleSizeRecords($size_ID);
        if ($currentSize === null || $currentSize->num_rows === 0) {
            return 'Vehicle size not found.';
        }

        $query = $this->conn->prepare("SELECT * FROM vehiclesizes WHERE size_name = ? AND size_ID != ?") or die($this->conn->error);
        $query->bind_param("si", $size_name, $size_ID);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows > 0) {
            return 'Vehicle size name already exists.';
        } else {
            $updateQuery = $this->conn->prepare("UPDATE vehiclesizes SET size_name = ? WHERE size_ID = ?") or die($this->conn->error);
            $updateQuery->bind_param("si", $size_name, $size_ID);

            if ($updateQuery->execute()) {
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update Vehicle Size", "Updated vehicle size ID: " . $size_ID);
                $updateQuery->close();
                return true;
            } else {
                $updateQuery->close();
                return false;
            }
        }
    }
// END VEHICLE SIZE FUNCTIONS ****************************************************


// PRICING FUNCTION **********************************************************
    public function getPricingRecords($price_ID = "") {
        if (!empty($price_ID)) {
            $query = $this->conn->prepare(
                "SELECT p.*, p.created_at AS p_created_at, s.service_name, v.size_name 
                 FROM pricing p 
                 INNER JOIN services s ON p.service_ID = s.service_ID 
                 INNER JOIN vehiclesizes v ON p.size_ID = v.size_ID 
                 WHERE p.price_ID = ?"
            ) or die($this->conn->error);
            $query->bind_param("i", $price_ID);
        } else {
            $query = $this->conn->prepare(
                "SELECT p.*, p.created_at AS p_created_at, s.service_name, v.size_name 
                 FROM pricing p 
                 INNER JOIN services s ON p.service_ID = s.service_ID 
                 INNER JOIN vehiclesizes v ON p.size_ID = v.size_ID"
            ) or die($this->conn->error);
        }

        if ($query->execute()) {
            $result = $query->get_result();
            return $result;
        } else {
            return null;
        }
    }


    public function getPricingByService($service_ID = "") {
        $query = $this->conn->prepare(
            "SELECT p.*, s.service_name, v.size_name 
             FROM pricing p 
             INNER JOIN services s ON p.service_ID = s.service_ID 
             INNER JOIN vehiclesizes v ON p.size_ID = v.size_ID 
             WHERE p.service_ID = ?"
        ) or die($this->conn->error);
        $query->bind_param("i", $service_ID);

        if ($query->execute()) {
            $result = $query->get_result();
            return $result;
        } else {
            return null;
        }
    }

    public function getPricingByPromo($promo_ID = "") {
        $query = $this->conn->prepare(
            "SELECT p.*, pr.promo_name, v.size_name 
             FROM promo_pricing p 
             INNER JOIN promo pr ON p.promo_ID = pr.promo_ID 
             INNER JOIN vehiclesizes v ON p.size_ID = v.size_ID 
             WHERE p.promo_ID = ?"
        ) or die($this->conn->error);
        $query->bind_param("i", $promo_ID);

        if ($query->execute()) {
            $result = $query->get_result();
            return $result;
        } else {
            return null;
        }
    }

    public function savePricing($service_ID, $size_ID, $price, $operator_ID, $loggedInUserType) {
        // Check if the pricing record already exists
        $query = $this->conn->prepare(
            "SELECT * FROM pricing WHERE service_ID = ? AND size_ID = ?"
        ) or die($this->conn->error);
        $query->bind_param("ii", $service_ID, $size_ID);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows > 0) {
            return 'Pricing for this service and vehicle size already exists.';
        } else {
            // Insert the new pricing record
            $insertQuery = $this->conn->prepare(
                "INSERT INTO pricing (service_ID, size_ID, price) VALUES (?, ?, ?)"
            ) or die($this->conn->error);
            $insertQuery->bind_param("iid", $service_ID, $size_ID, $price);

            if ($insertQuery->execute()) {
                // Record audit trail
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Save Pricing", "Saved pricing for service ID: $service_ID and size ID: $size_ID");

                $insertQuery->close();
                return true;
            } else {
                $insertQuery->close();
                return false;
            }
        }
    }

    public function updatePricing($price_ID, $service_ID, $size_ID, $price, $operator_ID, $loggedInUserType) {
        $currentPricing = $this->getPricingRecords($price_ID);
        if ($currentPricing === null || $currentPricing->num_rows === 0) {
            return 'Pricing record not found.';
        }

        $query = $this->conn->prepare(
            "SELECT * FROM pricing WHERE service_ID = ? AND size_ID = ? AND price_ID != ?"
        ) or die($this->conn->error);
        $query->bind_param("iii", $service_ID, $size_ID, $price_ID);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows > 0) {
            return 'Pricing for this service and vehicle size already exists.';
        } else {
            $updateQuery = $this->conn->prepare(
                "UPDATE pricing SET service_ID = ?, size_ID = ?, price = ? WHERE price_ID = ?"
            ) or die($this->conn->error);
            $updateQuery->bind_param("iidi", $service_ID, $size_ID, $price, $price_ID);

            if ($updateQuery->execute()) {
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update Pricing", "Updated pricing ID: $price_ID");

                $updateQuery->close();
                return true;
            } else {
                $updateQuery->close();
                return false;
            }
        }
    }
// END PRICING FUNCTION **********************************************************


// PROMO FUNCTIONS **********************************************************
    public function getPromoRecords($promo_ID = "") {
        if (!empty($promo_ID)) {
            $query = $this->conn->prepare(
                "SELECT * FROM promo WHERE promo_ID = ?"
            ) or die($this->conn->error);
            $query->bind_param("i", $promo_ID);
        } else {
            $query = $this->conn->prepare(
                "SELECT * FROM promo ORDER BY CASE WHEN promo_status = 'Available' THEN 1 ELSE 2 END, promo_name ASC"
            ) or die($this->conn->error);
        }

        if ($query->execute()) {
            $result = $query->get_result();
            return $result;
        } else {
            return null;
        }
    }

    public function savePromo($promo_name, $promo_desc, $promo_duration, $operator_ID, $loggedInUserType) {

        $query = $this->conn->prepare("SELECT * FROM promo WHERE promo_name = ?") or die($this->conn->error);
        $query->bind_param("s", $promo_name);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows > 0) {
            return 'Promo name already exists.';
        } else {
            $query = $this->conn->prepare("INSERT INTO promo (promo_name, promo_desc, promo_duration) VALUES (?, ?, ?) ") or die($this->conn->error);
            $query->bind_param("sss", $promo_name, $promo_desc, $promo_duration);

            if ($query->execute()) {
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Save Promo", "Saved new promo: $promo_name");
                return true;
            } else {
                return false;
            }
        }
    }

    public function updatePromo($promo_ID, $promo_name, $promo_desc, $promo_duration, $operator_ID, $loggedInUserType) {
        $query = $this->conn->prepare("SELECT * FROM promo WHERE promo_name = ? AND promo_ID != ?") or die($this->conn->error);
        $query->bind_param("si", $promo_name, $promo_ID);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows > 0) {
            return 'Promo name already exists.';
        } else {
            $query = $this->conn->prepare("UPDATE promo SET promo_name = ?, promo_desc = ?, promo_duration = ? WHERE promo_ID = ?") or die($this->conn->error);
            $query->bind_param("sssi", $promo_name, $promo_desc, $promo_duration, $promo_ID);

            if ($query->execute()) {
                $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update Promo", "Updated promo ID: $promo_ID");
                return true;
            } else {
                return false;
            }
        }
    }

    public function UpdateStatusPromo($promo_ID, $promo_status, $operator_ID, $loggedInUserType) {
        $updateQuery = $this->conn->prepare("UPDATE promo SET promo_status = ? WHERE promo_ID = ?") or die($this->conn->error);
        $updateQuery->bind_param("si", $promo_status, $promo_ID);

        if ($updateQuery->execute()) {
            $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update Service", "Updated promo ID: " . $promo_ID);

            $updateQuery->close();
            return true;
        } else {
            $updateQuery->close();
            return false;
        }
    }
// END PROMO FUNCTIONS **********************************************************


// PROMO PRICING FUNCTIONS **********************************************************
public function getPromoPricingRecords($promo_pricing_ID = "") {
    if (!empty($promo_pricing_ID)) {
        $query = $this->conn->prepare("SELECT *, promo_pricing.created_at AS pp_created_at FROM promo_pricing
                                      JOIN promo ON promo_pricing.promo_ID = promo.promo_ID
                                      JOIN vehiclesizes ON promo_pricing.size_ID = vehiclesizes.size_ID
                                      WHERE promo_pricing.promo_pricing_ID = ?") or die($this->conn->error);
        $query->bind_param("i", $promo_pricing_ID);
    } else {
        $query = $this->conn->prepare("SELECT *, promo_pricing.created_at AS pp_created_at FROM promo_pricing
                                      JOIN promo ON promo_pricing.promo_ID = promo.promo_ID
                                      JOIN vehiclesizes ON promo_pricing.size_ID = vehiclesizes.size_ID") or die($this->conn->error);
    }

    if ($query->execute()) {
        $result = $query->get_result();
        return $result;
    } else {
        return null;
    }
}

public function savePromoPricing($promo_id, $size_id, $price, $operator_ID, $loggedInUserType) {
    // Check if promo pricing already exists for the same promo and size
    $query = $this->conn->prepare("SELECT * FROM promo_pricing WHERE promo_ID = ? AND size_ID = ?") or die($this->conn->error);
    $query->bind_param("ii", $promo_id, $size_id);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        return 'Promo pricing already exists for this size and promo.';
    } else {
        // Insert the new promo pricing
        $insertQuery = $this->conn->prepare("INSERT INTO promo_pricing (promo_ID, size_ID, price) VALUES (?, ?, ?)") or die($this->conn->error);
        $insertQuery->bind_param("iid", $promo_id, $size_id, $price);

        if ($insertQuery->execute()) {
            // Record audit trail
            $this->recordAuditTrail($operator_ID, $loggedInUserType, "Save Promo Pricing", "Saved promo pricing for promo ID: " . $promo_id);

            $insertQuery->close();
            return true;
        } else {
            $insertQuery->close();
            return false;
        }
    }
}

public function updatePromoPricing($promo_pricing_ID, $promo_id, $size_id, $price, $operator_ID, $loggedInUserType) {
    // Get the current promo pricing record
    $currentPricing = $this->getPromoPricingRecords($promo_pricing_ID);
    if ($currentPricing === null || $currentPricing->num_rows === 0) {
        return 'Promo pricing not found.';
    }

    // Check if promo pricing already exists
    $query = $this->conn->prepare("SELECT * FROM promo_pricing WHERE promo_ID = ? AND size_ID = ? AND promo_pricing_ID != ?") or die($this->conn->error);
    $query->bind_param("iii", $promo_id, $size_id, $promo_pricing_ID);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        return 'Promo pricing already exists for this size and promo.';
    } else {
        // Update the promo pricing record
        $updateQuery = $this->conn->prepare("UPDATE promo_pricing SET promo_ID = ?, size_ID = ?, price = ? WHERE promo_pricing_ID = ?") or die($this->conn->error);
        $updateQuery->bind_param("iidi", $promo_id, $size_id, $price, $promo_pricing_ID);

        if ($updateQuery->execute()) {
            // Record audit trail
            $this->recordAuditTrail($operator_ID, $loggedInUserType, "Update Promo Pricing", "Updated promo pricing ID: " . $promo_pricing_ID);

            $updateQuery->close();
            return true;
        } else {
            $updateQuery->close();
            return false;
        }
    }
}

// END PROMO PRICING FUNCTIONS **********************************************************


// BOOKING FUNCTIONS **********************************************************
    // public function getBookingsWithDetailsByCustomer($customer_ID) {
    //     $query = $this->conn->prepare("
    //         SELECT b.*, b.created_at AS b_created_at, s.service_name, vs.size_name, b.total_price
    //         FROM bookings b
    //         LEFT JOIN services s ON b.reference_ID = s.service_ID
    //         LEFT JOIN vehiclesizes vs ON b.vehicle_size_ID = vs.size_ID
    //         WHERE b.customer_ID = ? ORDER BY b.created_at DESC
    //     ");
    //     $query->bind_param("i", $customer_ID);
    //     $query->execute();
    //     return $query->get_result();
    // }
    public function getBookingsWithDetailsByCustomer($customer_ID) {
        $query = $this->conn->prepare("
            SELECT 
                b.*, 
                b.created_at AS b_created_at, 
                COALESCE(s.service_name, p.promo_name) AS reference_name, 
                vs.size_name, 
                b.total_price
            FROM bookings b
            LEFT JOIN services s ON b.booking_type = 'service' AND b.reference_ID = s.service_ID
            LEFT JOIN promo p ON b.booking_type = 'promo' AND b.reference_ID = p.promo_ID
            LEFT JOIN vehiclesizes vs ON b.vehicle_size_ID = vs.size_ID
            WHERE b.customer_ID = ? 
            ORDER BY b.created_at DESC
        ");
        $query->bind_param("i", $customer_ID);
        $query->execute();
        return $query->get_result();
    }


    public function getBookings($booking_ID = "") {
        if(!empty($booking_ID)) {
            $query = $this->conn->prepare("
                SELECT b.*, s.service_name, vs.size_name, b.total_price, c.firstname, c.middlename, c.lastname, c.suffix, c.email
                FROM bookings b
                LEFT JOIN services s ON b.reference_ID = s.service_ID
                LEFT JOIN vehiclesizes vs ON b.vehicle_size_ID = vs.size_ID
                LEFT JOIN customer c ON b.customer_ID=c.customer_ID 
                WHERE b.booking_ID = ? ORDER BY b.created_at DESC
            ");
            $query->bind_param("i", $booking_ID);
            $query->execute();
            return $query->get_result();
        } else {
            $query = $this->conn->prepare("
                SELECT b.*, s.service_name, vs.size_name, b.total_price
                FROM bookings b
                LEFT JOIN services s ON b.reference_ID = s.service_ID
                LEFT JOIN vehiclesizes vs ON b.vehicle_size_ID = vs.size_ID
                LEFT JOIN customer c ON b.customer_ID=c.customer_ID ORDER BY b.created_at DESC
            ");
            $query->execute();
            return $query->get_result();
        }
    }

    // public function getBookingsWithDetails($status) {
    //     $query = $this->conn->prepare("
    //         SELECT b.*, b.created_at AS b_created_at, s.service_name, vs.size_name, b.total_price, c.firstname, c.middlename, c.lastname, c.suffix
    //         FROM bookings b
    //         LEFT JOIN services s ON b.reference_ID = s.service_ID
    //         LEFT JOIN vehiclesizes vs ON b.vehicle_size_ID = vs.size_ID
    //         LEFT JOIN customer c ON b.customer_ID=c.customer_ID 
    //         WHERE b.status = ? ORDER BY b.created_at DESC
    //     ");
    //     $query->bind_param("s", $status);
    //     $query->execute();
    //     return $query->get_result();
    // }
    public function getBookingsWithDetails($status) {
        $query = $this->conn->prepare("
            SELECT 
                b.*, 
                b.created_at AS b_created_at, 
                COALESCE(s.service_name, p.promo_name) AS reference_name, 
                vs.size_name, 
                b.total_price, 
                c.firstname, 
                c.middlename, 
                c.lastname, 
                c.suffix
            FROM bookings b
            LEFT JOIN services s ON b.booking_type = 'service' AND b.reference_ID = s.service_ID
            LEFT JOIN promo p ON b.booking_type = 'promo' AND b.reference_ID = p.promo_ID
            LEFT JOIN vehiclesizes vs ON b.vehicle_size_ID = vs.size_ID
            LEFT JOIN customer c ON b.customer_ID = c.customer_ID
            WHERE b.status = ? 
            ORDER BY b.created_at DESC
        ");
        $query->bind_param("s", $status);
        $query->execute();
        return $query->get_result();
    }


    public function CancelBooking($booking_ID) {
        $updateQuery = $this->conn->prepare("UPDATE bookings SET status='Cancelled' WHERE booking_ID = ?") or die($this->conn->error);
        $updateQuery->bind_param("i", $booking_ID);

        if ($updateQuery->execute()) {
            $updateQuery->close();
            return true;
        } else {
            $updateQuery->close();
            return false;
        }
    }

    public function ConfirmBooking($booking_ID, $status) {
        $dateColumn = $status === 'Confirmed' ? 'date_confirmed' : 'date_rejected';

        $updateQuery = $this->conn->prepare(
            "UPDATE bookings SET status = ?, $dateColumn = NOW() WHERE booking_ID = ?"
        ) or die($this->conn->error);

        $updateQuery->bind_param("si", $status, $booking_ID);

        if ($updateQuery->execute()) {
            $updateQuery->close();

            $bookingDetails = $this->getBookings($booking_ID)->fetch_assoc();
            if ($bookingDetails) {
                $this->sendConfirmationEmail($bookingDetails);
            }

            return true;
        } else {
            $updateQuery->close();
            return false;
        }
    }



    private function sendConfirmationEmail($bookingDetails) {
        $customerName = ucwords($bookingDetails['firstname'] . ' ' . $bookingDetails['lastname']);
        $customerEmail = $bookingDetails['email'];
        $serviceName = $bookingDetails['service_name'];
        $vehicleSize = $bookingDetails['size_name'];
        $model = $bookingDetails['model'];
        $brand = $bookingDetails['brand'];
        $plateNumber = $bookingDetails['plate_number'];
        $totalPrice = number_format($bookingDetails['total_price'], 2);
        $bookingDate = date('F j, Y, g:i A', strtotime($bookingDetails['created_at']));
        $status = $bookingDetails['status'];

        // Common email subject
        $subject = $status === 'Confirmed' 
            ? "Booking Confirmation - Your Reservation Details" 
            : "Booking Update - Your Reservation Status";

        // Email content based on status
        if ($status === 'Confirmed') {
            $bodyContent = "
                <p>Dear " . htmlspecialchars($customerName) . ",</p>
                <p>We are pleased to confirm your booking with us. Here are the details:</p>
                <p><strong>Service Name:</strong> " . htmlspecialchars($serviceName) . "</p>
                <p><strong>Vehicle Size:</strong> " . htmlspecialchars($vehicleSize) . "</p>
                <p><strong>Vehicle Brand:</strong> " . htmlspecialchars($brand) . "</p>
                <p><strong>Vehicle Model:</strong> " . htmlspecialchars($model) . "</p>
                <p><strong>Plate Number:</strong> " . htmlspecialchars($plateNumber) . "</p>
                <p><strong>Total Price:</strong> PHP " . htmlspecialchars($totalPrice) . "</p>
                <p><strong>Booking Schedule:</strong> " . date('F j, Y', strtotime($bookingDetails['booking_date'])) . " at " . date('g:i A', strtotime($bookingDetails['booking_time'])) . "</p>
                <p>If you have any questions, feel free to contact us.</p>
                <p>Thank you for choosing our service!</p>";
        } elseif ($status === 'Completed') {
            $bodyContent = "
                <p>Dear " . htmlspecialchars($customerName) . ",</p>
                <p>Thank you for choosing 1 Elite Automotive! We hope you're satisfied with our service.</p>
                <p>We look forward to serving you again in the future!</p>
                <p>Here are the details of your completed service:</p>
                <p><strong>Service Name:</strong> " . htmlspecialchars($serviceName) . "</p>
                <p><strong>Vehicle Size:</strong> " . htmlspecialchars($vehicleSize) . "</p>
                <p><strong>Vehicle Brand:</strong> " . htmlspecialchars($brand) . "</p>
                <p><strong>Vehicle Model:</strong> " . htmlspecialchars($model) . "</p>
                <p><strong>Plate Number:</strong> " . htmlspecialchars($plateNumber) . "</p>
                <p><strong>Total Price:</strong> PHP " . htmlspecialchars($totalPrice) . "</p>
                <p><strong>Booking Schedule:</strong> " . date('F j, Y', strtotime($bookingDetails['booking_date'])) . " at " . date('g:i A', strtotime($bookingDetails['booking_time'])) . "</p>
                <p>If you have any feedback or concerns, please don't hesitate to contact us.</p>";
        } else { // Rejected status
            $bodyContent = "
                <p>Dear " . htmlspecialchars($customerName) . ",</p>
                <p>We regret to inform you that your booking has been <strong>Rejected</strong>.</p>
                <p>Here are the details of your booking for your reference:</p>
                <p><strong>Service Name:</strong> " . htmlspecialchars($serviceName) . "</p>
                <p><strong>Vehicle Size:</strong> " . htmlspecialchars($vehicleSize) . "</p>
                <p><strong>Vehicle Brand:</strong> " . htmlspecialchars($brand) . "</p>
                <p><strong>Vehicle Model:</strong> " . htmlspecialchars($model) . "</p>
                <p><strong>Plate Number:</strong> " . htmlspecialchars($plateNumber) . "</p>
                <p><strong>Total Price:</strong> PHP " . htmlspecialchars($totalPrice) . "</p>
                <p><strong>Booking Schedule:</strong> " . date('F j, Y', strtotime($bookingDetails['booking_date'])) . " at " . date('g:i A', strtotime($bookingDetails['booking_time'])) . "</p>
                <p>If you have any questions or need further assistance, please feel free to contact us.</p>
                <p>We apologize for any inconvenience caused and thank you for your understanding.</p>";
        }

        // Send the email
        $this->sendEmail($subject, $bodyContent, $customerEmail);
    }




    public function createBooking($customer_ID, $model, $brand, $plate_number, $vehicle_images, $booking_type, $reference_ID, $vehicle_size_ID, $booking_date, $booking_time, $proof_of_payment, $total_price) {

        // $check_query = $this->conn->prepare("SELECT COUNT(*) FROM bookings 
        //                                       WHERE customer_ID = ? AND booking_date = ? AND booking_time = ? AND status = 'confirmed'");
        // $check_query->bind_param("iss", $customer_ID, $booking_date, $booking_time);
        // $check_query->execute();
        // $check_query->bind_result($booking_count);
        // $check_query->fetch();
        // $check_query->close();

        // if ($booking_count > 0) {
        //     return array('success' => false, 'message' => 'You already have a confirmed booking at this date and time.');
        // }

        $check_query = $this->conn->prepare("
            SELECT COUNT(*) AS booking_count 
            FROM bookings 
            WHERE booking_type = ? 
              AND booking_date = ? 
              AND booking_time = ? 
              AND status IN ('Pending', 'Confirmed')
        ");
        $check_query->bind_param("sss", $booking_type, $booking_date, $booking_time);
        $check_query->execute();
        $check_query->bind_result($booking_count);
        $check_query->fetch();
        $check_query->close();

        if ($booking_count >= 3) {
            return array('success' => false, 'message' => 'This time slot is fully booked for the selected service.');
        }

        $query = $this->conn->prepare("INSERT INTO bookings 
            (customer_ID, model, brand, plate_number, vehicle_images, booking_type, reference_ID, vehicle_size_ID, booking_date, booking_time, proof_of_payment, total_price, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())");

        $query->bind_param("isssssssssss", $customer_ID, $model, $brand, $plate_number, $vehicle_images, $booking_type, $reference_ID, $vehicle_size_ID, $booking_date, $booking_time, $proof_of_payment, $total_price);
        
        $success = $query->execute();
        $query->close();

        if ($success) {
            return true;
        } else {
            return false;
        }
    }
// END BOOKING FUNCTIONS **********************************************************


    }
?>