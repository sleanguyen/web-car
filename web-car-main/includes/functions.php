<?php
/**
 * Utility functions for the HireMyCar Project
 */

/**
 * Returns a styled HTML badge based on the booking status
 */
function getStatusBadge($status) {
    $status = ucfirst(strtolower($status)); // Normalize text
    
    switch ($status) {
        case 'Pending':
            return '<span style="background: #fff3cd; color: #856404; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 700; border: 1px solid #ffeeba;">Pending</span>';
        case 'Confirmed':
            return '<span style="background: #d1ecf1; color: #0c5460; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 700; border: 1px solid #bee5eb;">Confirmed</span>';
        case 'Completed':
            return '<span style="background: #d4edda; color: #155724; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 700; border: 1px solid #c3e6cb;">Completed</span>';
        case 'Cancelled':
            return '<span style="background: #f8d7da; color: #721c24; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 700; border: 1px solid #f5c6cb;">Cancelled</span>';
        default:
            return '<span style="background: #e2e3e5; color: #383d41; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 700;">' . htmlspecialchars($status) . '</span>';
    }
}

/**
 * Formats a SQL datetime string into a user-friendly format
 * Example: 2026-03-24 14:30:00 -> Tue, Mar 24, 2:30 PM
 */
function formatDateTime($datetime) {
    $date = new DateTime($datetime);
    return $date->format('D, M j, g:i A');
}

/**
 * Formats a decimal/float into British Pounds currency format
 */
function formatCurrency($amount) {
    return '£' . number_format((float)$amount, 2, '.', ',');
}