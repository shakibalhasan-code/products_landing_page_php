<?php
// Secure session start
function secure_session_start() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Redirect helper
function redirect($url) {
    header("Location: $url");
    exit();
}

// Sanitize output
function h($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Check if admin is logged in
function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

// Require admin login
function require_admin_login() {
    if (!is_admin_logged_in()) {
        redirect('login.php');
    }
}

// Get section content
function get_section($pdo, $name) {
    $stmt = $pdo->prepare("SELECT * FROM landing_page_sections WHERE section_name = ?");
    $stmt->execute([$name]);
    return $stmt->fetch();
}

// Get all sections in order
function get_sections_ordered($pdo) {
    $stmt = $pdo->query("SELECT * FROM landing_page_sections ORDER BY sort_order ASC, id ASC");
    return $stmt->fetchAll();
}

// Update section order (bulk)
function update_section_order($pdo, $order_array) {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("UPDATE landing_page_sections SET sort_order = ? WHERE section_name = ?");
        foreach($order_array as $index => $name) {
            $stmt->execute([$index, $name]);
        }
        $pdo->commit();
        return true;
    } catch (\Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

// Render JSON Layout
function render_layout($layout, $preview = false) {
    if (!$layout) return '';
    $data = is_string($layout) ? json_decode($layout, true) : $layout;
    if (!$data) return '';

    $html = '';
    foreach ($data as $item) {
        if ($item['type'] === 'row') {
            $html .= '<div class="builder-row" style="display: flex; flex-wrap: wrap; margin: 0 -15px;">';
            foreach ($item['columns'] as $col) {
                $width = ($col['width'] / 12) * 100;
                $html .= '<div class="builder-col" style="width: ' . $width . '%; padding: 0 15px; box-sizing: border-box;">';
                $html .= render_layout($col['widgets'], $preview);
                $html .= '</div>';
            }
            $html .= '</div>';
        } elseif ($item['type'] === 'text') {
            $tag = $item['tag'] ?? 'p';
            $field = $item['field'] ?? '';
            $content = $item['content'] ?? '';
            $style = $item['style'] ?? '';
            $editable = $preview ? ' data-editable="' . $field . '"' : '';
            $html .= '<' . $tag . $editable . ' style="' . $style . '">' . $content . '</' . $tag . '>';
        } elseif ($item['type'] === 'button') {
            $text = $item['text'] ?? 'Click here';
            $link = $item['link'] ?? '#';
            $html .= '<div style="text-align: center; margin: 20px 0;"><a href="' . $link . '" class="cta-button">' . $text . '</a></div>';
        } elseif ($item['type'] === 'raw_html') {
            $field = $item['field'] ?? '';
            $editable = $preview ? ' data-editable="' . $field . '"' : '';
            $html .= '<div' . $editable . '>' . ($item['content'] ?? '') . '</div>';
        } elseif ($item['type'] === 'image') {
            $src = $item['src'] ?? '';
            $html .= '<div style="text-align: center; margin: 15px 0;"><img src="' . $src . '" style="max-width: 100%; border-radius: 10px;" alt=""></div>';
        }
    }
    return $html;
}

// Asset helper
function asset($path) {
    $baseURL = '/landing_page_products/';
    return $baseURL . 'assets/' . ltrim($path, '/');
}

// Uploads helper
function uploads($path) {
    $baseURL = '/landing_page_products/';
    return $baseURL . 'uploads/' . ltrim($path, '/');
}
?>
