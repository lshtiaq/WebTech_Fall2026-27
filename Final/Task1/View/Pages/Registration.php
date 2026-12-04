
<?php
include "../../Controller/RegistrationController.php";
?>

<!DOCTYPE html>
<html lang="en-US">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>PHP Form Validation Example</title>

        <link rel="stylesheet" href="../Design/Design.css">
    </head>

    <body>

        <h1>PHP Form Validation Example</h1>

        <form method="post" action="">

            <div class="form-row">

                <label for="Name">Name:</label>

                <input type="text" id="Name" name="Name"
                value="<?php echo htmlspecialchars($Name); ?>">

                <span class="required">*</span>

                <span class="error">
                    <?php echo $NameError; ?>
                </span>

            </div>


            <div class="form-row">

                <label for="Email">E-mail:</label>

                <input type="text" id="Email" name="Email"
                value="<?php echo htmlspecialchars($Email); ?>">

                <span class="required">*</span>

                <span class="error">
                    <?php echo $EmailError; ?>
                </span>

            </div>


            <div class="form-row">

                <label for="Website">Website:</label>

                <input type="text" id="Website" name="Website"
                value="<?php echo htmlspecialchars($Website); ?>">

                <span class="required">*</span>

                <span class="error">
                    <?php echo $WebsiteError; ?>
                </span>

            </div>


            <div class="form-row">

                <label for="Comment">Comment:</label>

                <textarea id="Comment" name="Comment"><?php echo htmlspecialchars($Comment); ?></textarea>

                <span class="required">*</span>

                <span class="error">
                    <?php echo $CommentError; ?>
                </span>

            </div>


            <div class="form-row">

                <label>Gender:</label>

                <div class="gender-options">

                    <label>
                        <input type="radio" name="Gender" value="Female"
                        <?php if($Gender == "Female") echo "checked"; ?>>
                        Female
                    </label>

                    <label>
                        <input type="radio" name="Gender" value="Male"
                        <?php if($Gender == "Male") echo "checked"; ?>>
                        Male
                    </label>

                    <label>
                        <input type="radio" name="Gender" value="Other"
                        <?php if($Gender == "Other") echo "checked"; ?>>
                        Other
                    </label>

                </div>

                <span class="required">*</span>

                <span class="error">
                    <?php echo $GenderError; ?>
                </span>

            </div>


            <input type="submit" id="submit" value="Submit">

        </form>


        <?php
        if($SuccessMessage != "")
            {
                echo "<p class='success'>" . $SuccessMessage . "</p>";
            }
        ?>

    </body>

</html>
