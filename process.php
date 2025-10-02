<?php
include('header.php');

require "config.php";

session_start();

$fname = $email = $phone = $subject = $message = '';
$errors = array('fname' => '', 'email' => '', 'phone' => '', 'subject' => '',  'message' => '');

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



    // check subject
    if (empty($_POST['subject'])) {
        $errors['subject'] = 'Subject is Required';
    } else {
        $subject = ($_POST['subject']);
        if (!preg_match('/^[a-zA-Z\s]+$/', $subject)) {
            $errors['subject'] = 'Subject must be letters and spaces only <br>';
        } else {
            $sql = "SELECT id FROM contact_here WHERE subject = ?";

            if ($stmt = mysqli_prepare($connect, $sql)) {

                mysqli_stmt_bind_param($stmt, "s", $param_subject);

                $param_subject = $subject;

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
    if (empty($errors['fname']) && empty($errors['email']) && empty($errors['phone']) && empty($errors['subject']) && empty($errors['message'])) {
        $sql = "INSERT INTO contact_here(fname, email, phone, subject, message, date) VALUES (?, ?, ?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($connect, $sql)) {

            mysqli_stmt_bind_param($stmt, "ssssss", $param_fname, $param_email, $param_phone, $param_subject, $param_message, $param_date);

            # Set parameters
            $param_fname = $fname;
            $param_email = $email;
            $param_phone = $phone;
            $param_subject = $subject;
            $param_message = $message;


            # Execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                echo "<script>" . "alert('Message Sent Successfully. Login to continue.');" . "</script>";
                echo "<script>" . "window.location.href='./process.php';" . "</script>";
                exit;
            }
            # Close statement
            mysqli_stmt_close($stmt);
        }
    }
}
?>




<div class="contact-form">
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <h3 class="title">MR GERALD IS AVALIABLE</h3>

        <div class="input-container">
            <input type="text" name="fname" class="input" placeholder="Full Name" value="<?php echo htmlspecialchars($fname) ?>" />
        </div>
        <div style="color: red; font-size: 1rem;"><?php echo $errors['fname']; ?></div>


        <div class="input-container">
            <input type="email" name="email" class="input" placeholder="Email" value="<?php echo htmlspecialchars($email) ?>" />
        </div>
        <div style="color: red; font-size: 1rem;"><?php echo $errors['email']; ?></div>


        <div class="input-container">
            <input type="number" name="phone" class="input" placeholder="Phone Number" value="<?php echo htmlspecialchars($phone) ?>" />
        </div>
        <div style="color: red; font-size: 1rem;"><?php echo $errors['phone']; ?></div>


        <div class="input-container">
            <input type="text" name="subject" class="input" placeholder="Subject" value="<?php echo htmlspecialchars($subject) ?>" />
        </div>
        <div style="color: red; font-size: 1rem;"><?php echo $errors['subject']; ?></div>


        <div class="input-container textarea">
            <textarea name="message" class="input" placeholder="Message..." value="<?php echo htmlspecialchars($message) ?>"></textarea>
        </div>
        <div style="color: red; font-size: 1rem;"><?php echo $errors['message']; ?></div>


        <input type="submit" name="send" value="Send" class="btn" />
    </form>
</div>


</body>

</html