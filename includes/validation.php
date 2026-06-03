<?php
/**
 * LAB AUTOMATION SYSTEM - Validation Functions
 * Server-side validation with friendly error messages.
 */

/**
 * Validate Product ID - must be exactly 10 digits
 */
function validateProductId($productId) {
    $productId = trim($productId);
    if (empty($productId)) {
        return 'Product ID is required.';
    }
    if (!preg_match('/^\d{10}$/', $productId)) {
        return 'Product ID must be exactly 10 digits.';
    }
    return null; // Valid
}

/**
 * Validate required field
 */
function validateRequired($value, $fieldName) {
    if (trim((string)$value) === '') {
        return "$fieldName is required.";
    }
    return null;
}

/**
 * Validate date is not in the future (for manufacturing/testing dates)
 */
function validateDateNotFuture($date, $fieldName) {
    if (empty($date)) {
        return "$fieldName is required.";
    }
    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return "$fieldName is invalid.";
    }
    if ($timestamp > strtotime('today')) {
        return "$fieldName cannot be in the future.";
    }
    return null;
}

/**
 * Validate email format
 */
function validateEmail($email) {
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Invalid email address.';
    }
    return null;
}

/**
 * Collect validation errors into array
 */
function collectErrors($checks) {
    $errors = [];
    foreach ($checks as $error) {
        if ($error !== null) {
            $errors[] = $error;
        }
    }
    return $errors;
}
