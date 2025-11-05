# Shop on Amazon - PrestaShop Module

A PrestaShop 8.2+ module that displays a "Shop on Amazon" button on product pages, allowing customers to purchase products on Amazon.

## Features

- **Multi-Marketplace Support**: Configure different Amazon domains (amazon.com, amazon.fr, amazon.de, etc.) per language
- **Amazon Affiliate Integration**: Add your Amazon Affiliate tracking ID to earn commissions
- **Per-Product ASIN Configuration**: Set Amazon ASIN for each product via a dedicated admin tab
- **Smart Display**: Button only appears when an ASIN is configured for the product
- **Responsive Design**: Mobile-friendly button that adapts to all screen sizes
- **Professional Styling**: Amazon-branded button with logo and hover effects

## Installation

1. Copy the module folder to `/modules/ps_shop_on_amazon/` in your PrestaShop installation
2. Go to **Modules > Module Manager** in your PrestaShop admin
3. Search for "Shop on Amazon"
4. Click **Install**

## Configuration

### 1. Module Settings

After installation, configure the module:

1. Go to **Modules > Module Manager**
2. Find "Shop on Amazon" and click **Configure**
3. Enter your **Amazon Affiliate ID** (e.g., `yourstore-20`)
4. For each language, set the **Amazon Domain**:
   - English: `amazon.com` or `amazon.co.uk`
   - French: `amazon.fr`
   - German: `amazon.de`
   - Spanish: `amazon.es`
   - Italian: `amazon.it`
   - etc.
5. Click **Save**

### 2. Configure Products

For each product you want to link to Amazon:

1. Go to **Catalog > Products**
2. Edit a product
3. Scroll down to the **Amazon Product Settings** section
4. Enter the product's **Amazon ASIN** (e.g., `B08N5WRWNW`)
5. Save the product

**Finding the ASIN:**
- Go to the product page on Amazon
- Look in the URL: `amazon.com/dp/B08N5WRWNW` → ASIN is `B08N5WRWNW`
- Or check the "Product Information" section on the product page

## How It Works

1. When a customer views a product page, the module checks if an ASIN is configured
2. If yes, it displays a "Shop on Amazon" button below the "Add to Cart" button
3. The button includes:
   - Amazon logo
   - "Shop on Amazon" text
   - Link to the Amazon product using the configured marketplace domain
   - Your affiliate tracking ID (if configured)
4. The link opens in a new tab, keeping your store open

## Database

The module creates a table `ps_product_amazon` with the following structure:

- `id_product`: Product ID (Primary Key)
- `asin`: Amazon ASIN (10 characters)
- `date_add`: Creation date
- `date_upd`: Last update date

## Technical Details

- **Compatible with**: PrestaShop 8.0.0 and higher
- **Hook used**: `displayProductAdditionalInfo` (displays below add to cart button)
- **Admin hook**: `displayAdminProductsExtra` (adds ASIN field in product admin)
- **License**: AFL-3.0

## Support

For issues, questions, or feature requests, please contact the module author.

## Author

Jean-Daniel

## Version

1.0.0
