# Facture-App 📋

A professional invoice management system built with **PHP**, **MySQL**, **HTML**, **CSS**, and **JavaScript**.

## Features ✨

- 📝 Create and manage invoices
- ➕ Add/remove invoice line items dynamically
- 🧮 Automatic tax calculations (20% VAT)
- 🖨️ Print invoices or export as PDF
- 💾 Store invoices in MySQL database
- 🎨 Clean and professional UI
- 📱 Responsive design

## Technology Stack 🛠️

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript
- **Server:** Apache/PHP-enabled server

## Project Structure 📁

```
facture-app/
├── connexion.php          # Database connection file
├── gestionfacture.php     # Main invoice application
└── README.md              # This file
```

## Installation & Setup 🚀

### Prerequisites
- PHP 7.0 or higher
- MySQL Server
- Apache or any PHP-enabled web server

### Step 1: Clone the Repository
```bash
git clone https://github.com/Kenza1code/facture-app.git
cd facture-app
```

### Step 2: Create Database
```sql
CREATE DATABASE formulaire;

USE formulaire;

CREATE TABLE facture (
    nfacture VARCHAR(50) PRIMARY KEY,
    nomclient VARCHAR(100),
    datefacture DATE
);

CREATE TABLE lignefacture (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nfacture VARCHAR(50),
    refproduit VARCHAR(50),
    designation VARCHAR(200),
    prixunitaire DECIMAL(10, 2),
    quantite INT,
    FOREIGN KEY (nfacture) REFERENCES facture(nfacture)
);
```

### Step 3: Configure Database Connection
Edit `connexion.php` and update credentials if needed:
```php
$conn = mysqli_connect("localhost", "root", "", "formulaire");
```

### Step 4: Run the Application
1. Place files in your web server's root directory (e.g., `htdocs` for XAMPP)
2. Access the application: `http://localhost/facture-app/gestionfacture.php`

## How to Use 📖

1. **Enter Invoice Details:**
   - Invoice Number (N° Facture)
   - Client Name (Nom Client)
   - Invoice Date (Date)

2. **Add Line Items:**
   - Reference (Réf)
   - Description (Désignation)
   - Unit Price (PU)
   - Quantity (Qte)
   - Click "OK" to calculate amounts

3. **Add More Lines:**
   - Click "+" button to add additional line items
   - Click "-" to remove a line

4. **View Totals:**
   - HT (Pre-tax Amount)
   - TVA 20% (Tax)
   - TTC (Total with Tax)

5. **Save Invoice:**
   - Click "Ajouter Facture" to save to database

6. **Print/Export:**
   - Click "Imprimer / PDF" to print or export as PDF

## File Structure 📊

### connexion.php
Handles MySQL database connection.

### gestionfacture.php
Main application file containing:
- Invoice form HTML
- CSS styling
- JavaScript for dynamic calculations
- Database operations
- Print/PDF functionality

## Database Schema 🗄️

### Table: facture
| Column | Type | Description |
|--------|------|-------------|
| nfacture | VARCHAR(50) | Invoice number (Primary Key) |
| nomclient | VARCHAR(100) | Client name |
| datefacture | DATE | Invoice date |

### Table: lignefacture
| Column | Type | Description |
|--------|------|-------------|
| id | INT | Line item ID (Primary Key) |
| nfacture | VARCHAR(50) | Related invoice number (Foreign Key) |
| refproduit | VARCHAR(50) | Product reference |
| designation | VARCHAR(200) | Product description |
| prixunitaire | DECIMAL(10,2) | Unit price |
| quantite | INT | Quantity |

## Security Notes 🔒

⚠️ **Important:** This application uses basic PHP. For production use, consider:
- Using prepared statements to prevent SQL injection
- Adding user authentication
- Implementing input validation and sanitization
- Using environment variables for sensitive data
- Adding error handling and logging

## Future Enhancements 🔮

- [ ] Edit existing invoices
- [ ] Delete invoices
- [ ] Search and filter invoices
- [ ] Export to Excel
- [ ] Invoice templates
- [ ] Multi-language support
- [ ] User authentication
- [ ] Role-based access
- [ ] Invoice history tracking

## License 📄

This project is open source and available for personal and commercial use.

## Support 💬

For issues or questions, please open an issue on GitHub.

---

**Created by:** Kenza1code  
**Repository:** https://github.com/Kenza1code/facture-app  
**Last Updated:** 2026-05-17