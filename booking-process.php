<?php
session_start();
// Enable full error reporting to see the issue
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/config.php');
// ... rest of your code

// Check if the user is not logged in.
if (strlen($_SESSION['login']) == 0) {
    echo "<script>alert('Please sign in to book a hotel.');</script>";
    echo "<script>window.location.href='index.php';</script>";
    exit(); // Always exit after a redirect
}

// Check if the form was submitted using the POST method.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_booking'])) {
    $hotelid = intval($_POST['hotelid']);
    $useremail = $_SESSION['login'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $guests = intval($_POST['guests']);
    $status = 0; // 0 for pending, 1 for confirmed, 2 for cancelled

    // Sanity check to ensure required data is present
    if (empty($hotelid) || empty($useremail) || empty($checkin) || empty($checkout) || empty($guests)) {
        echo "<script>alert('Missing required booking information. Please try again.');</script>";
        echo "<script>window.location.href='hotel-details.php?hotelid=" . $hotelid . "';</script>";
        exit();
    }

    // Get the hotel price per night to calculate total cost
    $sql_price = "SELECT HotelPricePerNight FROM tblhotels WHERE id = :hotelid";
    $query_price = $dbh->prepare($sql_price);
    $query_price->bindParam(':hotelid', $hotelid, PDO::PARAM_INT);
    $query_price->execute();
    $price_result = $query_price->fetch(PDO::FETCH_OBJ);

    if (!$price_result) {
        echo "<script>alert('Hotel not found or price information is missing. Please try again.');</script>";
        echo "<script>window.location.href='hotel-details.php?hotelid=" . $hotelid . "';</script>";
        exit();
    }
    
    $price_per_night = $price_result->HotelPricePerNight;

    // Calculate total days and cost
    $start_date = new DateTime($checkin);
    $end_date = new DateTime($checkout);
    $interval = $start_date->diff($end_date);
    $days = $interval->days;

    // Check for valid dates (check-out must be after check-in)
    if ($days <= 0) {
        echo "<script>alert('Check-out date must be after check-in date.');</script>";
        echo "<script>window.location.href='hotel-details.php?hotelid=" . $hotelid . "';</script>";
        exit();
    }

    $total_cost = $price_per_night * $days;

    // Insert the booking into the database
    $sql_insert = "INSERT INTO tblbookings (HotelId, UserEmail, CheckInDate, CheckOutDate, Guests, Status, TotalCost) VALUES (:hotelid, :useremail, :checkin, :checkout, :guests, :status, :totalcost)";
    $query_insert = $dbh->prepare($sql_insert);
    $query_insert->bindParam(':hotelid', $hotelid, PDO::PARAM_INT);
    $query_insert->bindParam(':useremail', $useremail, PDO::PARAM_STR);
    $query_insert->bindParam(':checkin', $checkin, PDO::PARAM_STR);
    $query_insert->bindParam(':checkout', $checkout, PDO::PARAM_STR);
    $query_insert->bindParam(':guests', $guests, PDO::PARAM_INT);
    $query_insert->bindParam(':status', $status, PDO::PARAM_INT);
    $query_insert->bindParam(':totalcost', $total_cost, PDO::PARAM_INT);

    if ($query_insert->execute()) {
        echo "<script>alert('Hotel booking successful! Awaiting confirmation.');</script>";
        echo "<script>window.location.href='tour-history.php';</script>";
        exit();
    } else {
        echo "<script>alert('Something went wrong with the database. Please try again.');</script>";
        echo "<script>window.location.href='hotel-details.php?hotelid=" . $hotelid . "';</script>";
        exit();
    }
} else {
    // If accessed directly without a POST request, redirect to the hotel list.
    header('location:hotel-list.php');
    exit();
}