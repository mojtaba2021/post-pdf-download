# 📄 Post PDF Download

A lightweight WordPress plugin that adds a **“Download as PDF”** button to your posts.  
When users click the button, a **PDF is generated in real-time** using [mPDF](https://mpdf.github.io/) and downloaded instantly.

---

## 🚀 Features

- 🖨️ Generate **PDF files dynamically** from post content  
- ⚙️ Enable or disable button visibility via admin settings  
- 🧩 Choose which **post types** show the download button  
- 🧱 Clean, modular structure using **Providers & Dependency Container** pattern  
- 🧠 Built with **Composer autoload (PSR-4)** for professional extensibility  

---

## 🗂️ Folder Structure

```
post-pdf-download/
├── post-pdf-download.php          # Main plugin file
├── composer.json                  # Composer autoload and dependencies
├── vendor/                        # Composer dependencies (mPDF)
└── src/
    ├── Core/
    │   ├── Container.php
    │   ├── Plugin.php
    │   └── ProviderInterface.php
    ├── Admin/
    │   ├── AdminProvider.php
    │   └── SettingsManager.php
    ├── Pdf/
    │   ├── PdfProvider.php
    │   └── PdfGenerator.php
    └── Frontend/
        ├── FrontendProvider.php
        └── FrontendRenderer.php
```

---

## ⚡ Installation

1. Clone or download this repository:
   ```bash
   git clone https://github.com/mojtaba2021/post-pdf-download.git
   cd post-pdf-download
   ```
2. Install dependencies via Composer:
   ```bash
   composer install
   ```
3. Zip the folder or upload directly into your WordPress `/wp-content/plugins/` directory.
4. Activate **Post PDF Download** from your WordPress admin panel.

---

## 🧩 Usage

Once activated:

- Go to **Dashboard → Post PDF Download Settings**
- Enable or disable the download button
- Specify which post types should have the button
- Visit any single post — a **“Download PDF”** button will appear under the content  
- Clicking the button will generate and download the post as a PDF in real-time

---

## 🧱 Technical Overview

The plugin uses a clean **Provider-based architecture** inspired by modern frameworks:

- **`Container`** – Manages all plugin services  
- **`Providers`** – Each module (Admin, Frontend, PDF) registers itself via a `register()` method  
- **`mPDF`** – Used for converting HTML post content to downloadable PDF  
- **Autoload** – All classes are PSR-4 autoloaded via Composer

This design keeps your code **modular, testable, and easy to extend**.  
You can easily add new Providers for other features (e.g. custom templates, branding, etc).

---

## ⚙️ Example Flow

1. `FrontendProvider` adds a **Download PDF** button under each post  
2. Button triggers an AJAX request → `PdfProvider::ajax_download()`  
3. The provider uses `PdfGenerator` + `mPDF` to generate the PDF  
4. The PDF is downloaded by the browser instantly  

---

## 🧑‍💻 Extending the Plugin

You can easily extend the plugin by adding new Providers:

```php
namespace PostPDFDownload\Custom;

use PostPDFDownload\Core\ProviderInterface;
use PostPDFDownload\Core\Container;

class CustomProvider implements ProviderInterface {
    public function register(Container $container) {
        // your custom logic here
    }
}
```

Then register it in `Core/Plugin.php`:

```php
$this->registerProviders([
    \PostPDFDownload\Admin\AdminProvider::class,
    \PostPDFDownload\Pdf\PdfProvider::class,
    \PostPDFDownload\Frontend\FrontendProvider::class,
    \PostPDFDownload\Custom\CustomProvider::class,
]);
```

---

## 🧾 Requirements

- PHP >= 7.4  
- WordPress >= 5.8  
- Composer  
- mPDF library (`composer install`)

---

## 📜 License

This plugin is open-source software licensed under the **GPL-2.0+** license.

---

## 💡 Credits

Developed by [Mojtaba Mohammadi](https://beraket.net)  
Inspired by modern dependency injection patterns and clean WordPress architecture.
