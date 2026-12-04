
<?php

function validateName($Name)
{
    if($Name == "")
        {
            return "Name Is Required";
        }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
        {
            return "E-mail Is Required";
        }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a Valid E-mail Address";
        }
    return "";
}

function validateWebsite($Website)
{
    if($Website == "")
        {
            return "Website Is Required";
        }
    if(!filter_var($Website, FILTER_VALIDATE_URL))
        {
            return "Enter a Valid Website URL";
        }
    return "";
}

function validateComment($Comment)
{
    if($Comment == "")
        {
            return "Comment Is Required";
        }
    return "";
}

function validateGender($Gender)
{
    if($Gender == "")
        {
            return "Gender Is Required";
        }
    return "";
}


$Name = $Email = $Website = $Comment = $Gender = "";

$NameError = $EmailError = $WebsiteError = $CommentError = $GenderError = "";

$SuccessMessage = "";


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Name = trim($_POST["Name"] ?? "");
        $Email = trim($_POST["Email"] ?? "");
        $Website = trim($_POST["Website"] ?? "");
        $Comment = trim($_POST["Comment"] ?? "");
        $Gender = trim($_POST["Gender"] ?? "");

        $NameError = validateName($Name);
        $EmailError = validateEmail($Email);
        $WebsiteError = validateWebsite($Website);
        $CommentError = validateComment($Comment);
        $GenderError = validateGender($Gender);

        if($NameError == "" && $EmailError == "" && $WebsiteError == "" && $CommentError == "" && $GenderError == "")
            {
                $SuccessMessage = "Form submitted successfully!";
            }
    }

?>
