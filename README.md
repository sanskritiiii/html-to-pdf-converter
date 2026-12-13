# HTML to PDF Converter – WordPress Plugin

A custom WordPress plugin that allows users to convert HTML content and webpage URLs into PDF documents directly from their WordPress website.

## Features

- Convert HTML content into PDF documents.
- Convert webpage URLs into PDF files.
- Shortcode integration.
- TinyMCE editor integration.
- Dedicated URL-to-PDF conversion tab.
- Multiple PDF page size options:
  - A4
  - A3
  - A5

## Technology Stack

- WordPress
- PHP
- JavaScript
- CSS
- Dompdf

## Project Structure

```text
html-to-pdf-converter/
│
├── assets/
├── html-to-pdf-converter.php
└── README.md
```

## Installation

1. Download the repository.
2. Upload the plugin folder to the `/wp-content/plugins/` directory.
3. Install and configure the required Dompdf dependency.
4. Activate the plugin from the WordPress Admin Dashboard.

## Shortcode

Use the following shortcode:

`[html_to_pdf]`

## Dependencies

This plugin uses the **Dompdf** PHP library for PDF generation.

**Note:** Dompdf is not included in this repository. It must be installed separately and configured according to the plugin's expected dependency path before using the PDF conversion functionality.

## Supported PDF Formats

- A4
- A3
- A5

## Purpose

The plugin was developed to simplify PDF generation from HTML content and webpage URLs within WordPress.

