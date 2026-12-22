<?php

require_once __DIR__ . "/../Model/TourManagerDB.php";

session_start();

if(!isset($_SESSION["wandervista_tour_manager"]["id"]) ||
   ($_SESSION["wandervista_tour_manager"]["role"] ?? "") != "tour_manager")
{
    header("Location: TourManagerLogin.php");
    exit();
}

function validateTourName($TourName)
{
    if($TourName == "")
    {
        return "Tour name is required";
    }
    if(strlen($TourName) < 3 || strlen($TourName) > 100)
    {
        return "Tour name must contain 3 to 100 characters";
    }
    return "";
}

function validateDestination($Destination)
{
    if($Destination == "")
    {
        return "Destination is required";
    }
    if(strlen($Destination) < 3 || strlen($Destination) > 100)
    {
        return "Destination must contain 3 to 100 characters";
    }
    return "";
}

function validateTourDate($TourDate)
{
    if($TourDate == "")
    {
        return "Tour date is required";
    }

    $DateObject = DateTime::createFromFormat("!Y-m-d", $TourDate);

    if($DateObject === false || $DateObject->format("Y-m-d") != $TourDate)
    {
        return "Enter a valid tour date";
    }

    if($TourDate < date("Y-m-d"))
    {
        return "Select today or a future date";
    }

    return "";
}

function validateTourists($Tourists)
{
    if($Tourists == "")
    {
        return "Number of tourists is required";
    }
    if(!ctype_digit($Tourists) || (float)$Tourists < 1 || (float)$Tourists > 2147483647)
    {
        return "Enter a positive whole number of tourists";
    }
    return "";
}

function validateBudget($Budget)
{
    if($Budget == "")
    {
        return "Budget is required";
    }
    if(!preg_match("/^\d{1,10}(\.\d{1,2})?$/", $Budget) || (float)$Budget <= 0)
    {
        return "Enter a positive budget with up to 2 decimal places";
    }
    return "";
}

$TourName = $Destination = $TourDate = $Tourists = $Budget = "";
$TourNameError = $DestinationError = $TourDateError = "";
$TouristsError = $BudgetError = "";
$TourMessage = "";
$TourSuccess = false;

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $TourName = is_string($_POST["TourName"] ?? null) ? trim($_POST["TourName"]) : "";
    $Destination = is_string($_POST["Destination"] ?? null) ? trim($_POST["Destination"]) : "";
    $TourDate = is_string($_POST["TourDate"] ?? null) ? trim($_POST["TourDate"]) : "";
    $Tourists = is_string($_POST["Tourists"] ?? null) ? trim($_POST["Tourists"]) : "";
    $Budget = is_string($_POST["Budget"] ?? null) ? trim($_POST["Budget"]) : "";

    $TourNameError = validateTourName($TourName);
    $DestinationError = validateDestination($Destination);
    $TourDateError = validateTourDate($TourDate);
    $TouristsError = validateTourists($Tourists);
    $BudgetError = validateBudget($Budget);

    if($TourNameError == "" &&
       $DestinationError == "" &&
       $TourDateError == "" &&
       $TouristsError == "" &&
       $BudgetError == "")
    {
        try
        {
            $db = new TourManagerDatabase();
            $ManagerId = (int)$_SESSION["wandervista_tour_manager"]["id"];
            if($db->createTour($ManagerId, $TourName, $Destination, $TourDate, (int)$Tourists, (float)$Budget))
            {
                $TourMessage = "Tour Planning Successful!";
                $TourSuccess = true;
            }
            else
            {
                $TourMessage = "Tour Planning failed. Try again.";
            }
        }
        catch(Throwable $e)
        {
            $TourMessage = "Tour Planning is unavailable. Check the database table.";
        }
    }
}

