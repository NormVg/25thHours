# Fashion Store - E-commerce Website

A beginner-level multi-page e-commerce website for selling fashion clothes built with HTML, CSS, JavaScript, and PHP.

## Features

- **Home Page**: Welcome page with featured products
- **Shop Page**: Product listing with search and category filters
- **Product Detail Page**: Individual product view with add to cart functionality
- **Shopping Cart**: View, update, and remove items from cart
- **Checkout**: Order form that saves to JSON file
- **Order History**: View all placed orders
- **Responsive Design**: Works on desktop and mobile devices

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Backend**: PHP (Procedural)
- **Data Storage**: JSON files (products.json, orders.json)
- **Styling**: Custom CSS with pastel color scheme

## Setup Instructions

### Using XAMPP (Windows/Mac/Linux)

1. **Download and Install XAMPP**
   - Download XAMPP from https://www.apachefriends.org/
   - Install XAMPP on your system

2. **Setup the Project**
   - Copy the entire `25thHours` folder to your XAMPP `htdocs` directory
   - On Windows: `C:\xampp\htdocs\25thHours\`
   - On Mac: `/Applications/XAMPP/htdocs/25thHours/`
   - On Linux: `/opt/lampp/htdocs/25thHours/`

3. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Start Apache service
   - Make sure Apache is running (green status)

4. **Access the Website**
   - Open your web browser
   - Navigate to: `http://localhost/25thHours/`
   - The website should load successfully

### Using MAMP (Mac/Windows)

1. **Download and Install MAMP**
   - Download MAMP from https://www.mamp.info/
   - Install MAMP on your system

2. **Setup the Project**
   - Copy the entire `25thHours` folder to your MAMP `htdocs` directory
   - On Mac: `/Applications/MAMP/htdocs/25thHours/`
   - On Windows: `C:\MAMP\htdocs\25thHours\`

3. **Start MAMP Services**
   - Open MAMP application
   - Click "Start Servers"
   - Wait for Apache and MySQL to start

4. **Access the Website**
   - Open your web browser
   - Navigate to: `http://localhost:8888/25thHours/`
   - The website should load successfully

## Project Structure

```
25thHours/
├── index.php              # Home page
├── shop.php               # Product listing page
├── product.php            # Product detail page
├── cart.php               # Shopping cart page
├── checkout.php           # Checkout form
├── order_confirmation.php # Order confirmation page
├── orders.php             # Order history page
├── cart_actions.php       # Cart operations handler
├── cart_count.php         # Cart count API
├── style.css              # Main stylesheet
├── script.js              # JavaScript functionality
├── README.md              # This file
├── db/
│   ├── products.json      # Product data
│   └── orders.json        # Order data
└── images/
    ├── pink-floral-blouse.jpg
    ├── denim-jeans.jpg
    ├── summer-floral-dress.jpg
    ├── pearl-earrings.jpg
    ├── white-tshirt.jpg
    ├── black-midi-skirt.jpg
    ├── lavender-evening-dress.jpg
    └── gold-necklace.jpg
```

## Sample Data

The website comes with 8 sample fashion products across different categories:
- **Tops**: Pink Floral Blouse, White Cotton T-Shirt
- **Bottoms**: Denim High-Waist Jeans, Black Midi Skirt
- **Dresses**: Summer Floral Dress, Lavender Evening Dress
- **Accessories**: Pearl Drop Earrings, Gold Chain Necklace

## Features Overview

### Shopping Experience
- Browse products by category
- Search products by name or description
- View detailed product information
- Add products to shopping cart
- Update quantities in cart
- Remove items from cart

### Checkout Process
- Fill out shipping information
- Review order summary
- Place order (saved to orders.json)
- Receive order confirmation

### Order Management
- View order history
- See order details and status
- Track order information

## Customization

### Adding New Products
1. Edit `db/products.json`
2. Add new product object with required fields:
   - id, name, price, description, category, image, stock, timestamp
3. Add corresponding image file to `images/` folder

### Modifying Styles
- Edit `style.css` to change colors, fonts, or layout
- The design uses a pastel color scheme with rounded corners

### Adding Features
- All PHP code is procedural and beginner-friendly
- JavaScript is minimal and handles basic form validation
- Easy to extend with additional functionality

## Troubleshooting

### Common Issues

1. **Website not loading**
   - Check if Apache is running in XAMPP/MAMP
   - Verify the folder is in the correct htdocs directory
   - Check the URL (localhost vs localhost:8888 for MAMP)

2. **Cart not working**
   - Ensure PHP sessions are enabled
   - Check file permissions on db/ folder

3. **Images not displaying**
   - Verify image files exist in the images/ folder
   - Check image filenames match those in products.json

4. **Orders not saving**
   - Check write permissions on db/orders.json
   - Ensure the db/ folder exists

## Browser Compatibility

- Chrome (recommended)
- Firefox
- Safari
- Edge

## Notes

- This is a beginner-level project for educational purposes
- No real payment processing is implemented
- All data is stored in JSON files (no database required)
- The code is intentionally simple and procedural
- Perfect for learning web development basics

Enjoy your fashion store! 🌸
