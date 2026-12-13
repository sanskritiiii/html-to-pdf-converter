# HTML to PDF Converter – WordPress Plugin

A custom WordPress plugin that allows users to convert HTML content and webpage URLs into PDF documents directly from their WordPress website.

## Features

- Convert HTML content into PDF documents.
- Convert webpage URLs into PDF files.
- Simple shortcode integration.
- TinyMCE editor integration.
- Dedicated URL-to-PDF conversion tab.
- Multiple PDF page size options:
  - A4
  - A3
  - A5
- Uses the Dompdf library for PDF generation.

## Technology Stack

- WordPress
- PHP
- JavaScript
- CSS
- Dompdf

## Installation

1. Download or clone this repository.
2. Upload the `html-to-pdf-converter` folder to the `/wp-content/plugins/` directory.
3. Activate the plugin from the WordPress Admin Dashboard under **Plugins**.
4. Configure and use the available PDF conversion functionality.

## Shortcode

Use the following shortcode to integrate the PDF conversion functionality:

`[html_to_pdf]`

## Project Structure

```text
html-to-pdf-converter/
│
├── assets/
├── dompdf/
└── html-to-pdf-converter.php
```

## Requirements

- WordPress installation
- PHP version compatible with your WordPress installation and bundled Dompdf version

## Purpose

This project was developed to provide a convenient way to generate PDF documents from HTML content and webpage URLs within WordPress.

## License

Check the licensing terms of the bundled Dompdf dependency before distributing this project. No separate license is specified for this plugin.
