<?php
if (!isset($path_prefix)) {
    $script_dir = basename(dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $path_prefix = ($script_dir === 'service' || $script_dir === 'blog') ? '../' : '';
}
// Prevent browser caching for dynamic page content safely
if (!headers_sent()) {
    @header("Cache-Control: no-cache, no-store, must-revalidate");
    @header("Pragma: no-cache");
    @header("Expires: 0");
}

if (!isset($page_title)) {
    $page_title = "Dr. Sujit Chowdhary | Pediatric Urologist in Delhi";
}
if (!isset($meta_description)) {
    $meta_description = "Dr. Sujit Chowdhary is a leading Pediatric Urologist and Surgeon in New Delhi, India with over 31 years of experience.";
}
$css_version = file_exists(__DIR__ . '/../css/index.css') ? filemtime(__DIR__ . '/../css/index.css') : time();
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-site-verification" content="VddElzDxJ0cU9h7VtHki04UeDrujkgGkfRoH7KqkmC8">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
<?php
$page_path = '/' . ltrim(str_replace('/index.php', '/', $_SERVER['SCRIPT_NAME'] ?? '/'), '/');
$page_url = 'https://drsujitchowdhary.com' . $page_path;
$head_extra = $extra_head ?? '';
?>
<?php if (stripos($head_extra, 'rel="canonical"') === false): ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($page_url); ?>">
<?php endif; ?>
    <meta property="og:type" content="<?php echo strpos($page_path, '/blog/') === 0 ? 'article' : 'website'; ?>">
    <meta property="og:site_name" content="Dr. Sujit Chowdhary">
    <meta property="og:url" content="<?php echo htmlspecialchars($page_url); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <meta property="og:image" content="https://drsujitchowdhary.com/assets/images/logo.png">
<?php if (stripos($head_extra, 'ld+json') === false): ?>
    <script type="application/ld+json"><?php echo json_encode(['@context' => 'https://schema.org', '@type' => 'MedicalWebPage', 'url' => $page_url, 'name' => $page_title, 'description' => $meta_description, 'about' => ['@type' => 'Physician', '@id' => 'https://drsujitchowdhary.com/#physician', 'name' => 'Dr. Sujit Chowdhary', 'url' => 'https://drsujitchowdhary.com/']], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
<?php endif; ?>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo $path_prefix; ?>assets/images/favicon.png">
    <link rel="shortcut icon" href="<?php echo $path_prefix; ?>favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="<?php echo $path_prefix; ?>assets/images/favicon.png">
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/index.css?v=<?php echo $css_version; ?>">
    <!-- WACRS Widget -->
    <script defer src="https://app.wacrs.com/install-widget/bundle.js?key=22beae32-c23d-413e-95db-dea6c006c2f1"></script>
    <?php if (isset($extra_head) && !empty($extra_head)) { echo $extra_head; } ?>
</head>
