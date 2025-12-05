<?php
require_once __DIR__ . '/config.php';

function get_section($section) {
    global $mysqli;
    $stmt = $mysqli->prepare('SELECT content FROM site_content WHERE section = ? LIMIT 1');
    $stmt->bind_param('s', $section);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        return $row['content'];
    }
    return '';
}

function update_section($section, $content) {
    global $mysqli;
    $stmt = $mysqli->prepare('UPDATE site_content SET content = ? WHERE section = ?');
    $stmt->bind_param('ss', $content, $section);
    return $stmt->execute();
}

function is_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
