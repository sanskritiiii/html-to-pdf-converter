<?php
/*
Plugin Name: HTML to PDF Converter (Custom)
Description: Convert HTML to PDF with preview
Version: 1.1
Author: Sanskruti
*/

if (!defined('ABSPATH')) exit;

use Dompdf\Dompdf;
use Dompdf\Options;

/* =========================
   LOAD CSS + JS
========================= */
function htpdf_enqueue_assets() {
    wp_enqueue_style(
        'htpdf-style',
        plugin_dir_url(__FILE__) . 'assets/style.css',
        [],
        time()
    );

    wp_enqueue_script(
        'htpdf-script',
        plugin_dir_url(__FILE__) . 'assets/script.js',
        [],
        false,
        true
    );
}
add_action('wp_enqueue_scripts', 'htpdf_enqueue_assets');
function htpdf_admin_assets() {
    wp_enqueue_style(
        'htpdf-admin-style',
        plugin_dir_url(__FILE__) . 'assets/style.css',
        [],
        time()
    );
}
add_action('admin_enqueue_scripts', 'htpdf_admin_assets');


/* =========================
   SHORTCODE UI
========================= */
function htpdf_form() {
    ob_start();
    ?>

    <div class="htpdf-wrapper">

        <h2 class="title">HTML to PDF Converter</h2>

        <form method="post">

        <input 
        type="url" 
        name="website_url" 
        placeholder="Enter Website URL"
        class="url-input"
    />
    <div class="url-btn-wrapper">
    <button type="submit" name="generate_url_pdf" class="url-pdf-btn">
        Generate URL PDF
    </button>
</div>


            <?php
            wp_editor(
                '',
                'htmlInput',
                array(
                    'textarea_name' => 'html_code',
                    'media_buttons' => true,
                    'textarea_rows' => 20,
                    'teeny' => false
                )
            );
            ?>

            <div class="buttons">
                <button type="button" onclick="previewHTML()">Preview</button>

                 <div class="pdf-download-group">

        <select name="paper_size" class="paper-size">
            <option value="A4">A4</option>
            <option value="A3">A3</option>
            <option value="A5">A5</option>
            <option value="letter">Letter</option>
            <option value="legal">Legal</option>
            <option value="tabloid">Tabloid</option>
        </select>

        <button type="submit" name="generate_pdf">
            Generate PDF
        </button>

    </div>

            </div>

            <iframe id="previewFrame"></iframe>

        </form>

    </div>

    <?php
    return ob_get_clean();
}
add_shortcode('html_to_pdf', 'htpdf_form');

/* =========================
   URL PDF GENERATION
========================= */
if (isset($_POST['generate_url_pdf'])) {

    require_once __DIR__ . '/dompdf/autoload.inc.php';

    $url = esc_url($_POST['website_url']);

    $response = wp_remote_get($url);

    if (!is_wp_error($response)) {

        $html = wp_remote_retrieve_body($response);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html);

$paper_size = $_POST['paper_size'];

$dompdf->setPaper($paper_size, 'portrait');
        $dompdf->render();

        $dompdf->stream(
            "website_" . time() . ".pdf",
            ["Attachment" => true]
        );

        exit;
    }
}

/* =========================
   PDF GENERATION
========================= */
if (isset($_POST['generate_pdf'])) {

    require_once __DIR__ . '/dompdf/autoload.inc.php';

    $html = $_POST['html_code'];

    $fullHtml = '
    <html>
    <head>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 40px 20px;
        }
    </style>
    </head>
    <body>

        <h2 style="text-align:center;">PDF Document</h2>
        <hr>

        <div>
            ' . $html . '
        </div>

    </body>
    </html>
    ';

    $options = new Options();
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);

    $dompdf->loadHtml($fullHtml);
$paper_size = $_POST['paper_size'];

$dompdf->setPaper($paper_size, 'portrait');    $dompdf->render();

    // ✅ Footer (same line)
    $canvas = $dompdf->getCanvas();
    $font = $dompdf->getFontMetrics()->get_font("Helvetica", "normal");

    // Date (left)
    $canvas->page_text(
        40, 820,
        "Date: " . date("Y-m-d"),
        $font,
        10,
        array(0, 0, 0)
    );

    // Page number (right)
    $canvas->page_text(
        450, 820,
        "Page {PAGE_NUM} of {PAGE_COUNT}",
        $font,
        10,
        array(0, 0, 0)
    );

    $dompdf->stream("document_" . time() . ".pdf", ["Attachment" => true]);

    exit;
}


/* =========================
   ADMIN MENU
========================= */
function htpdf_admin_menu() {
    add_menu_page(
        'HTML to PDF',
        'HTML to PDF',
        'manage_options',
        'html-to-pdf',
        'htpdf_admin_page',
        'dashicons-media-document',
        25
    );
}
add_action('admin_menu', 'htpdf_admin_menu');


function htpdf_admin_page() {
    ?>
    <div class="htpdf-admin">

        <div class="htpdf-admin-card">
            <h1>🚀 HTML to PDF Converter</h1>
            <p class="subtitle">Convert your HTML into clean PDFs instantly</p>

            <div class="section">
                <h3>📌 How to Use</h3>
                <ol>
                    <li>Copy the shortcode below</li>
                    <li>Paste it into any page or post</li>
                    <li>Open that page and use the tool</li>
                </ol>
            </div>

            <div class="section">
                <h3>🔗 Shortcode</h3>
                <div class="shortcode-box">
                    <code id="shortcodeText">[html_to_pdf]</code>
                    <button onclick="copyShortcode()">Copy</button>
                </div>
            </div>

        </div>

    </div>

    <script>
    function copyShortcode() {
        const text = document.getElementById("shortcodeText").innerText;
        navigator.clipboard.writeText(text);
        alert("Shortcode copied!");
    }
    </script>

    <?php
}

    function htpdf_load_editor() {
    wp_enqueue_editor();
}
add_action('admin_enqueue_scripts', 'htpdf_load_editor');
