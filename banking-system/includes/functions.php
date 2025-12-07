<?php
// Start session safely
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

/**
 * Redirects the user if they are not logged in
 * @param string $redirectTo - URL to redirect
 */
function redirectIfNotLoggedIn($redirectTo){
    if(!isset($_SESSION['user_id'])){
        header("Location: $redirectTo");
        exit;
    }
}

/**
 * Redirects if the user is not a client
 * @param string $redirectTo - URL to redirect
 */
function redirectIfNotClient($redirectTo){
    if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'client'){
        header("Location: $redirectTo");
        exit;
    }
}

/**
 * Redirects if the user is not an admin
 * @param string $redirectTo - URL to redirect
 */
function redirectIfNotAdmin($redirectTo){
    if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
        header("Location: $redirectTo");
        exit;
    }
}

/**
 * Formats a number as currency with 2 decimals
 * @param float $amount
 * @return string
 */
function formatCurrency($amount){
    return number_format($amount, 2);
}
?>
