<?php


require "config.php";


$fname = $email = $phone = $rfrom = $rto = $message = '';
$errors = array('fname' => '', 'email' => '', 'phone' => '', 'rfrom' => '', 'rto'=> '',  'message' => '');


if (isset($_POST['send'])) {
    // check firstname
    if (empty($_POST['fname'])) {
        $errors['fname'] = 'Full Name is Required';
    } else {
        $fname = ($_POST['fname']);
        if (!preg_match('/^[a-zA-Z\s]+$/', $fname)) {
            $errors['fname'] = 'Fullname must be letters and spaces only <br>';
        } else {
            $sql = "SELECT id FROM contact_here WHERE fname = ?";

            if ($stmt = mysqli_prepare($connect, $sql)) {

                mysqli_stmt_bind_param($stmt, "s", $param_fname);

                $param_fname = $fname;

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);
                }
                mysqli_stmt_close($stmt);
            }
        }
    }



    // check email
    if (empty($_POST['email'])) {
        $errors['email'] = "Email is Required";
    } else {
        $email = $_POST['email'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Please enter a valid email address.";
        } else {
            $sql = "SELECT id FROM contact_here WHERE email = ?";

            if ($stmt = mysqli_prepare($connect, $sql)) {
                mysqli_stmt_bind_param($stmt, "s", $param_email);

                $param_email = $email;

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);
                }

                mysqli_stmt_close($stmt);
            }
        }
    }




    // check ephone
    if (empty($_POST['phone'])) {
        $errors['phone'] = "Phone is Required";
    } else {
        $phone = $_POST['phone'];
        if (!filter_var($phone, FILTER_VALIDATE_INT)) {
            $errors['phone'] = "Please enter a valid Phone Number.";
        } else {
            $sql = "SELECT id FROM contact_here WHERE phone = ?";

            if ($stmt = mysqli_prepare($connect, $sql)) {
                mysqli_stmt_bind_param($stmt, "s", $param_phone);

                $param_phone = $phone;

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);
                }

                mysqli_stmt_close($stmt);
            }
        }
    }



    // check rout from
    if (empty($_POST['rfrom'])) {
        $errors['rfrom'] = 'Route is Required';
    } else {
        $rfrom = ($_POST['rfrom']);
        if (!preg_match('/^[a-zA-Z\s]+$/', $rfrom)) {
            $errors['rfrom'] = 'Route must be letters and spaces only <br>';
        } else {
            $sql = "SELECT id FROM contact_here WHERE rfrom = ?";

            if ($stmt = mysqli_prepare($connect, $sql)) {

                mysqli_stmt_bind_param($stmt, "s", $param_rfrom);

                $param_rfrom = $rfrom;

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);
                }
                mysqli_stmt_close($stmt);
            }
        }
    }

    // check route to
    if (empty($_POST['rto'])) {
        $errors['rto'] = 'Route is Required';
    } else {
        $rto = ($_POST['rto']);
        if (!preg_match('/^[a-zA-Z\s]+$/', $rto)) {
            $errors['rto'] = 'Route must be letters and spaces only <br>';
        } else {
            $sql = "SELECT id FROM contact_here WHERE rto = ?";

            if ($stmt = mysqli_prepare($connect, $sql)) {

                mysqli_stmt_bind_param($stmt, "s", $param_rto);

                $param_rto = $rto;

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);
                }
                mysqli_stmt_close($stmt);
            }
        }
    }






    // check subject
    if (empty($_POST['message'])) {
        $errors['message'] = 'Message is Required';
    } else {
        $message = ($_POST['message']);
        if (!preg_match('/^[a-zA-Z\s]+$/', $message)) {
            $errors['message'] = 'Message must be letters and spaces only <br>';
        } else {
            $sql = "SELECT id FROM contact_here WHERE message = ?";

            if ($stmt = mysqli_prepare($connect, $sql)) {

                mysqli_stmt_bind_param($stmt, "s", $param_message);

                $param_message = $message;

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);
                }
                mysqli_stmt_close($stmt);
            }
        }
    }







    # Check input errors before inserting data into database
    if (empty($errors['fname']) && empty($errors['email']) && empty($errors['phone']) && empty($errors['rfrom']) && empty($errors['rto']) && empty($errors['message'])) {
        $sql = "INSERT INTO contact_here(fname, email, phone, rfrom, rto, message, date) VALUES (?, ?, ?, ?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($connect, $sql)) {

            mysqli_stmt_bind_param($stmt, "sssssss", $param_fname, $param_email, $param_phone, $param_rfrom, $param_rto, $param_message, $param_date);

            # Set parameters
            $param_fname = $fname;
            $param_email = $email;
            $param_phone = $phone;
            $param_rfrom = $rfrom;
            $param_rto = $rto;
            $param_message = $message;


            # Execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                
                 ?>
                <script>
                    swal({
                  title: "Congratulation!",
                  text: "message as been sent successful!",
                  icon: "success",
                  button: "ok!",
                });
                
                </script>

                 <?php
                // echo "<script>" . "alert('Message Sent Successfully. Login to continue.');" . "</script>";
                // echo "<script>" . "window.location.href='./index.php';" . "</script>";
                // exit;
            }
            # Close statement
            mysqli_stmt_close($stmt);
        }
    }
}
?>
