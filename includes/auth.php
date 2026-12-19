<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const ROLE_MEMBER = 1;
const ROLE_LIBRARIAN = 2;

function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function is_logged_in()
{
    return isset($_SESSION['username']);
}

function role_label($roleId)
{
    return $roleId == ROLE_LIBRARIAN ? 'Βιβλιοθηκονόμος' : 'Μέλος';
}

function menu_items($roleId)
{
    if ($roleId == ROLE_LIBRARIAN) {
        return [
            ['Διαχείριση βιβλίων', '/prototype/librarian/books.php', 'Προσθήκη, επεξεργασία και διαγραφή βιβλίων'],
            ['Κρατήσεις μελών', '/prototype/librarian/reservations.php', 'Οι κρατήσεις και καταχώριση δανεισμού'],
            ['Δανεισμοί & επιστροφές', '/prototype/librarian/loans.php', 'Ενεργοί δανεισμοί και επιστροφές'],
        ];
    }
    return [
        ['Κατάλογος βιβλίων', '/prototype/member/catalog.php', 'Αναζήτηση και κράτηση βιβλίων'],
        ['Οι κρατήσεις μου', '/prototype/member/reservations.php', 'Προβολή και ακύρωση κρατήσεων'],
        ['Οι δανεισμοί μου', '/prototype/member/loans.php', 'Βιβλία που έχετε και πότε επιστρέφονται'],
        ['Ιστορικό', '/prototype/member/history.php', 'Όλοι οι προηγούμενοι δανεισμοί σας'],
    ];
}

function require_login()
{
    if (!is_logged_in()) {
        header('Location: /prototype/login.php');
        exit;
    }
}

function require_role($roleId)
{
    require_login();
    if ($_SESSION['role_id'] != $roleId) {
        http_response_code(403);
        $pageTitle = 'Forbidden Action';
        $activePage = '';
        require __DIR__ . '/header.php';
        require __DIR__ . '/forbidden.php';
        require __DIR__ . '/footer.php';
        exit;
    }
}
